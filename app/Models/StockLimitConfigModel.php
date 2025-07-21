<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class StockLimitConfigModel extends BaseModel
{
    protected $table = 'ink_stock_limit_config';

    // 类型
    const TYPE_ACTIVITY = 1;
    const TYPE_PROJECT = 4;
    const TYPE_OFFICIAL = 5;
    const TYPE_FURTHER = 6;
    const TYPE_LOTTERY = 7;
    const TYPE_DRAW = 8;
    const TYPE_AIRDROP = 9;

    public static $typeMap = [
        self::TYPE_ACTIVITY => '合成 分解 置换 缤纷',
        self::TYPE_PROJECT => '项目',
        self::TYPE_OFFICIAL => '官方商城',
        self::TYPE_FURTHER => '熔炉',
        self::TYPE_LOTTERY => '抽奖',
        self::TYPE_DRAW => '抽签',
        self::TYPE_AIRDROP => '空投',
    ];
}
