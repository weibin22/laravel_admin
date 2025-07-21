<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class PropUserLogModel extends BaseModel
{
    protected $table = 'ink_prop_user_log';

    //类型
    const TYPE_ADD = 1;
    const TYPE_DEL = 2;
    public static $typeMap = [
        self::TYPE_ADD => '获得',
        self::TYPE_DEL => '扣除',
    ];

    //是否是商家
    const IS_SHOP_NO = 0;
    const IS_SHOP_YES = 1;
    public static $isShopMap = [
        self::IS_SHOP_NO => '否',
        self::IS_SHOP_YES => '是',
    ];

    //来源
    const SOURCE_TYPE_REGISTER = 1;
    const SOURCE_TYPE_INVITE = 2;
    const SOURCE_TYPE_KONGTOU = 3;
    public static $sourceTypeMap = [
        self::SOURCE_TYPE_REGISTER => '注册',
        self::SOURCE_TYPE_INVITE => '邀请',
        self::SOURCE_TYPE_KONGTOU => '官方空投',
    ];
}
