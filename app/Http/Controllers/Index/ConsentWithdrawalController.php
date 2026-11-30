<?php
namespace App\Http\Controllers\Index;
use App\Http\Controllers\Controller;
use App\Services\ConsentWithdrawalMailer;
use App\Support\ConsentWithdrawalPurposes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
final class ConsentWithdrawalController extends Controller {
    public function store(Request $request,ConsentWithdrawalMailer $delivery):JsonResponse {
        $type=strtolower(trim(explode(";",$request->header("Content-Type",""))[0]));
        if(!in_array($type,["application/json","application/x-www-form-urlencoded"],true)){
            return response()->json(["result"=>false,"message"=>"Неподдерживаемый формат обращения."],415)->header("Cache-Control","no-store, private");
        }
        if((int)$request->server("CONTENT_LENGTH",0)>32768||strlen($request->getContent())>32768){
            return response()->json(["result"=>false,"message"=>"Обращение слишком большое."],413)
                ->header("Cache-Control","no-store, private");
        }
        $input=$request->isJson()?$request->json()->all():$request->request->all();
        $validator=Validator::make($input,[
            "pd_purpose"=>["required","string",Rule::in(array_keys(ConsentWithdrawalPurposes::ALL))],
            "pd_name"=>["required","string","max:100","regex:/\\S/u","not_regex:/[\\r\\n]/"],
            "pd_phone"=>["required","string","max:32",static function($attribute,$value,$fail):void{
                if(!is_string($value)||!preg_match('/^\+?[0-9()\s.-]+$/',$value)){
                    $fail("Укажите корректный номер телефона.");return;
                }
                $digits=preg_replace('/\D/',"",$value);
                if(strlen($digits)<7||strlen($digits)>15)$fail("Укажите корректный номер телефона.");
            }],
            "pd_requirements"=>["nullable","string","max:3000"],
            "website"=>["prohibited"],
        ],[
            "pd_purpose.required"=>"Выберите цель обработки.",
            "pd_purpose.in"=>"Выберите цель из списка.",
            "pd_name.required"=>"Укажите ваше имя.",
            "pd_name.max"=>"Имя не должно превышать 100 символов.",
            "pd_phone.required"=>"Укажите номер телефона.",
            "pd_requirements.max"=>"Текст не должен превышать 3000 символов.",
        ]);
        if($validator->fails()){
            return response()->json(["result"=>false,"message"=>"Проверьте заполнение формы.","errors"=>$validator->errors()->toArray()],422)
                ->header("Cache-Control","no-store, private");
        }
        $data=$validator->validated();
        if(!$delivery->ready()){
            return response()->json(["result"=>false,"message"=>"Отправка временно недоступна. Направьте отзыв на dpo@a-100.by."],503)
                ->header("Cache-Control","no-store, private");
        }
        $data["pd_name"]=trim($data["pd_name"]);
        $data["pd_phone"]=(str_starts_with(trim($data["pd_phone"]),"+")?"+":"").preg_replace('/\D/',"",$data["pd_phone"]);
        $data["pd_requirements"]=trim($data["pd_requirements"]??"");
        $reference=(string)Str::uuid();
        try{$delivery->send($data,$reference);}
        catch(\Throwable $exception){
            Log::warning("Consent withdrawal delivery failed",["reference"=>$reference,"exception_class"=>get_class($exception)]);
            return response()->json(["result"=>false,"reference"=>$reference,
                "message"=>"Не удалось подтвердить отправку. Попробуйте позже или направьте отзыв на dpo@a-100.by."],503)
                ->header("Cache-Control","no-store, private");
        }
        return response()->json(["result"=>true,"reference"=>$reference,
            "message"=>"Отзыв согласия направлен ответственному. Номер обращения: ".$reference.". Это подтверждение отправки обращения, а не удаления данных."])
            ->header("Cache-Control","no-store, private");
    }
}
