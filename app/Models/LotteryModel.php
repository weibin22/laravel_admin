<?php

namespace App\Models;

class LotteryModel extends BaseModel
{
    protected $table = 'ink_lottery';

    const TYPE_ALL = 1;
    const TYPE_HOLD = 2;
    const TYPE_CONSUME = 3;
    public static $typeMap = [
        self::TYPE_ALL => '全民参与',
        self::TYPE_HOLD => '持有藏品',
        self::TYPE_CONSUME => '消耗藏品',
    ];

    const WHITE_STATUS_NO = 0;
    const WHITE_STATUS_ZHAO = 1;
    const WHITE_STATUS_PHONE = 2;
    public static $whiteStatusMap = [
        self::WHITE_STATUS_NO => '无',
        self::WHITE_STATUS_ZHAO => '快照',
        self::WHITE_STATUS_PHONE => '手机号',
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
}
