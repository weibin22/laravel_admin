<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class ShopProjectModel extends BaseModel
{
    protected $table = 'ink_shop_project';
    public $timestamps = false;

    //是否活动专属图
    const ACTIVITY_STATUS_NO = 0;
    const ACTIVITY_STATUS_YES = 10;
    public static $activityStatusMap = [
        self::ACTIVITY_STATUS_NO => '否',
        self::ACTIVITY_STATUS_YES => '是',
    ];

    //状态
    const STATUS_UNAUDITED = 0;
    const STATUS_ROLL = 5;
    const STATUS_IDENTIFY = 10;
    const STATUS_LUCK = 15;
    const STATUS_CROWD = 20;
    const STATUS_SUCCESS = 30;
    public static $statusMap = [
        self::STATUS_UNAUDITED => '待操作',
        self::STATUS_ROLL => '预约中',
        self::STATUS_IDENTIFY => '认筹中',
        self::STATUS_LUCK => '幸运购中',
        self::STATUS_CROWD => '众筹中',
        self::STATUS_SUCCESS => '已完成',
    ];
}
