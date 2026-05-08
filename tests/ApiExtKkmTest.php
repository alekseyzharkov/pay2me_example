<?php

declare(strict_types=1);

namespace App\tests;

use api_ext_kkm;
use App\tests\factory\classes\fiscalization\api_ext_kkm_factory;
use App\tests\factory\env\fin_operation_log_factory;
use App\tests\factory\env\kkm_client_factory;
use fin_operation_log;
use PHPUnit\Framework\TestCase;
use request_response_http;
use Exception;

final class ApiExtKkmTest extends ApiExtTest
{
    public function testKkm()
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $receipt = $this->make_receipt();
        $api_ext_kkm = $this->create_api_ext_kkm();
        $result = $api_ext_kkm
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                ''
            );

        // @todo
        print_r($result);
        die();
    }

    private function create_fin_operation_log_mock(): fin_operation_log
    {
        $fin_operation_log_db_key = fin_operation_log_factory::create(
            $this->db,
            kkm_client_factory::create($this->db)
        );

        return $this->getMockBuilder('fin_operation_log')
            ->setConstructorArgs([[
                'db_key' => $fin_operation_log_db_key
            ], $this->db])
            ->setMethods(['save_to_db'])
            ->getMock();
    }

    private function create_api_ext_kkm(): api_ext_kkm
    {
        $api_ext_kkm_id = api_ext_kkm_factory::create($this->db);

        return (new api_ext_kkm(['id' => $api_ext_kkm_id], $this->db));
    }
}