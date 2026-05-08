<?php

namespace App\tests\factory\classes\fiscalization;

use mysqli;

class api_ext_factory
{
    private const TABLE_NAME = 'api_ext';

    public static function truncate(mysqli $db): void
    {
        $db->query('TRUNCATE TABLE ' . self::TABLE_NAME);
    }

    protected static function insert(mysqli $db, array $params): int {
        static $db_key;

        $db_key++;

        $db->query("INSERT INTO " . self::TABLE_NAME . " (id, params, name, description, version, dt_creation, dt_last_update)
                            VALUES($db_key, '" . json_encode($params) . "', 'Test platform', '', 1, '2022-11-28 13:21:39.000', '2022-11-28 13:21:39.000')");

        return $db_key;
    }
}