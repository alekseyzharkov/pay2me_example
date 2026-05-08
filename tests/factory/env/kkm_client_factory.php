<?php

namespace App\tests\factory\env;

use mysqli;

class kkm_client_factory extends client_factory
{
    public static function create(mysqli $db): int
    {
       return self::insert($db,
            'test_kkm',
            [
                "interface_in" => [
                    "class" => "interface_in_web_form",
                    "id" => 1,
                ],
                "auth" => [
                    "type" => "none"
                ],
                "return" => [
                    "return_url_success" => "https://pay2me.com",
                    "return_url_fail" => "https://yandex.ru",
                ],
                "fiscalization" => [
                    "class" => "api_ext_kkm",
                    "workflow" => "FULL",
                    "params" => [
                        "tax_mode" => "TAX_MODE_COMMON",
                    ],
                    "debug" => true
                ]
            ]
        );
    }
}