<?php

use App\tests\DB;

trait setup_testing_db
{
    protected function setUp(): void
    {
        $this->db = ENV::db_connect(
            DB::HOST,
            DB::USER_NAME,
            DB::USER_PASSWORD,
            DB::NAME,
            DB::CHARSET
        );
    }
}
