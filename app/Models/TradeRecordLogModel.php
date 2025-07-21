<?php

namespace App\Models;


class TradeRecordLogModel extends BaseModel
{

    protected $table = 'ink_trade_record_log';


    //是否真实记录
    const IS_REAL_STATUS_NO = 0;
    const IS_REAL_STATUS_YES = 1;
    public static $isRealStatusMap = [
        self::IS_REAL_STATUS_NO => "虚拟记录",   //虚拟记录
        self::IS_REAL_STATUS_YES => "真实记录",   //真实记录
    ];
}
