<?php
namespace App\Support;
final class ConsentWithdrawalCredentials {
    public function read():array {
        $path=config("consent_withdrawal.credentials_path");
        if(!is_string($path)||$path===""||is_link($path)||!is_readable($path))return [];
        try{
            $data=json_decode(file_get_contents($path,false,null,0,4096),true,8,JSON_THROW_ON_ERROR);
            if(!is_array($data)||!is_string($data["username"]??null)||!is_string($data["password"]??null))return [];
            return ["enabled"=>($data["enabled"]??false)===true,"username"=>$data["username"],"password"=>$data["password"]];
        }catch(\Throwable $exception){return [];}
    }
}
