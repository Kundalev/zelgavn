<?php
namespace App\Services;
use App\Support\ConsentWithdrawalPurposes;
use App\Support\ConsentWithdrawalCredentials;
use Illuminate\Contracts\View\Factory;
use Illuminate\Mail\MailManager;
use Illuminate\Mail\Mailer;
use Illuminate\Mail\Message;
final class ConsentWithdrawalMailer {
    public function __construct(private MailManager $transports,private Factory $views,private ConsentWithdrawalCredentials $credentials) {}
    public function ready():bool { return $this->usable($this->credentials->read()); }
    private function usable(array $credentials):bool {
        return ($credentials["enabled"]??false)===true
            && filter_var($credentials["username"]??"",FILTER_VALIDATE_EMAIL)!==false
            && is_string($credentials["password"]??null)&&$credentials["password"]!==""
            && config("consent_withdrawal.smtp.transport")==="smtp"
            && config("consent_withdrawal.smtp.scheme")==="smtps";
    }
    public function send(array $data,string $reference):void {
        $credentials=$this->credentials->read();
        if(!$this->usable($credentials))throw new \RuntimeException("Withdrawal delivery is not configured");
        $purpose=ConsentWithdrawalPurposes::ALL[$data["pd_purpose"]]??null;
        if($purpose===null)throw new \InvalidArgumentException("Unknown withdrawal purpose");
        $text="Отзыв согласия на обработку персональных данных\n"
            ."Номер обращения: ".$reference."\nДата получения (UTC): ".gmdate("Y-m-d H:i:s")."\n"
            ."Источник: форма на сайте https://zelgavan.by\n\n"
            ."Цель обработки: ".$purpose."\n"
            ."Имя: ".$data["pd_name"]."\nТелефон: ".$data["pd_phone"]."\n\n"
            ."Суть требований:\n".($data["pd_requirements"]!==""?$data["pd_requirements"]:"Не указана")."\n\n"
            ."Это обращение об отзыве согласия, а не заявка на рекламу или обратный звонок. "
            ."Письмо не подтверждает личность отправителя и не означает автоматического удаления данных.\n";
        $smtp=array_replace(config("consent_withdrawal.smtp"),["username"=>$credentials["username"],"password"=>$credentials["password"]]);
        $sender=$credentials["username"];
        $transport=$this->transports->createSymfonyTransport($smtp);
        $mailer=new Mailer("consent-withdrawal",$this->views,$transport);
        try{
            $sent=$mailer->raw($text,static function(Message $message)use($sender):void {
                $message->from($sender,"Зелёная гавань — персональные данные")
                    ->to("dpo@a-100.by")->subject("Отзыв согласия на обработку персональных данных — zelgavan.by");
            });
        }finally{
            if(method_exists($transport,"stop")){try{$transport->stop();}catch(\Throwable $ignored){}}
        }
        if($sent===null)throw new \RuntimeException("Withdrawal delivery was not acknowledged");
    }
}
