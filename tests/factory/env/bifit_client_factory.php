<?php

namespace App\tests\factory\env;

use mysqli;

class bifit_client_factory extends client_factory
{
    public static function create(mysqli $db): int
    {
       return self::insert($db,
           'test_bifit',
           [
               "interface_in" => [
                   "class" => "interface_in_web_form",
                   "id" => 1,
                   "request_in" => ["sign_string_return" => false],
                   "response_in" => [
                       "decline_auth_ext_expired" => false,
                       "hide_params_list" => [],
                   ],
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
                   "params" => ["tax_mode" => "TAX_MODE_COMMON"],
                   "tax_mode" => "TAX_MODE_COMMON",
                   "class" => "api_ext_bifit",
                   "id" => 27,
                   "workflow_class" => "fiscalize_full",
                   "cashier_name" => "Иванов",
                   "debug" => true,
               ],
               "client_aggregation" => [5102687],
           ]
        );
    }
}