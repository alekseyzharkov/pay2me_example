<?php

namespace App\tests\factory\classes\fiscalization;

use mysqli;

class api_ext_kkm_factory extends api_ext_factory
{
    public static function create(mysqli $db, array $params = []): int
    {
        return self::insert($db, [
            "api_url" => "https://api.online.kkm1.ru/fr/api/v2/Complex",
            "credentials" => [
                "token" => "f190bd01-1cb0-11ee-a01b-5ec035c58ddf",
            ]
        ]);
    }
}