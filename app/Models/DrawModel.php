<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class DrawModel extends BaseModel
{

    protected $table = 'ink_draw';

    //活动类型
    const TYPE_ALL_FREE = 1;
    const TYPE_HOLD_MATERIAL = 2;
    const TYPE_CONSUME_MATERIAL = 3;
    public static $typeMap = [
        self::TYPE_ALL_FREE => '全部免费',
        self::TYPE_HOLD_MATERIAL => '持有',
        self::TYPE_CONSUME_MATERIAL => '消耗',
    ];

// 状态
    const STATUS_PUBLISHED = 10;
    const STATUS_WHITE_ONGOING = 15;
    const STATUS_ONGOING = 20;
    const STATUS_ENDED = 30;
    public static $statusMap = [
        self::STATUS_PUBLISHED => '已发布',
        self::STATUS_WHITE_ONGOING => '已发布', // 白名单状态修改后对外不显示
        self::STATUS_ONGOING => '进行中',
        self::STATUS_ENDED => '已完成',
    ];

    //白名单类型
    const WHITE_STATUS_NO = 0;
    const WHITE_STATUS_PHOTO = 1;
    const WHITE_STATUS_PHONE = 2;
    public static $whiteStatusMap = [
        self::WHITE_STATUS_NO => '无',
        self::WHITE_STATUS_PHOTO => '快照',
        self::WHITE_STATUS_PHONE => '手机号',
    ];
}
