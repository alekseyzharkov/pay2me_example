<?php

namespace App\tests\factory\env;

use fin_operation_log;
use mysqli;

class fin_operation_log_factory extends fin_operation_log
{
    private const TABLE_NAME = 'fin_operation_log';

    public static function create(mysqli $db, $client_in_id, array $params = []): int
    {
        static $db_key;

        $db_key++;

        $fin_operation_type_id = fin_operation_type_factory::create($db);

        $db->query("INSERT INTO " . self::TABLE_NAME . " (db_key,parent,service,service_type,interface_in,interface_out,client_owner,client_in,client_out,fin_operation_type,fin_instrument,payment_page_mode,auth_ext_type,state,id,params,ip_src_request,dt_request,dt_state,dt_last_update,id_request,id_order,currency_in,amount_in,amount_in_authorized,amount_in_captured,amount_in_cancelled,amount_in_refunded,currency_out,amount_out,amount_out_authorized,amount_out_captured,amount_out_cancelled,amount_out_refunded,pan_masked_src,token_src,id_wallet_src,exp_year_src,exp_month_src,pan_masked_dst,token_dst,id_wallet_dst,exp_year_dst,exp_month_dst,processor_code_1,processor_code_2,processor_code_3,processor_code_4,processor_code_5,processor_desc_1,processor_desc_2,processor_desc_3,processor_desc_4,processor_desc_5,processor_id_1,processor_id_2,processor_id_3,processor_id_4,processor_id_5) VALUES
                          ($db_key,0,1,2,1,70,0,$client_in_id,0,$fin_operation_type_id,0,3,2,7,'0mur9be2o5','" . json_encode($params) . "','109.252.170.21','2025-10-15 13:55:45.579','2025-10-15 13:56:21.977','2025-10-15 14:01:06.785','396552','146826',0,100.00,0.00,100.00,0.00,0.00,0,100.00,0.00,100.00,0.00,0.00,'220138xxxxxx0047','','',0,0,'','','',0,0,0,0,-999999,-999999,-999999,'Approved','','','','','772D21CC538DFEE1','528897032045','Z1ZWWV','','')");

        return $db_key;
    }

    public static function truncate(mysqli $db): void
    {
        $db->query('TRUNCATE TABLE ' . self::TABLE_NAME);

        client_factory::truncate($db);
        fin_operation_type_factory::truncate($db);
    }
}