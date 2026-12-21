<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Models\UserRequest;
use App\Rules\PhoneRule;
use App\Support\MarketingConsent;


class FormsController extends Controller
{
	const PHONE_REGEX_RULE = 'regex:/^\+375\s\(\d{2}\)\s\d{3}-\d{2}-\d{2}$/';

	public function show($slug){
		if (!$slug || !view()->exists('index2024.forms.'.$slug)) abort(404);

		return view('index2024.forms.'.$slug);
	}


	public function store($slug, Request $request){
		$method = 'store'.ucfirst(Str::camel($slug));
		if(method_exists($this, $method)){
			return call_user_func(array($this, $method), $request);
		}

		return response()->json([
			'message' => 'Ошибка. Функция не найдена'
		], 422);
	}

	public function storeCallbackShort($request){
		request()->validate([
			'name' => ['required', 'string', 'max:255'],
			'phone' => ['required', 'string', 'max:20', new PhoneRule],
		]);

		$data = request()->all();
		$data['marketing_consent'] = MarketingConsent::capture(request());

		$this->storeUserRequest($data);
		$this->sendCrmRequest($data);

		return response()->json(['result' => true, 'message' => 'Сообщение отправлено'], 200);
	}

	public function storeCallback(){
		request()->validate([
			'name' => ['required', 'string', 'max:255'],
			'phone' => ['required', 'string', 'max:20', new PhoneRule],
			'type' => ['nullable', 'string', 'max:10000'],
		], [], [
			'type' => 'Тип связи',
		]);

		$data = request()->all();
		$data['marketing_consent'] = MarketingConsent::capture(request());
		$data['message'] = 'Связь через '.request()->input('type');

		$this->storeUserRequest($data);
		$this->sendCrmRequest($data);

		return response()->json([
			'message' => 'Сообщение отправлено'
		]);
	}

	public function storeCare($request){
		request()->validate([
			'name' => ['required', 'string', 'max:255'],
			'phone' => ['nullable', 'string', 'max:20', new PhoneRule],
			'message' => ['required', 'string', 'max:10000'],
		]);

		$data = request()->all();
		$data['marketing_consent'] = MarketingConsent::capture(request());

		$this->storeUserRequest($data);
		$this->sendCrmRequest($data, 'sendComfortA100Feedback');

		return response()->json(['result' => true, 'message' => 'Сообщение отправлено'], 200);
	}


	public function storeUserRequest($data){
		$data['referer'] = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : null;
		$data['json_data'] = json_encode(request()->server->all());

		$userRequest = UserRequest::query()->create($data);

		return $userRequest;
	}

	public function sendCrmRequest($data, $mark = 'sendWebCrmA100'){
		try{
			if($mark == 'sendWebCrmA100'){
				self::sendWebCrmA100($data);
			}elseif($mark == 'sendComfortA100Feedback'){
				self::sendComfortA100Feedback($data);
			}else{ throw new \RuntimeException('Unknown CRM channel.'); }

		}catch (\Throwable $e){
            Log::error('CRM form delivery failed.', ['channel' => in_array($mark, ['sendWebCrmA100', 'sendComfortA100Feedback'], true) ? $mark : 'unknown']);
            throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->json([
                'result' => false,
                'message' => 'Заявка сохранена на сайте, но передать её менеджеру сейчас не удалось. Пожалуйста, свяжитесь с нами по телефону.',
            ], 503));
		}

		return true;
	}

	public static function sendComfortA100Feedback($data){
		$token = 'd36afa81fcf34f1ebe4d11f0c1dbdcaa';

		$url = 'https://comfort.a-100.by/api/feedbacks/create';

		$params = [];
		$params['name'] = $data['name'] ?? '';
		$params['phone'] = preg_replace('/[^0-9+]/', '', $data['phone'] ?? '');
		$params['email'] = $data['email'] ?? '';
		$params['message'] = $data['message'] ?? '';;
		$params['isDataProcessingConsent'] = true;
		$params['formName'] = 'Обратная связь | Зеленая гавань';

		$data = json_encode($params);
		$options = array(
			'http' => array(
				'header'  => "Content-type: application/json\r\n" .
							 "Accept: application/json\r\n" .
							 "x-api-key: {$token}\r\n",
				'method'  => 'POST',
				'content' => $data,
				'timeout' => 10,
				'ignore_errors' => true
			),
		);

		$result = self::requestCrmJson($url, $options);
		if ((isset($result['status']) && !in_array($result['status'], [200, '200'], true)) || !in_array($result['isSuccessfully'] ?? null, [true, 1], true)) {
            throw new \RuntimeException('CRM rejected the feedback.');
        }

		return true;
	}

	private static function sendWebCrmA100($request) {
		$token = 'd36afa81fcf34f1ebe4d11f0c1dbdcaa';
		$url = 'https://webcrm365.a-100.by/api/webrequests/create?token='.$token;

		$params = [];
		$params['AppealDirection'] = 2;
		$params['Name'] = $request['name'] ?? '';
		$params['Phone'] = $request['phone'];
		$params['Email'] = $request['email'] ?? '';
		if(!empty($request['type'])){
			$params['Description'] = $request['type'];
		}else{
			$params['Description'] = 'Заявка с '.env('APP_URL');
		}
		$params['ExternalFormName'] = $params['ExternalFormNameCurent'] = empty($request['form_name']) ? 'Форма не определена' : $request['form_name'];
		$params['UtmMedium'] = session('utm_medium') ? session('utm_medium') : '';
		$params['UtmCampaign'] = session('utm_campaign') ? session('utm_campaign') : '';
		$params['UtmSource'] =  session('utm_source') ? session('utm_source') : '';
		$params['UtmKeyword'] = session('utm_keyword') ? session('utm_keyword') : '';
		$params['UtmContent'] = session('utm_content') ? session('utm_content') : '';
		$params['FirstExternalSource'] = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : null;
		$params['PageUrl'] = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : null;
		$params['RoistatId'] = !empty($_COOKIE['roistat_visit']) ? $_COOKIE['roistat_visit'] : null;
		$params['formName'] = 'Форма - Забота о клиентах | zelgavan.by';

		$data = json_encode($params);
		$options = array(
			'http' => array(
				'header'  => "Content-type: application/json\r\n" .
							 "Accept: application/json\r\n" .
							 "x-api-key: ".$token."\r\n",
				'method'  => 'POST',
				'content' => $data,
				'timeout' => 10,
				'ignore_errors' => true
			),

		);

		$result = self::requestCrmJson($url, $options);

		$statusAccepted = in_array($result['status'] ?? null, [200, '200'], true);
		$success = in_array($result['isSuccessfully'] ?? null, [true, 1], true);
		$id = $result['id'] ?? null;
		$hasRequestId = (is_int($id) && $id > 0) || (is_string($id) && !in_array(trim($id), ['', '0'], true));
		if ((array_key_exists('status', $result) && !$statusAccepted)
			|| (array_key_exists('isSuccessfully', $result) && !$success)
			|| (!$statusAccepted && !($success && $hasRequestId))) {
			throw new \RuntimeException('CRM did not confirm delivery.');
		}

		return true;
	}

    private static function requestCrmJson($url, array $options): array
    {
        $headers = [];
        foreach (explode("\r\n", trim($options['http']['header'])) as $line) {
            if (strpos($line, ':') !== false) {
                [$name, $value] = explode(':', $line, 2);
                if (strtolower(trim($name)) !== 'content-type') { $headers[trim($name)] = trim($value); }
            }
        }
        $response = \Illuminate\Support\Facades\Http::withHeaders($headers)
            ->withBody($options['http']['content'], 'application/json')
            ->connectTimeout(5)->timeout(10)->withoutRedirecting()->post($url);
        if ($response->status() !== 200) {
            throw new \RuntimeException('CRM HTTP request failed.');
        }
        $result = json_decode($response->body(), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($result) || !$result || array_is_list($result)) {
            throw new \RuntimeException('CRM response is not an acknowledgment.');
        }
        return $result;
    }
}
