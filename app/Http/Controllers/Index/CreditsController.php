<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\Credit;
use App\Models\Apartment;
use App\Models\GenPlanSchemeType;
use App\Models\GenPlanScheme;


class CreditsController extends Controller
{
	public function index()
	{
		if(!\Auth::check()) abort(404);
		
		$apartmentId = (int) request()->input('aid');
		if(!$apartmentId) abort(404);
		
		$apartment = Apartment::where('id', $apartmentId)->firstOrFail();
		$houseType = $apartment->getHousType();
		$quarterTitle = false;
		if($houseType){
			$schemeType = GenPlanSchemeType::where('genplanschemeable_id', $houseType->id)->where('genplanschemeable_type', 'App\Models\HousType')->first();
			if($schemeType){
				$genPlanScheme = GenPlanScheme::where('id', $schemeType->gen_plan_scheme_id)->first();
				if($genPlanScheme) $quarterTitle = $genPlanScheme->title;
			}
		}
		
		$creditValue['byn'] = round($apartment->priceByn);
		$creditValue['usd'] = round($apartment->priceUsd);
		$credits = Credit::all();
		
        return $this->view('index.credits.index', compact('creditValue','credits', 'apartment', 'houseType', 'quarterTitle'));
	}
    
	public function calculation()
	{
		$creditValue = (int) request()->input('credit_value');
		if(!$creditValue) return response()->json(['result' => 0, 'message' => 'Нет суммы кредита']);
		$creditCurrency = request()->input('credit_currency') == 'usd' ? 'usd' :'byn';
		if(!$creditCurrency) return response()->json(['result' => 0, 'message' => 'Не выбрана валюта кредита']);
		
		$creditId = (int) request()->input('credit_id');
		if(!$creditId) return response()->json(['result' => 0, 'message' => 'Выберите кредит']);
		
		$credit = Credit::find($creditId);
		if(!$credit)  return response()->json(['result' => 0, 'message' => 'Кредит не найден']);
		
		$duration = (int) request()->input('duration');
		if(!$duration) return response()->json(['result' => 0, 'message' => 'Укажите срок кредитования']);
		$durationType = request()->input('duration_type') == 'years' ? 'years' : 'months';
		
		$deposit = (float) request()->input('deposit');
		if(!$deposit) return response()->json(['result' => 0, 'message' => 'Укажите первоначальный взнос']);
		
		$depositType =  request()->input('deposit_type');
		if(!$depositType) return response()->json(['result' => 0, 'message' => 'Не выбрана тип первоначального взноса']);

		if($durationType == 'years'){
			$months = $duration * 12;
		}else{
			$months = $duration;
		}
		
		if($creditCurrency == 'usd') $creditValue = round($creditValue * \App\Http\Controllers\CurrencyController::getUsdByn(), 2);
		if($depositType == 'byn'){
			$depositValue = $deposit;
		}else if($depositType == 'usd'){
			$depositValue = round($deposit * \App\Http\Controllers\CurrencyController::getUsdByn(), 2);
		}else{
			$depositValue = $creditValue / 100 * $deposit;
		}
		
		if($depositValue >= $creditValue)  return response()->json(['result' => 0, 'message' => 'Первоначальный взнос не может быть больше суммы кредита']);
		$creditValue -= $depositValue;
		
		if($credit->p1_percent && $credit->p2_percent){
			$periods = [
				1 => [
					'months' => $credit->p1_duration,
					'percent' => $credit->p1_percent
				],
				2 => [
					'months' => $credit->p2_duration,
					'percent' => $credit->p2_percent
				],
			];
		}else{
			//период с индексом 1 = отсрочка, тут его не будет
			$periods = [
				2 => [
					'months' => $credit->p1_duration,
					'percent' => $credit->p1_percent
				],
			];
		}

		$prevRow = false;
		$rows = [];
		$periodIndex = array_key_first($periods);
		$usedPeriodMonth = 0;
		for ($month = 1; $month <= $months; $month++) {
			$usedPeriodMonth++ ;
			if($usedPeriodMonth > $periods[$periodIndex]['months']){
				$periodIndex++;
				$usedPeriodMonth = 0;
			}
			$period = $periods[$periodIndex];
			
			$prevSum = $prevRow ? $prevRow['sum'] : $creditValue;
			$percentsValue = $prevSum / 100 * ($period['percent'] / 12);
			if($periodIndex == 1){
				$monthPayment = $percentsValue;
			}else{
				$monthPayment = self::calculateMonthlyPayment($creditValue, $period['percent'], $months - $periods[1]['months']);
			}
			$debt = $monthPayment - $percentsValue;
			$monthSum = $prevRow ? $prevRow['sum'] - $debt : $creditValue; 
			
			
			$rows[$month] = [
				'sum' => $monthSum < 0 ? 0 : $monthSum,
				'debt' => $debt,
				'percents_value' => $percentsValue,
				'month_payment' => $monthPayment,
				'percent' => $percentsValue,
			];
			
			$prevRow = $rows[$month];
		}
		
		$formattedRows = [];
		foreach ($rows as $key => $it) {
			$formattedRows[$key] = [
				'month' => $key,
//				'balance_before' => round($it['sum'], 2),
				'balance_before' => round($it['sum'] + $it['debt'],2),
				'payment' => round($it['percents_value'],2),
				'balance_after' => round($it['sum'],2),
			];
		}

		
		
		$tabs = [];
		$rowsBy = $formattedRows;
		
		$rowsUsd = [];
		foreach ($formattedRows as $key1 => $row) {
			foreach ($row as $field => $value) {
				if($field != 'month'){
					$rowsUsd[$key1][$field] = round($value * \App\Http\Controllers\CurrencyController::getUsdByn(), 2);
				}else{
					$rowsUsd[$key1][$field] = $value;
				}
			}
		}
		
		$tabs['byn'] = $rowsBy;
		$tabs['usd'] = $rowsUsd;

		return response()->json([
			'result' => 1, 
			'html' => view('index.credits.calculation', compact('tabs'))->render(),
			'calculationJson' => json_encode($tabs),
		]);
	}
	
	public function calculateMonthlyPayment($loanAmount, $annualInterestRate, $loanTermMonths) {
		$monthlyInterestRate = $annualInterestRate / 12 / 100; // Преобразуем годовую процентную ставку в месячную и долю
		$numerator = $loanAmount * $monthlyInterestRate * pow(1 + $monthlyInterestRate, $loanTermMonths);
		$denominator = pow(1 + $monthlyInterestRate, $loanTermMonths) - 1;
		$monthlyPayment = $numerator / $denominator;
		
		return $monthlyPayment; // Округляем до двух знаков после запятой
	}

	public function info()
	{
		$creditId = request()->input('credit_id');
		if(!$creditId) return response()->json(['result' => 0, 'message' => 'No id']);
		
		$credit = Credit::where('id', (int) $creditId)->first();
		if(!$credit) return response()->json(['result' => 0, 'message' => 'Кредит не найден']);
		
		return response()->json([
			'result' => 1, 
			'html' => view('index.credits.credit_info', compact('credit'))->render(),
		]);
	}
	
	public function download()
	{
		$currency = request()->input('currency');
		if(!$currency) return response()->json(['result' => 0, 'message' => 'Ошибка №1']);
		
		$json = request()->input('json');
		if(!$json) return response()->json(['result' => 0, 'message' => 'Ошибка №2']);
		
		$json = json_decode($json, 1);
		if(!$json) return response()->json(['result' => 0, 'message' => 'Ошибка №3']);
		if(empty($json[$currency])) return response()->json(['result' => 0, 'message' => 'Ошибка №4']);
        
        $file = tempnam(sys_get_temp_dir(), 'csv');
		$handle = fopen($file, 'w');
		
		fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM
		$currencyTag = $currency == 'byn' ? 'BYN' : '$';
		fputcsv($handle, array('Месяц', 'Остаток кредита на начало периода, '.$currencyTag, 'Платеж по кредиту, '.$currencyTag, 'Остаток кредита на конец периода, '.$currencyTag),';', '"', '\\');
	
		foreach ($json[$currency] as $json_row) {
			$row = [
				$json_row['month'],
				number_format($json_row['balance_before'], 2, ',', ''),
				number_format($json_row['payment'], 2, ',', ''),
				number_format($json_row['balance_after'], 2, ',', ''),
			];
			
			fputcsv($handle, $row,';', '"', '\\');
		}
		
		fclose($handle);
		
		return response()->download($file, 'calculation.csv', ['Content-Type' => 'text/csv']);
	}

//	public function calculation()
//	{
//	
//		$periods = [
//			1 => [
//				'months' => 12,
//				'percent' => 5.5
//			],
//			2 => [
//				'months' => 227,
//				'percent' => 16.9
//			],
//		];
//		
////		$loanAmount = 195000; // Сумма кредита
////		$annualInterestRate = 16.9; // Годовая процентная ставка
////		$loanTermMonths = 227; // Срок кредита в месяцах
////		
////		$monthlyPayment = self::calculateMonthlyPayment($loanAmount, $annualInterestRate, $loanTermMonths);
////		dd("Ежемесячный платеж: $" . $monthlyPayment);
////		
//		$creditValue = $tempSum = 195000;
//		$months = 239;
//
////Месяц	Остаток кредита на начало периода, $	Платеж по кредиту, $	Остаток кредита на конец периода, $
//		$prevRow = false;
//		$rows = [];
//		$periodIndex = array_key_first($periods);
//		$usedPeriodMonth = 0;
//		for ($month = 1; $month <= $months; $month++) {
//			$usedPeriodMonth++ ;
//			if($usedPeriodMonth > $periods[$periodIndex]['months']){
//				$periodIndex++;
//				$usedPeriodMonth = 0;
//			}
//			$period = $periods[$periodIndex];
//			
//			$prevSum = $prevRow ? $prevRow['sum'] : $creditValue;
//			$percentsValue = $prevSum / 100 * ($period['percent'] / 12);
//			if($periodIndex == 1){
//				$monthPayment = $percentsValue;
//			}else{
//				$monthPayment = self::calculateMonthlyPayment($creditValue, $period['percent'], $months - $periods[1]['months']);
//			}
//			$debt = $monthPayment - $percentsValue;
//			$monthSum = $prevRow ? $prevRow['sum'] - $debt : $creditValue; 
//			
//			
//			$rows[$month] = [
//				'sum' => $monthSum < 0 ? 0 : $monthSum,
//				'debt' => $debt,
//				'percents_value' => $percentsValue,
//				'month_payment' => $monthPayment,
//				'percent' => $percentsValue,
//			];
//			
//			$prevRow = $rows[$month];
//		}
//		
//		$formattedRows = [];
//		foreach ($rows as $key => $it) {
//			$formattedRows[$key] = [
//				'month' => $key,
////				'balance_before' => round($it['sum'], 2),
//				'balance_before' => round($it['sum'] + $it['debt'],2),
//				'payment' => round($it['percents_value'],2),
//				'balance_after' => round($it['sum'],2),
//			];
//		}
//
//		
//		
//		$tabs = [];
//		$rowsBy = $formattedRows;
//		
//		$rowsUsd = [];
//		foreach ($formattedRows as $key1 => $row) {
//			foreach ($row as $key2 => $field) {
//				if($field != 'month'){
//					$rowsUsd[$key1][$key2] = round($field * \App\Http\Controllers\CurrencyController::getUsdByn(), 2);
//				}else{
//					$rowsUsd[$key1][$key2] = $field;
//				}
//				
//			}
//		}
//		
//		$tabs['byn'] = $rowsBy;
//		$tabs['usd'] = $rowsUsd;
//
//		return response()->json([
//			'result' => 1, 
//			'html' => view('index.credits.calculation', compact('tabs'))->render(),
//		]);
//	}
}
