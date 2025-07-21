<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class RuleModel extends BaseModel
{
    protected $table = 'ink_rule';

    //状态
    const STATUS_ZERO = 0;
    const STATUS_ONE = 1;
    public static $statusMap = [
        self::STATUS_ZERO => '未开启',
        self::STATUS_ONE => '开启'
    ];
}
