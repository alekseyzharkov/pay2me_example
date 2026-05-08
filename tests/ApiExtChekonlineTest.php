<?php

declare(strict_types=1);

use App\tests\ApiExtTest;
use App\tests\factory\classes\fiscalization\api_ext_chekonline_factory;
use App\tests\factory\env\chekonline_client_factory;
use App\tests\factory\env\fin_operation_log_factory;
use PHPUnit\Framework\TestCase;

final class ApiExtChekonlineTest extends ApiExtTest
{
    public function testNoExceptions(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_chekonline = $this->create_api_ext_chekonline();
        $request_response_http_mock
            ->expects($this->once())
            ->method('send_request')
            ->will($this->returnValue(
                $this->make_request_response_http(200)
            ));

        $result = $api_ext_chekonline
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertTrue($result['success']);
        $this->assertEmpty($result['error_code']);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'pending');
    }

    public function testErrorCode(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_chekonline = $this->create_api_ext_chekonline();
        $request_response_http_mock
            ->expects($this->exactly(2))
            ->method('send_request')
            ->willReturnOnConsecutiveCalls(
                $this->returnValue($this->make_request_response_http(500)),
                $this->returnValue($this->make_request_response_http(200))
            );

        $result = $api_ext_chekonline
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertTrue($result['success']);
        $this->assertEmpty($result['error_code']);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'pending');
    }

    public function testSingleExceptions(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_chekonline = $this->create_api_ext_chekonline();
        $request_response_http_mock
            ->expects($this->exactly(2))
            ->method('send_request')
            ->willReturnOnConsecutiveCalls(
                $this->throwException(new Exception('test')),
                $this->returnValue($this->make_request_response_http(200))
            );

        $result = $api_ext_chekonline
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertTrue($result['success']);
        $this->assertEmpty($result['error_code']);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'pending');
    }

    public function testMultipleExceptions(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_chekonline = $this->create_api_ext_chekonline();
        $request_response_http_mock
            ->expects($this->exactly(2))
            ->method('send_request')
            ->will(
                $this->throwException(new Exception('test'))
            );

        $result = $api_ext_chekonline
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertEmpty($result['success']);
        $this->assertEmpty($result['error_code']);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'failed');
    }

    private function create_fin_operation_log_mock(): fin_operation_log
    {
        $fin_operation_log_db_key = fin_operation_log_factory::create(
            $this->db,
            chekonline_client_factory::create($this->db)
        );

        return $this->getMockBuilder('fin_operation_log')
            ->setConstructorArgs([[
                'db_key' => $fin_operation_log_db_key
            ], $this->db])
            ->setMethods(['save_to_db'])
            ->getMock();
    }

    private function create_api_ext_chekonline(): api_ext_chekonline
    {
        $api_ext_chekonline_id = api_ext_chekonline_factory::create($this->db);

        return (new api_ext_chekonline(['id' => $api_ext_chekonline_id], $this->db));
    }

    private function make_request_response_http(int $http_code): request_response_http
    {
        $request_response = new request_response_http();
        $request_response->body_raw = '{"Response":{"Error":0,"QR":"test"}}';
        $request_response->info = ['http_code' => $http_code];

        return $request_response;
    }
}