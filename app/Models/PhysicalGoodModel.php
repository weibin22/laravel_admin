<?php

namespace App\Models;

use DateTimeInterface;

class PhysicalGoodModel extends BaseModel
{

    protected $table = 'ink_physical_goods';


    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $now = time();  // 获取当前 Unix 时间戳
            $model->created_at = $now;
            $model->updated_at = $now;
        });

        static::updating(function ($model) {
            $model->updated_at = time();
        });
    }
    const STATUS_ON = 1;
    const STATUS_OFF = 0;
    public static $statusMap = [
        self::STATUS_ON => "开启",
        self::STATUS_OFF => "关闭"
    ];

}
