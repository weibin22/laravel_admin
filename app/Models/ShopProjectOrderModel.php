<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class ShopProjectOrderModel extends BaseModel
{
    protected $table = 'ink_shop_project_order';
    public $timestamps = false;

    //状态
    const STATUS_UNAUDITED = 0;
    const STATUS_SUCCESS = 1;
    const STATUS_FAIL = 2;
    public static $statusMap = [
        self::STATUS_UNAUDITED => "待支付",
        self::STATUS_SUCCESS => "支付成功",
        self::STATUS_FAIL => "支付失败",
    ];

    //类型
    const TYPE_R_CHOU = 10;
    const TYPE_LUCK = 15;
    const TYPE_Z_CHOU = 20;
    public static $typeMap = [
        self::TYPE_R_CHOU => "认筹",
        self::TYPE_LUCK => "幸运购",
        self::TYPE_Z_CHOU => "众筹",
    ];

    //是否虚假挂单
    const IS_FAKE_STATUS_NO = 0;
    const IS_FAKE_STATUS_YES = 1;
    public static $isFakeStatusMap = [
        self::IS_FAKE_STATUS_NO => "非虚假挂单",
        self::IS_FAKE_STATUS_YES => "虚假挂单",
    ];
}
