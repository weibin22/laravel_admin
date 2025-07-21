<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class TradeLstModel extends BaseModel
{
    protected $table = 'ink_trade_list';
    public $timestamps=false;

    //状态
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    const STATUS_THREE = 3;
    const STATUS_FOUR = 4;

    public static $statusMap = [
        self::STATUS_ONE => "出售中",
        self::STATUS_TWO => "冻结中",
        self::STATUS_THREE => "已出售",
        self::STATUS_FOUR => "下架",
    ];

    const FREEZE_STATUS_ONE = 1;
    const FREEZE_STATUS_THREE = 3;
    public static $freezeStatusMap = [
        self::FREEZE_STATUS_ONE => "冻结中",
        self::FREEZE_STATUS_THREE => "待处理",
    ];
}
