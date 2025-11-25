<?php

namespace App\Models;

class MaterialActivityModel extends BaseModel
{

    protected $table = 'ink_material_activity';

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
    const WHITE_STATUS_QUICK = 1;
   // const WHITE_STATUS_PHONE = 2;
    public static $whiteStatusMap = [
        self::WHITE_STATUS_NO => '无',
        self::WHITE_STATUS_QUICK => '快照',
        //self::WHITE_STATUS_PHONE => '手机号',
    ];

    //活动类型
    const ACTIVITY_TYPE_SYNTHESIS = 1;
    const ACTIVITY_TYPE_DECOMPOSE = 2;
    const ACTIVITY_TYPE_REPLACE = 3;
    const ACTIVITY_TYPE_COLORFUL = 4;
    const ACTIVITY_TYPE_LOTTERY = 5;
    const ACTIVITY_TYPE_DRAW = 6;
    const ACTIVITY_TYPE_AIRDROP = 7;
    const ACTIVITY_TYPE_POINTS = 8;
    public static $activityTypeMap = [
        self::ACTIVITY_TYPE_SYNTHESIS => '合成',
        self::ACTIVITY_TYPE_DECOMPOSE => '分解',
        self::ACTIVITY_TYPE_REPLACE => '置换',
        self::ACTIVITY_TYPE_COLORFUL => '缤纷色',
        self::ACTIVITY_TYPE_LOTTERY => '抽奖',
        self::ACTIVITY_TYPE_DRAW => '抽签',
        self::ACTIVITY_TYPE_AIRDROP => '空投',
        self::ACTIVITY_TYPE_POINTS => '分解得积分',
    ];
}
