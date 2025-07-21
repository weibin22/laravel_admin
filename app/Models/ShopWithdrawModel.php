<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopWithdrawModel extends BaseModel
{
    protected $table = 'ink_shop_withdraw';

    //状态
    const STATUS_ZERO = 0;
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    public static $statusMap = [
        self::STATUS_ZERO => "待打款",
        self::STATUS_ONE => "打款成功",
        self::STATUS_TWO => "打款失败"
    ];

    //是否异常订单
    const IS_ABNORMAL_NO = 0;
    const  IS_ABNORMAL_YES = 1;
    public static $isAbnormalMap = [
        self::IS_ABNORMAL_NO => "正常订单",
        self::IS_ABNORMAL_YES => "异常订单"
    ];

}
