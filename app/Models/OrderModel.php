<?php

namespace App\Models;

class OrderModel extends BaseModel
{
    protected $table = 'ink_order';

    //状态
    const STATUS_ZERO = 0;
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    public static $statusMap = [
        self::STATUS_ZERO => "待支付",
        self::STATUS_ONE => "已支付",
        self::STATUS_TWO => "订单关闭"
    ];

}
