<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class ResaleOrderModel extends BaseModel
{
    protected $table = 'ink_resale_order';

    const STATUS_ZERO = 0;
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    public static $statusMap = [
        self::STATUS_ZERO => '待支付',
        self::STATUS_ONE => '支付成功',
        self::STATUS_TWO => '支付失败',
    ];
}
