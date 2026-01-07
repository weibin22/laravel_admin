<?php

namespace App\Models;

class GoodsOrderModel extends BaseModel
{
    protected $table = 'ink_physical_orders';

    const STATUS_PAID      = 1; // 已付款
    const STATUS_SHIPPED   = 2; // 已发货
    const STATUS_COMPLETED = 3; // 已完成
    const STATUS_CANCELED  = 4; // 已退款

    // 如果需要状态描述映射
    public static $statusLabels = [
        self::STATUS_PAID      => '已付款',
        self::STATUS_SHIPPED   => '已发货',
        self::STATUS_COMPLETED => '已完成',
        self::STATUS_CANCELED  => '已退款',
    ];

    function user()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'user_id');
    }
    function goods()
    {
        return $this->belongsTo(PhysicalGoodModel::class, 'goods_id', 'id');
    }
}
