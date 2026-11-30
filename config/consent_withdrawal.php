<?php
return [
    "credentials_path"=>storage_path("app/private/consent-withdrawal-smtp.json"),
    "smtp"=>[
        "transport"=>"smtp","scheme"=>"smtps","host"=>"smtp.hoster.by","port"=>465,
        "timeout"=>15,"local_domain"=>"zelgavan.by",
    ],
];
