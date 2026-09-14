<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

//Artisan::command('inspire', function () {
//    $this->comment(Inspiring::quote());
//})->describe('Display an inspiring quote');

//Schedule::call(function () {
//    \Http::post('https://api.telegram.org/bot6618225071:AAEo4xeP5vGhvNQPr8_9RW_CYs3usswlmTc/sendMessage', ['chat_id' => 766026985,'text' => 'test cron']);
//})->everyMinute();


Schedule::call(function (){
	\App\Http\Controllers\ExportCRM\Controller::syncHouseApartmentsData();
})
->everyFiveMinutes()
->name('exportcrm-house-apartments-sync')
->withoutOverlapping(10)
->onSuccess(function (){
	echo 'Success';
})->onFailure(function (){
	echo 'Failure';
});

Schedule::call(function (){
	\App\Http\Controllers\CurrencyController::parseCurrencies();
})
->timezone('Europe/Minsk')
->twiceDaily(8, 20)
->onSuccess(function () {
	echo 'Success';
})
->onFailure(function () {
	echo 'Failure';
});

Schedule::command('pdf:generate-static-audited')
		->dailyAt('21:00')
	->withoutOverlapping()
	->appendOutputTo(storage_path('logs/pdf-cron.log'));

Schedule::exec('LOG_CHANNEL=stderr php artisan queue:work database --queue=crm-links --stop-when-empty --max-time=50 --timeout=20 --tries=2')
	->everyMinute()
	->name('crm-links-queue-worker')
	->withoutOverlapping(2)
	->appendOutputTo(storage_path('logs/crm-links-queue.log'));
