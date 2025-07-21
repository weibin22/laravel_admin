<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeModel extends BaseModel
{
    protected $table = 'ink_exchange';

    //活动类型
    const TYPE_ONE = 1;
    const TYPE_TWO = 2;
    const TYPE_THREE = 3;
    public static $typeMap = [
        self::TYPE_ONE => "兑换项目白名单",
        self::TYPE_TWO => "兑换虚拟平台物品",
        //self::TYPE_THREE => "兑换实体商品"
    ];

   //状态
    const STATUS_NO = 0;
    const STATUS_YES = 1;
    public static $statusMap = [
        self::STATUS_NO => "关闭",
        self::STATUS_YES => "开启",
    ];

}
