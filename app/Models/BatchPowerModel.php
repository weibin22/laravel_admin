<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class BatchPowerModel extends BaseModel
{
    protected $table = 'ink_batch_power';

    //类型
    CONST TYPE_ONE = 1;
    CONST TYPE_TWO = 2;
    CONST TYPE_THREE = 3;
    CONST TYPE_FOUR = 4;
    public static $typeMap = [
        self::TYPE_ONE => '合成',
        self::TYPE_TWO => '分解',
        self::TYPE_THREE => '置换',
        self::TYPE_FOUR => '批量二级',
    ];
}
