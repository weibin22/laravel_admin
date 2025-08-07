<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class ShoppingModel extends BaseModel
{
    protected $table = "ink_shopping";


    //是否消耗
    const IS_CONSUME_STATUS_NO = 0;
    const IS_CONSUME_STATUS_YES = 1;
    public static $isConsumeStatusMap = [
        self::IS_CONSUME_STATUS_NO => '否',
        self::IS_CONSUME_STATUS_YES => '是'
    ];
    //状态
    const STATUS_NO = 0;
    const STATUS_YES = 1;
    public static $statusMap = [
        self::STATUS_NO=>'关闭',
        self::STATUS_YES=>'开启'
    ];

    //是否可积分支付
    const IS_POINTS_USEABLE_NO = 0;
    const IS_POINTS_USEABLE_YES = 1;
    public static $isPointsUseableMap = [
        self::IS_POINTS_USEABLE_NO => '否',
        self::IS_POINTS_USEABLE_YES => '是'
    ];
}

?>
