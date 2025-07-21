<?php

namespace App\Models;


class AirdropModel extends BaseModel
{
    protected $table = 'ink_airdrop';

    //状态
    const DEDUCT_GAS_STATUS_DEFAULT = 0;
    const DEDUCT_GAS_STATUS_PROCESSING = 1;
    const DEDUCT_GAS_STATUS_SUCCEED = 10;
    const DEDUCT_GAS_STATUS_FAILED = -1;
    public static $deductGaseStatusMap = [
        self::DEDUCT_GAS_STATUS_DEFAULT => "默认未执行",
        self::DEDUCT_GAS_STATUS_PROCESSING => "待处理",
        self::DEDUCT_GAS_STATUS_SUCCEED => "空投成功",
        self::DEDUCT_GAS_STATUS_FAILED => "空投失败"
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

    // 快照状态
    const SNAPSHOT_STATUS_NO = 0;
    const SNAPSHOT_STATUS_YES = 1;
    const SNAPSHOT_STATUS_EXEC = 2;
    public static $snapshotStatusMap = [
        self::SNAPSHOT_STATUS_NO => '未开始',
        self::SNAPSHOT_STATUS_YES => '快照中',
        self::SNAPSHOT_STATUS_EXEC => '快照结束',
    ];
}
