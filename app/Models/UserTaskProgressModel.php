<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTaskProgressModel extends Model
{
    protected $table = 'ink_user_task_progress';

    public $timestamps = false; // 表里没有 created_at/updated_at 字段，用 int 时间戳

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    // 任务类型中文映射（方便 grid/form 显示）
    public static function getTaskTypeList(): array
    {
        return [
            1 => '签到',
            2 => '交易',
            3 => '积分商城兑换次数',
            4 => '通行证优先购次数',
            5 => '邀请用户开通先锋通行证',
            6 => '邀请用户开通典藏通行证',
            // ... 根据实际业务继续补充
        ];
    }
    // 周期类型中文映射
    public static function getRecordPeriodList(): array
    {
        return [
            0 => '长期',
            1 => '日常',
            2 => '周常',
            3 => '月常',
        ];
    }
    public function user()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'user_id');
    }
}
