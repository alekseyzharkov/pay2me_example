<?php

class api_ext_kkm extends api_ext_fiscalization
{
    // Таблица 2: Типы документов для команды «Открытие чека»
    public const DOCUMENT_TYPE_DEBIT = 0;                       // Приход
    public const DOCUMENT_TYPE_CREDIT = 1;                      // Расход
    public const DOCUMENT_TYPE_DEBIT_REFUND = 2;                // Возврат прихода
    public const DOCUMENT_TYPE_CREDIT_REFUND = 3;               // Возврат расхода
    public const DOCUMENT_TYPE_DEBIT_CORRECTION = 128;          // Коррекция прихода
    public const DOCUMENT_TYPE_CREDIT_CORRECTION = 129;         // Коррекция расхода

    // Таблица 3: Налоги
    public const TAX_ID_VAT_20 = 1;                             // НДС 20%
    public const TAX_ID_VAT_10 = 2;                             // НДС 10%
    public const TAX_ID_VAT_0 = 3;                              // НДС 0%
    public const TAX_ID_NO_VAT = 4;                             // Без налога
    public const TAX_ID_BET_20_120 = 5;                         // Ставка 20/120
    public const TAX_ID_BET_10_110 = 6;                         // Ставка 10/110
    public const TAX_ID_VAT_5 = 7;                              // НДС 5%
    public const TAX_ID_VAT_7 = 8;                              // НДС 7%
    public const TAX_ID_BET_5_105 = 9;                          // Ставка 5/105
    public const TAX_ID_BET_7_107 = 10;                         // Ставка 7/107

    // Таблица 4: Режим налогообложения (флаговое поле, нельзя комбинировать через "|", множественность применима только в настроках самой кассы)
    public const TAX_MODE_COMMON = 1;                           // Общая
    public const TAX_MODE_SIMPLIFIED_INCOME = 2;                // Упрощённая доход
    public const TAX_MODE_SIMPLIFIED_INCOME_MINUS_EXPENSE = 4;  // Упрощённая доход минус расход
    public const TAX_MODE_SINGLE_TAX_IMPUTED_INCOME = 8;        // Единый налог на вменённый доход
    public const TAX_MODE_SINGLE_AGRICULTURAL_TAX = 16;         // Единый сельскохозяйственный налог
    public const TAX_MODE_PATENT_TAXATION = 32;                 // Патентная система налогообложения

    // Таблица 5: Признак способа расчёта
    public const PAY_ATTRIBUTE_FULL_PREPAYMENT = 1;             // Полная предварительная оплата до момента передачи предмета расчёта
    public const PAY_ATTRIBUTE_PREPAYMENT = 2;                  // Частичная предварительная оплата до момента передачи предмета расчёта
    public const PAY_ATTRIBUTE_ADVANCE = 3;                     // Аванс
    public const PAY_ATTRIBUTE_FULL_PAYMENT = 4;                // Полная оплата, в том числе с учётом аванса (предварительной оплаты) в момент передачи предмета расчёта
    public const PAY_ATTRIBUTE_PARTIAL_PAYMENT = 5;             // Частичная оплата предмета расчёта в момент его передачи с последующей оплатой в кредит
    public const PAY_ATTRIBUTE_CREDIT = 6;                      // Передача предмета расчёта без его оплаты в момент его передачи с последующей оплатой в кредит
    public const PAY_ATTRIBUTE_CREDIT_PAYMENT = 7;              // Оплата предмета расчёта после его передачи с оплатой в кредит (оплата кредита)

    // Таблица 6: Признак агента (флаговое поле, допустимо комбинирование через "|")
    public const AGENT_MODE_BANK_AGENT = 1;                     // Оказание услуг покупателю (клиенту) пользователем, являющимся банковским платёжным агентом
    public const AGENT_MODE_BANK_SUBAGENT = 2;                  // Оказание услуг покупателю (клиенту) пользователем, являющимся банковским платёжным субагентом
    public const AGENT_MODE_PAYMENT_AGENT = 4;                  // Оказание услуг покупателю (клиенту) пользователем, являющимся платёжным агентом
    public const AGENT_MODE_PAYMENT_SUBAGENT = 8;               // Оказание услуг покупателю (клиенту) пользователем, являющимся платёжным субагентом
    public const AGENT_MODE_ATTORNEY = 16;                      // Осуществление расчёта с покупателем (клиентом) пользователем, являющимся поверенным
    public const AGENT_MODE_COMMISSION = 32;                    // Осуществление расчёта с покупателем (клиентом) пользователем, являющимся комиссионером
    public const AGENT_MODE_ANOTHER = 64;                       // Осуществление расчёта с покупателем (клиентом) пользователем, являющимся агентом и не являющимся банковским платёжным агентом (субагентом), платёжным агентом (субагентом), поверенным, комиссионером

    // Таблица 7: Признак предмета расчёта
    public const LINE_ATTRIBUTE_GOODS = 1;                      // О реализуемом товаре, за исключением подакцизного товара (наименование и иные сведения, описывающие товар)
    public const LINE_ATTRIBUTE_EXCISABLE = 2;                  // О реализуемом подакцизном товаре (наименование и иные сведения, описывающие товар)
    public const LINE_ATTRIBUTE_WORK = 3;                       // О выполняемой работе (наименование и иные сведения, описывающие работу)
    public const LINE_ATTRIBUTE_SERVICE = 4;                    // Об оказываемой услуге (наименование и иные сведения, описывающие услугу)
    public const LINE_ATTRIBUTE_BETTING = 5;                    // О приёме ставок при осуществлении деятельности по проведению азартных игр
    public const LINE_ATTRIBUTE_BETTING_WIN = 6;                // О выплате денежных средств в виде выигрыша при осуществлении деятельности по проведению азартных игр
    public const LINE_ATTRIBUTE_LOTTERY = 7;                    // О приёме денежных средств при реализации лотерейных билетов, электронных лотерейных билетов, приёме лотерейных ставок при осуществлении деятельности по проведению лотерей
    public const LINE_ATTRIBUTE_LOTTERY_WIN = 8;                // О выплате денежных средств в виде выигрыша при осуществлении деятельности по проведению лотерей
    public const LINE_ATTRIBUTE_GRANTING_RIGHTS = 9;            // О предоставлении прав на использование результатов интеллектуальной деятельности или средств индивидуализации
    public const LINE_ATTRIBUTE_PREPAID = 10;                   // Об авансе, задатке, предоплате, кредите, взносе в счёт оплаты, пени, штрафе, вознаграждении, бонусе и ином аналогичном предмете расчёта
    public const LINE_ATTRIBUTE_REWARD = 11;                    // О вознаграждении пользователя, являющегося платёжным агентом (субагентом), банковским платёжным агентом (субагентом), комиссионером, поверенным или иным агентом
    public const LINE_ATTRIBUTE_ITEMS = 12;                     // О предмете расчёта, состоящем из предметов, каждому из которых может быть присвоено значение от «1» до «11»
    public const LINE_ATTRIBUTE_NON_ITEMS = 13;                 // О предмете расчёта, не относящемуся к предметам расчёта, которым может быть присвоено значение от «1» до «12» и от «14» до «18»
    public const LINE_ATTRIBUTE_TRANSFER_PROPERTY_RIGHTS = 14;  // О передаче имущественных прав
    public const LINE_ATTRIBUTE_NON_OPERATING_INCOME = 15;      // О внереализационном доходе
    public const LINE_ATTRIBUTE_TAX_REDUCTION = 16;             // О суммах расходов, уменьшающих сумму налога (авансовых платежей) в соответствии с пунктом 3.1 статьи 346.21 Налогового кодекса Российской Федерации
    public const LINE_ATTRIBUTE_TRADE_FEE = 17;                 // О суммах уплаченного торгового сбора
    public const LINE_ATTRIBUTE_RESORT_FEE = 18;                // О курортном сборе
    public const LINE_ATTRIBUTE_DEPOSIT = 19;                   // Залог
    public const LINE_ATTRIBUTE_EXPENSE = 20;                   // О суммах произведенных расходов в соответствии со статьей 346.16 Налогового кодекса Российской Федерации, уменьшающих доход
    public const LINE_ATTRIBUTE_OPS_IP = 21;                    // о страховых взносах на обязательное пенсионное страхование, уплачиваемых ИП, не производящими выплаты и иные вознаграждения физическим лицам
    public const LINE_ATTRIBUTE_OPS = 22;                       // о страховых взносах на обязательное пенсионное страхование, уплачиваемых организациями и ИП, производящими выплаты и иные вознаграждения физическим лицам
    public const LINE_ATTRIBUTE_OMS_IP = 23;                    // о страховых взносах на обязательное медицинское страхование, уплачиваемых ИП, не производящими выплаты и иные вознаграждения физическим лицам
    public const LINE_ATTRIBUTE_OMS = 24;                       // о страховых взносах на обязательное медицинское страхование, уплачиваемые организациями и ИП, производящими выплаты и иные вознаграждения физическим лицам
    public const LINE_ATTRIBUTE_OSS = 25;                       // о страховых взносах на обязательное социальное страхование на случай временной нетрудоспособности и в связи с материнством, на обязательное социальное страхование от несчастных случаев на производстве и профессиональных заболеваний
    public const LINE_ATTRIBUTE_CASINO = 26;                    // о приеме и выплате денежных средств при осуществлении казино и залами игровых автоматов расчетов с использованием обменных знаков игорного заведения
    public const LINE_ATTRIBUTE_PAYMENT = 27;                   // о выдаче денежных средств банковским платежным агентом
    public const LINE_ATTRIBUTE_ATNM = 30;                      // о реализуемом подакцизном товаре, подлежащем маркировке средством идентификации, не имеющем кода маркировки
    public const LINE_ATTRIBUTE_ATM = 31;                       // о реализуемом подакцизном товаре, подлежащем маркировке средством идентификации, имеющем код маркировки
    public const LINE_ATTRIBUTE_TNM = 32;                       // о реализуемом товаре, подлежащем маркировке средством идентификации, не имеющем кода маркировки, за исключением подакцизного товара
    public const LINE_ATTRIBUTE_TM = 33;                        // о реализуемом товаре, подлежащем маркировке средством идентификации, имеющем код маркировки, за исключением подакцизного товара

    // Вид оплаты
    public const PAYMENT_TYPE_CASH = 'Cash';                     // наличные
    public const PAYMENT_TYPE_NON_CASH = 'NonCash';              // безналичный
    public const PAYMENT_TYPE_ADVANCE_PAYMENT = 'AdvancePayment';// предварительная оплата (зачет аванса и (или) предыдущих платежей)
    public const PAYMENT_TYPE_CREDIT = 'Credit';                 // постоплата (кредит)
    public const PAYMENT_TYPE_CONSIDERATION = 'Consideration';   // иная форма оплаты (встречное предоставление)

    public const DEFAULT_RESEND_ATTEMPTS = 3;

    private const ITEM_PARAMS = [
        'pay_attribute'  => 'PAY_ATTRIBUTE',
        'tax_id'         => 'TAX_ID',
        'line_attribute' => 'LINE_ATTRIBUTE',
        'agent_mode'     => 'AGENT_MODE',
    ];

    private const STATUS_SUCCESS = 'success';
    private const STATUS_PENDING = 'pending';
    private const STATUS_FAILED = 'failed';

    /**
     * @throws Exception
     */
    protected function convert_common_data()
    {
        $this->request_data = [
            'Group'         => $this->fiscalization_params['credentials']['token'],
            'Device'        => 'auto',
            'RequestId'     => static::get_request_id(),
            'ClientId'      => $this->fin_operation_log->client_in->id_public ?? null,
            'DocumentType'  => $this->document_type,
            'UserRequisite' => [
                'Title' => 'Order ID',
                'Value' => $this->fin_operation_log->id_order,
            ],
            'PhoneOrEmail'  => $this->contact,
            'TaxMode'       => (int)$this->fiscalization_params['tax_mode'],
            'Place'         => (isset($this->fiscalization_params['place']))
                ? $this->fiscalization_params['place']
                : null,
        ];

        $allow_credit = false;
        foreach ($this->items as $item) {
            foreach (self::ITEM_PARAMS as $param_name => $const_prefix) {
                if (
                    isset($item[$param_name])
                    && is_string($item[$param_name])
                    && (strpos($item[$param_name], $const_prefix) === 0)
                    && defined('self::' . $item[$param_name])
                ) {
                    $item[$param_name] = constant('self::' . $item[$param_name]);
                }
            }

            $line_to_add = [
                'PayAttribute' => isset($item['pay_attribute']) ? (int)$item['pay_attribute'] : self::PAY_ATTRIBUTE_FULL_PAYMENT,
                'TaxId'        => isset($item['tax_id']) ? (int)$item['tax_id'] : self::TAX_ID_NO_VAT,
                'Description'  => empty($item['description']) ? '' : (string)$item['description'],
            ];

            if (isset($item['line_attribute'])) {
                $line_to_add['LineAttribute'] = (int)$item['line_attribute'];
            }
            if (isset($item['agent_mode'])) {
                $line_to_add['AgentModes'] = (int)$item['agent_mode'];
            }
            if (isset($item['agent_data'])) {
                if (isset($item['agent_data']['operation'])) {
                    $line_to_add['AgentData']['Operation'] = $item['agent_data']['operation'];
                }
                if (isset($item['agent_data']['phone'])) {
                    $line_to_add['AgentData']['Phone'] = ENV::fix_phone($item['agent_data']['phone']);
                }
            }
            if (isset($item['supplier_data'])) {
                if (isset($item['supplier_data']['phone'])) {
                    $line_to_add['ProviderData']['Phone'] = ENV::fix_phone($item['supplier_data']['phone']);
                }
                if (isset($item['supplier_data']['name'])) {
                    $line_to_add['ProviderData']['Name'] = $item['supplier_data']['name'];
                }
                if (isset($item['supplier_data']['inn'])) {
                    $line_to_add['ProviderData']['INN'] = $item['supplier_data']['inn'];
                }
            }

            if (empty($item['qty'])) {
                $item['qty'] = 1;
            }
            $line_to_add['Qty'] = (int)((float)$item['qty'] * 1000); // Количество в тысячных долях;
            $line_to_add['Price'] = (int)((float)$item['price'] * 100); // Цена в копейках

            $this->request_data['Lines'][] = $line_to_add;
            $allow_credit = $allow_credit || ($line_to_add['PayAttribute'] == self::PAY_ATTRIBUTE_PARTIAL_PAYMENT);
        }

        if (!empty($payment)) {
            if (isset($payment['non_cash'])) {
                $this->request_data[self::PAYMENT_TYPE_NON_CASH] = [(int)((float)$payment['non_cash'] * 100), 0, 0];
            }
            if (isset($payment['cash'])) {
                $this->request_data[self::PAYMENT_TYPE_CASH] = (int)((float)$payment['cash'] * 100);
            }
            if (isset($payment['advance_payment'])) {
                $this->request_data[self::PAYMENT_TYPE_ADVANCE_PAYMENT] = (int)((float)$payment['advance_payment'] * 100);
            }
            if (isset($payment['credit'])) {
                if (!$allow_credit) {
                    throw new Exception(
                        self::ERRORS[2]['message'] . ' | ' . __METHOD__ . ' | at least one item should contain pay_attribute=PAY_ATTRIBUTE_PARTIAL_PAYMENT to use credit',
                        self::ERRORS[2]['code'],
                    );
                }
                $this->request_data[self::PAYMENT_TYPE_CREDIT] = (int)((float)$payment['credit'] * 100);
            }
            if (isset($payment['consideration'])) {
                $this->request_data[self::PAYMENT_TYPE_CONSIDERATION] = (int)((float)$payment['consideration'] * 100);
            }
        } else {
            $this->request_data[self::PAYMENT_TYPE_NON_CASH] = [$this->calculate_lines_total_cost(), 0, 0];
        }
    }

    private function calculate_lines_total_cost(): int
    {
        $line_cost = 0;
        foreach ($this->request_data['Lines'] as $line) {
            $line_cost += (int)($line['Price'] * ($line['Qty'] / 1000));
        }

        return $line_cost;
    }

    /**
     * @throws Exception
     */
    protected function prepare_send_receipt_request(array $params, array $data): request_response_http
    {
        $request_out = new request_response_http();
        $request_out->method = 'POST';
        $request_out->url = $params['api_url'];
        $request_out->headers_array = ['Content-Type' => 'application/json'];
        $request_out->body_array = ENV::remove_null_elements_from_array($data);
        $request_out->body_raw = json_encode($request_out->body_array);

        return $request_out;
    }

    protected function parse_receipt_response(): void
    {
        if (!isset($this->response_out)) {
            return;
        }

        $response_error = $this->response_error($this->response_out->body_array);
        $success = !$response_error;
        $result_status = $success
            ? $this->receipt_successfully_sent($this->response_out->body_array)
                ? self::STATUS_SUCCESS
                : self::STATUS_PENDING
            : self::STATUS_FAILED;

        $this->fin_operation_log_work->params['fiscalization']['state'][$this->receipt_purpose][$this->log_index] = $result_status;
        $this->fin_operation_log_work->save_to_db();

        $this->return_data = [
            'request_id'     => $this->request_data['RequestId'],
            'success'        => $success,
            'error_code'     => $response_error['error_code'] ?? null,
            'error_messages' => $response_error['error_message'] ?? null,
            'status'         => $result_status,
            'uuid'           => null,
            'qr'             => $this->response_out->body_array['QR'] ?? null,
        ];
    }

    private function response_error(array $response_data): ?array
    {
        if (!empty($response_data['Response']['Error'])) {
            $response_error['error_code'] = $response_data['Response']['Error'];
            if (!empty($response_data['Response']['ErrorMessage'])) {
                $response_error['error_message'] = $response_data['Response']['ErrorMessage'];
            }

            return $response_error;
        }

        if (!empty($response_data['name'])) {
            $response_error['error_code'] = $response_data['code'] ?? null;
            $response_error['error_message'] = $response_data['message'] ?? $response_data['name'];

            return $response_error;
        }
        return null;
    }

    private function receipt_successfully_sent(array $response_data): bool
    {
        return !empty($response_data['FiscalDocNumber'])
            && !empty($response_data['DocNumber'])
            && !empty($response_data['FiscalSign']);
    }

    protected function need_resend(): bool
    {
        return false;
    }
}
