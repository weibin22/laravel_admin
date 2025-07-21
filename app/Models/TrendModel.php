<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class TrendModel extends BaseModel
{
    protected $table = 'ink_trend';

    const IS_TOP_STATUS_NO = 0;
    const IS_TOP_STATUS_YES = 1;
    public static $isTopStatusMap = [
        self::IS_TOP_STATUS_NO => '否',
        self::IS_TOP_STATUS_YES => '是',
    ];
}
