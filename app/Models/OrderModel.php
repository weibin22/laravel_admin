<?php

namespace App\Models;

class OrderModel extends BaseModel
{
    protected $table = 'ink_order';

    //状态
    const STATUS_ZERO = 0;
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    const STATUS_REFUND = 3;
    const STATUS_SHIPPED = 4;
    const STATUS_FINISHED = 5;
    public static $statusMap = [
        self::STATUS_ZERO => "待支付",
        self::STATUS_ONE => "已支付",
        self::STATUS_TWO => "订单关闭",
        self::STATUS_REFUND => "已退款",
        self::STATUS_SHIPPED => "待收货",
        self::STATUS_FINISHED => "已完成"
    ];

}
