<?php

namespace App\Models;

class UserPointsLogModel extends BaseModel
{
    protected $table = 'ink_user_points_log';
    const TYPE_INC = 1; // 积分增加
    const TYPE_DEC = 2; // 积分减少
    // 定义业务类型
    const ACTION_TYPE_PPOJECT = 1; // 项目订单
    const ACTION_TYPE_TRADE = 2; // 二级市场交易
    const ACTION_TYPE_DECOMPOSE = 3; // 分解/捐助
    const ACTION_TYPE_SHOPPING = 4;  //商城
    const ACTION_TYPE_ACTIVITY = 5; // 活动
    const ACTION_TYPE_OTHER = 6; // 其他
    const ACTION_TYPE_PASSPORT_BUY = 7; // 购买通行证
    const ACTION_TYPE_PASSPORT_ADMIN_AIRDROP = 8; // 购买通行证

    public static $actionTypeDesc = [
        self::ACTION_TYPE_PPOJECT => '交易',
        self::ACTION_TYPE_TRADE => '交易',
        self::ACTION_TYPE_DECOMPOSE => '分解/捐助',
        self::ACTION_TYPE_SHOPPING => '商城',
        self::ACTION_TYPE_ACTIVITY => '活动',
        self::ACTION_TYPE_OTHER => '其他',
        self::ACTION_TYPE_PASSPORT_BUY => '购买通行证',
        self::ACTION_TYPE_PASSPORT_ADMIN_AIRDROP => '官方空投',
    ];
    // 使用 create()、save([...]) 或 fill([...]) 等方式一次性赋值多个字段时，Laravel 会检查这些字段是否在模型的 $fillable 属性中声明为允许批量赋值
    protected $fillable = [
        'user_id',
        'amount',
        'type',
        'usage',
        'before_points',
        'after_points',
        'action_type',
        'remark',
        // 如果还有其他字段需要批量赋值，也加进来
    ];

    // 可选：如果你用了 Dcat Admin，推荐加这个 trait，避免时间格式问题
    // use HasDateTimeFormatter;
}
