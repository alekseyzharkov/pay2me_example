<?php

declare(strict_types=1);

namespace App\tests;

use api_ext_bifit;
use App\tests\factory\classes\fiscalization\api_ext_bifit_factory;
use App\tests\factory\env\bifit_client_factory;
use App\tests\factory\env\fin_operation_log_factory;
use fin_operation_log;
use PHPUnit\Framework\TestCase;
use request_response_http;
use Exception;

final class ApiExtBifitTest extends ApiExtTest
{
    public function testNoExceptions(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_bifit = $this->create_api_ext_bifit();
        $request_response_http_mock
            ->expects($this->exactly(3))
            ->method('send_request')
            ->willReturnOnConsecutiveCalls(
                $this->returnValue($this->set_token_response()),
                $this->returnValue($this->make_send_receipt_response_http(100)),
                $this->returnValue($this->make_get_receipt_info_response())
            );

        $result = $api_ext_bifit
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertTrue($result['success']);
        $this->assertSame($result['error_code'], 0);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'success');
        $this->assertSame($result['uuid'], 100);
    }

    public function testSingleExceptions(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_bifit = $this->create_api_ext_bifit();
        $request_response_http_mock
            ->expects($this->exactly(5))
            ->method('send_request')
            ->willReturnOnConsecutiveCalls(
                $this->returnValue($this->set_token_response()),
                $this->throwException(new Exception('test')),
                $this->returnValue($this->set_token_response()),
                $this->returnValue($this->make_send_receipt_response_http(100)),
                $this->returnValue($this->make_get_receipt_info_response())
            );

        $result = $api_ext_bifit
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertTrue($result['success']);
        $this->assertSame($result['error_code'], 0);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'success');
        $this->assertSame($result['uuid'], 100);
    }

    public function testMultipleExceptions(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_bifit = $this->create_api_ext_bifit();
        $request_response_http_mock
            ->expects($this->exactly(5))
            ->method('send_request')
            ->willReturnOnConsecutiveCalls(
                $this->returnValue($this->set_token_response()),
                $this->throwException(new Exception('test')),
                $this->returnValue($this->set_token_response()),
                $this->returnValue($this->make_send_receipt_response_http(100)),
                $this->throwException(new Exception('test'))
            );

        $result = $api_ext_bifit
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertFalse($result['success']);
        $this->assertEmpty($result['error_code']);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'failed');
    }

    public function testMultipleContinuousExceptions(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_bifit = $this->create_api_ext_bifit();
        $request_response_http_mock
            ->expects($this->exactly(2))
            ->method('send_request')
            ->willReturnOnConsecutiveCalls(
                $this->throwException(new Exception('test')),
                $this->throwException(new Exception('test')),
            );

        $result = $api_ext_bifit
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertFalse($result['success']);
        $this->assertEmpty($result['error_code']);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'failed');
    }

    public function testPendingStatusResponse(): void
    {
        $fin_operation_log_mock = $this->create_fin_operation_log_mock();
        $request_response_http_mock = $this->create_request_response_http_mock();
        $receipt = $this->make_receipt();
        $api_ext_bifit = $this->create_api_ext_bifit();
        $request_response_http_mock
            ->expects($this->exactly(6))
            ->method('send_request')
            ->willReturnOnConsecutiveCalls(
                $this->returnValue($this->set_token_response()),
                $this->returnValue($this->make_send_receipt_response_http(100)),
                $this->returnValue($this->make_get_receipt_info_response('QUEUE')),
                $this->returnValue($this->set_token_response()),
                $this->returnValue($this->make_send_receipt_response_http(100)),
                $this->returnValue($this->make_get_receipt_info_response()),
            );

        $result = $api_ext_bifit
            ->send_receipt(
                $fin_operation_log_mock,
                $receipt,
                'capture',
                '',
                $request_response_http_mock
            );

        $this->assertSame($result['request_id'], $fin_operation_log_mock->id_request);
        $this->assertTrue($result['success']);
        $this->assertSame($result['error_code'], 0);
        $this->assertEmpty($result['error_messages']);
        $this->assertSame($result['status'], 'success');
        $this->assertSame($result['uuid'], 100);
    }

    private function create_fin_operation_log_mock(): fin_operation_log
    {
        $fin_operation_log_db_key = fin_operation_log_factory::create(
            $this->db,
            bifit_client_factory::create($this->db)
        );

        return $this->getMockBuilder('fin_operation_log')
            ->setConstructorArgs([[
                'db_key' => $fin_operation_log_db_key
            ], $this->db])
            ->setMethods(['save_to_db'])
            ->getMock();
    }

    private function create_api_ext_bifit(): api_ext_bifit
    {
        $api_ext_bifit_id = api_ext_bifit_factory::create($this->db);

        return (new api_ext_bifit(['id' => $api_ext_bifit_id], $this->db));
    }

    private function make_send_receipt_response_http(int $response): request_response_http
    {
        $request_response = new request_response_http();
        $request_response->body_raw = $response;

        return $request_response;
    }

    private function make_get_receipt_info_response(string $status = 'SUCCESS'): request_response_http
    {
        $request_response = new request_response_http();
        $request_response->body_raw = json_encode([
            'status' => $status,
        ]);

        return $request_response;
    }

    private function set_token_response(): request_response_http
    {
        $request_response = new request_response_http();
        $request_response->body_raw = json_encode([
            'access_token' => 'token'
        ]);

        return $request_response;
    }
}