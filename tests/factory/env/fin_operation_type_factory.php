<?php

namespace App\tests\factory\env;

use fin_operation_type;
use mysqli;

class fin_operation_type_factory extends fin_operation_type
{
    public static function create(mysqli $db): int
    {
        static $db_key;

        $db_key++;
        $db->query("INSERT INTO fin_operation_type (id, params, logic, name, description) 
                        VALUES ($db_key, '', 1, 'c2b', 'Оплата')");

        return $db_key;
    }

    public static function truncate(mysqli $db): void
    {
        $db->query('TRUNCATE TABLE fin_operation_type;');
    }
}