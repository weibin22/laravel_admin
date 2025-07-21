<?php

namespace App\Models;

class KeFuModel extends BaseModel
{

    protected $table = 'ink_kefu';

    //状态
    const STATUS_YES = 1;
    const STATUS_NO = 0;
    public static $statusMap = [
        self::STATUS_YES => "开启",
        self::STATUS_NO => "关闭"
    ];

    //类型
    const TYPE_SHOPPING_KEFU = 1;
    const TYPE_SHOPPING_USER = 2;
    public static $typeMap = [
        self::TYPE_SHOPPING_KEFU => "店铺客服",
        self::TYPE_SHOPPING_USER => "用户中心客服"
    ];


}
