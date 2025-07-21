<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class PfpModel extends BaseModel
{
    protected $table = 'ink_pfp';
    public $timestamps=false;


    //是否可以二级交易
    const IS_TRADE_STATUS_NO = 0;
    const IS_TRADE_STATUS_YES = 1;
    public static $isTradeStatusMap = [
        self::IS_TRADE_STATUS_NO => '否',
        self::IS_TRADE_STATUS_YES => '是'
    ];
}
