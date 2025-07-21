<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class ShopConsumeConfigModel extends BaseModel
{
    protected $table = 'ink_shop_consume_config';

    //类型
    const TYPE_OPEN_SHOP = 1;
    const TYPE_SHOP_SERIES= 2;
    public static $typeMap = [
        self::TYPE_OPEN_SHOP => '开店',
        self::TYPE_SHOP_SERIES => '系列',
    ];
}
