<?php

namespace App\tests\factory\classes\fiscalization;

use mysqli;

class api_ext_chekonline_factory extends api_ext_factory
{
    public static function create(mysqli $db, array $params = []): int
    {
        return self::insert($db, [
            "tax_mode" => "TAX_MODE_SIMPLIFIED_INCOME_MINUS_EXPENSE",
            "tax_calculation_method" => "TAX_CALCULATION_METHOD_BY_ITEMS",
            "ssl" => [
                "cert" => "checkonline/test/certificate__1_.pem",
                "key" => "checkonline/test/privateKey__1_.pem",
            ],
        ]);
    }
}