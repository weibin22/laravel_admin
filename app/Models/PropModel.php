<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class PropModel extends BaseModel
{

    const GAS_ID = 1;
    protected $table = 'ink_prop';

    //用途
    const USE_ZERO = 0;
    const USE_ONE = 1;
    public static $useMap = [
        self::USE_ZERO => "只读",
        self::USE_ONE => "可互交",
    ];

    //是否可以交易
    const IS_TRADE_STATUS_NO = 0;
    const IS_TRADE_STATUS_YES = 1;
    public static $isTradeStatusMap = [
        self::IS_TRADE_STATUS_NO => '不可交易',
        self::IS_TRADE_STATUS_YES => '可交易'
    ];

    //是否为整数
    const IS_INTEGER_STATUS_NO = 0;
    const IS_INTEGER_STATUS_YES = 1;
    public static $isIntegerStatusMap = [
        self::IS_INTEGER_STATUS_NO => '非整数',
        self::IS_INTEGER_STATUS_YES => '整数'
    ];
}
