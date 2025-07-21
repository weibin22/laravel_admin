<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class DrawOrderModel extends Model
{

    protected $table = 'ink_draw_order';

    //状态
    const STATUS_ZERO = 0;
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    public static $statusMap = [
        self::STATUS_ZERO => "待支付",
        self::STATUS_ONE => "支付成功",
        self::STATUS_TWO => "订单关闭"
    ];

    //支付类型
    const TYPE_ONE = 1;
    const TYPE_TWO = 2;
    public static $typeMap = [
      self::TYPE_ONE=>'报名支付',
      self::TYPE_TWO=>'最后支付'
    ];
}
