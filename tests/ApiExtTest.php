<?php

declare(strict_types=1);

namespace App\tests;

use App\tests\factory\classes\fiscalization\api_ext_factory;
use App\tests\factory\env\fin_operation_log_factory;
use PHPUnit\Framework\TestCase;
use request_response_http;
use setup_testing_db;
use mysqli;

class ApiExtTest extends TestCase
{
    use setup_testing_db;

    protected mysqli $db;

    protected function tearDown(): void
    {
        api_ext_factory::truncate($this->db);
        fin_operation_log_factory::truncate($this->db);

        $this->db->close();
    }

    protected function create_request_response_http_mock(): request_response_http
    {
        return $this->getMockBuilder('request_response_http')
            ->setMethods(['send_request'])
            ->getMock();
    }

    protected function make_receipt(): array
    {
        return json_decode('
            {
                "params": 
                    {
                        "customer_contact":"a.zharkov@pay2me.ru",
                        "tax_mode":"TAX_MODE_SIMPLIFIED_INCOME_MINUS_EXPENSE",
                        "place":"www.site.ru",
                        "document_type":"DOCUMENT_TYPE_CREDIT"
                    },
                "items":
                    [
                        {"price":"9.99","description":"Оплата курса 1","pay_attribute":"PAY_ATTRIBUTE_FULL_PAYMENT","line_attribute": "LINE_ATTRIBUTE_SERVICE","tax_id":"TAX_ID_VAT_20"},
                        {"price":"10.52","description":"Оплата курса 2","pay_attribute":"PAY_ATTRIBUTE_PARTIAL_PAYMENT","qty":2,"agent_mode":"AGENT_MODE_BANK_AGENT", "agent_data": {"phone":"+79031008418","operation":"выдача наличных"},"supplier_data":{"phone":"+79031008418","name":"Иванов Иван Иванович", "inn":"123456789012"}}
                    ],
                "payments": 
                    {
                        "cash":9.99,"non_cash":10.52, "advance_payment":50.00, "credit":10.00, "consideration":5.00
                    }
            }', true);
    }
}