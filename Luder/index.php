<?php
date_default_timezone_set('Asia/Manila');

$data = [
    "META" => [
        "APP_NAME" => "LOADER",
        "APP_VERSION_CODE" => 1,
        "VERSION_REASON" => "you are using the outdated app please wait for online update.",
        "UPDATE_URL" => "https://t.me/Roxy_chnn"
    ],
    "DATA" => [
        [
            "URL" => "https://qamods.x10.mx/connect",
            "NAME" => "Migurdia Owl v1",
            "LOGO" => "https://raw.github.com/Roxy-K373/Cheyter-akomain/Luder/Assets/roxy_logo.png",
            "DOWNLOAD" => "https://github.com/Roxy-K373/Cheyter-ako/raw/main/libRoxyv1.so",
            "GAME" => "com.garena.game.codm",
            "ARCH" => "64bit",
            "KEY" => "20001112",
            "TYPE" => "CODM",
            "STATUS" => "ACTIVE"
        ],   
        [
            "URL" => "https://qamods.x10.mx/connect",
            "NAME" => "Migurdia Owl v2",
            "LOGO" => "https://raw.github.com/Roxy-K373/Cheyter-akomain/Luder/Assets/roxy_logo.png",
            "DOWNLOAD" => "https://github.com/Roxy-K373/Cheyter-ako/raw/main/libRoxyv2.so",
            "GAME" => "com.garena.game.codm",
            "ARCH" => "64bit",
            "KEY" => "20001112",
            "TYPE" => "CODM",
            "STATUS" => "ACTIVE"
        ],     
        [
            "URL" => "https://qamods.x10.mx/connect",
            "NAME" => "Migurdia Owl v3",
            "LOGO" => "https://raw.github.com/Roxy-K373/Cheyter-akomain/Luder/Assets/roxy_logo.png",
            "DOWNLOAD" => "https://github.com/Roxy-K373/Cheyter-ako/raw/main/libRoxyv3.so",
            "GAME" => "com.garena.game.codm",
            "ARCH" => "64bit",
            "KEY" => "20001112",
            "TYPE" => "CODMGR",
            "STATUS" => "ACTIVE"
        ],  
    ]
];

header("Content-Type: application/json");
echo base64_encode(json_encode($data));
