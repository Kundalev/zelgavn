<?php

namespace App\Jobs\Crm;

use App\Models\UserRequest;
use App\Services\Crm\CrmAuth;
use App\Services\Crm\CrmExecuteSoap;
use App\Classes\Smsline;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

use Exception;
class CrmException extends Exception {}


class SendUserRequest implements ShouldQueue
{
	public $tries = 1;
	
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userRequest;

    public function __construct(UserRequest $userRequest)
    {
        $this->userRequest = $userRequest;
    }

    public function handle(CrmAuth $crmAuth, CrmExecuteSoap $executeSoap)
    {
		try {
			 $username = config('services.crm.username');
			$password = config('services.crm.password');
			$url = config('services.crm.url');
			$authHeader = $crmAuth->GetHeaderOnPremise($username, $password, $url);
			$utm = session('utm_mark');
			$xmlData = [
				'name' => $this->userRequest->name,
				'phone' => $this->userRequest->phone,
				'email' => $this->userRequest->email,
				'message' => $this->userRequest->message,
				'formName' => $this->userRequest->form_name,
				'keyword' => (isset($utm['utm_keyword']))? $utm['utm_keyword'] : "",
				'campaign' => (isset($utm['utm_campaign']))? $utm['utm_campaign'] : "",
				'source' => (isset($utm['utm_source']))? $utm['utm_source'] : "",
				'medium' => (isset($utm['utm_medium']))? $utm['utm_medium'] : "",
				'content' => (isset($utm['utm_content']))? $utm['utm_content'] : "",
			];
	
			$xml = view('crm.send-client', $xmlData)->render();
			$executeSoap->ExecuteSOAPRequest($authHeader, $xml, $url);
		}catch (\Exception $e){
			Log::error($e->getMessage());
			$this->delete();
			return false;
		}
       
    }

    function formSendCrm(){

        $url = config('services.crmPost.url');

        $data = [
            'FirstName' => ($this->userRequest->name)? $this->userRequest->name: " ",
            'PhoneNumber' => $this->userRequest->phone? $this->userRequest->phone: " ",
            'Email' => $this->userRequest->email? $this->userRequest->email: " ",
            'PageUrl' => ' ',
            'Description' => $this->userRequest->message? $this->userRequest->message: " ",
            'ExternalFormName' => $this->userRequest->form_name? $this->userRequest->form_name: " ",
            'UtmKeyword' => (isset($utm['utm_keyword']))? $utm['utm_keyword'] : " ",
            'UtmCampaign' => (isset($utm['utm_campaign']))? $utm['utm_campaign'] : " ",
            'UtmSource' => (isset($utm['utm_source']))? $utm['utm_source'] : " ",
            'UtmMedium' => (isset($utm['utm_medium']))? $utm['utm_medium'] : " ",
            'UtmContent' => (isset($utm['utm_content']))? $utm['utm_content'] : " ",
            'FirstExternalSource' => 'zelgavan.by',
            'ExternalSource' => 'zelgavan.by',
        ];

        $response = self::CurlSend($url, json_encode($data));
        
        if ($response['IsSuccessFully']) {
//                $res = self::smsSend($data['PhoneNumber']); //временно отключено 
//                if (!empty($res['error'])) {
//                    self::AddErrorLog($res);
//                    throw new CrmException('Ошибка отправки заявки '.(!empty($res['error']['code']) ? '['.$res['error']['code'].']' : ''));
//                }
        } else {
            self::AddErrorLog($response);
            throw new CrmException('Ошибка отправки заявки');
        }
       // self::AddErrorLog(app_path('Jobs/Crm/smsline.php'));
    }

    private function smsSend($PhoneNumber)
    {

        $alphaName = config('services.sms.alphaname');
        $login = config('services.sms.username');
        $pas = config('services.sms.password');
        $API_URL = config('services.sms.url');

        $msisdn = str_replace(['+', '(', ')', '-', ' '], '', $PhoneNumber);
        $weekday = date("l");
        $time = date("H");
        $normalized_weekday = strtolower($weekday);
        $workTime = ['9', '20'];
        if (($normalized_weekday == "saturday")) {
            $workTime = ['9', '20'];
        } elseif ($normalized_weekday == "sunday") {
            $workTime = ['9', '20'];
        }

        if ($workTime[0] <= $time && $workTime[1] > $time) {
            $text = 'Спасибо, мы получили вашу заявку. Менеджер с вами свяжется в ближайшее время и проконсультирует по всем вопросам. Если с вами не смогут связаться, вы всегда можете перезвонить менеджеру по номеру +375296765731';
        } else {
            $text = 'Спасибо, мы получили вашу заявку. Менеджер с вами свяжется в рабочее время с 9.00-20.00 и проконсультирует по всем вопросам. Если с вами не смогут связаться, вы всегда можете перезвонить по номеру +375296765731';
        }


        $smsline = new Smsline($login, $pas, $API_URL);

        $response = $smsline->MessageSingleChannel(
            "sms",
            array(
                "target" => $alphaName,
                "msisdn" => $msisdn,
                "text" => $text,
                "external_id" => "000000002",
                "callback_url" => "https://zelgavan.by/"
            )
        );

        return json_decode($response, JSON_OBJECT_AS_ARRAY);
    }

    private function CurlSend($url, $data){
        $headers = [
            'cache-control: no-cache',
            'Content-Type:application/json',
            'token:3166954f-413f-4018-bb86-3469dbd846fb',
        ];

        $ch = curl_init();
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, JSON_OBJECT_AS_ARRAY);
    }

    private function AddErrorLog($data){
        $path = $_SERVER['DOCUMENT_ROOT'] . '/log/form';
        $time = date('d.m.Y H:i');
        $log = [
            'time' => $time,
            'deta' => $data
        ];
        file_put_contents($path.'/log.txt', print_r($log,true), FILE_APPEND);
    }

}
