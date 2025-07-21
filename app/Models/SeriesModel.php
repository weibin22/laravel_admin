<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class SeriesModel extends BaseModel
{
    protected $table = 'ink_series';

    //状态
    const STATUS_CLOSE = 0;
    const STATUS_OPEN = 10;
    public static $statusMap = [
        self::STATUS_CLOSE => '关闭',
        self::STATUS_OPEN => '开启',
    ];

}
