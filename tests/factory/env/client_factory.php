<?php

namespace App\tests\factory\env;

use client;
use mysqli;

class client_factory extends client
{
    private const TABLE_NAME = 'client';

    protected static function insert(mysqli $db, string $client_id, array $params = []): int
    {
        static $db_key;

        $db_key++;

        $db->query("INSERT INTO " . self::TABLE_NAME . " (db_key, client_type, permission, id, params, in_out, id_public, name, description, access_token, dt_creation, dt_last_update, dt_exp_access_token)
                VALUES ($db_key, 2, 0, '" . $client_id. "', '" . json_encode($params) . "', 1, '" . $client_id. "', '', '', '" . $client_id. "', '2024-05-20 12:26:48.000', '2024-05-20 12:26:53.000', '2024-04-19 08:35:22.000');");

        return $db_key;
    }

    public static function truncate(mysqli $db): void
    {
        $db->query('TRUNCATE TABLE ' . self::TABLE_NAME);
    }
}