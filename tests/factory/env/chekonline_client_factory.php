<?php

namespace App\tests\factory\env;

use mysqli;

class chekonline_client_factory extends client_factory
{
    public static function create(mysqli $db): int
    {
       return self::insert($db,
            'test_checkonline',
            [
                "interface_in" => [
                    "class" => "interface_in_web_form",
                    "id" => 1,
                    "request_in" => ["sign_string_return" => false],
                    "response_in" => ["decline_auth_ext_expired" => false, "hide_params_list" => []],
                ],
                "auth" => [
                    "type" => "none",
                    "type_" => "hmac-sha256",
                    "secret_key" => "E0511B5BDF7B831C445C7B6D4BF75C17",
                ],
                "payment_page" => ["mode" => 3],
                "return" => [
                    "return_url_success" => "https://pay2me.com",
                    "return_url_fail" => "https://yandex.ru",
                ],
                "fiscalization" => [
                    "class" => "api_ext_chekonline",
                    "id" => 2,
                    "workflow" => "FULL",
                    "authorize_receipt" => [
                        "params" => [
                            "tax_mode" => "TAX_MODE_COMMON",
                            "place" =>
                                "620063, Свердловская обл., г. Екатеринбург, ул. Белинского, стр. 108, помещ. 12",
                        ],
                        "items" => [
                            [
                                "qty" => 1,
                                "tax_id" => "TAX_ID_VAT_20",
                                "description" => "Авансовый платеж",
                                "line_attribute" => "LINE_ATTRIBUTE_PREPAID",
                                "pay_attribute" => "PAY_ATTRIBUTE_ADVANCE",
                            ],
                        ],
                    ],
                    "params" => ["tax_mode" => "TAX_MODE_COMMON"],
                    "debug" => true,
                ],
                "client_aggregation" => [5102687],
            ]
        );
    }
}