<?php

namespace App\tests\factory\classes\fiscalization;

use mysqli;

class api_ext_bifit_factory extends api_ext_factory
{
    public static function create(mysqli $db, array $params = []): int
    {
        return self::insert($db, [
            "api_url" => "https://fp-test.bifit.com/processing-api",
            "credentials" => [
                "token" => "P5cKbUUD9uSSrSlGdzspLblvBnD0GzTAE0cLmAPSEMxJ79DtLE",
            ],
            "group" => "group_code_48429",
            "payment_address_url" => "api.pay2me.com",
            "inn" => "7554554350",
            "callback_url" => "bifit_callback/",
            "company_email" => "test@mail.ru",
            "tax_mode" => "TAX_MODE_SIMPLIFIED_INCOME_MINUS_EXPENSE",
            "need_resend_at_fail" => true,
            "count_resend_attempts" => "3",
            "cashier_name" => "Админ",
        ]);
    }
}