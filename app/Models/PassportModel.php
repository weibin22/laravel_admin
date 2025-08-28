<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassportModel extends Model
{
    const STATUS_OFF = 0;
    const STATUS_ON = 1;
    protected $table = 'ink_passport';
    public $timestamps = true;
    const TYPE_INFO = [1 => '大众通行证', 2 => '高级通行证'];

    // 添加 fillable 属性
    protected $fillable = ['title', 'season', 'price', 'image', 'start_time', 'end_time', 'type', 'status', 'created_at', 'updated_at'];
    // 定义与 ink_passport_level 的一对多关系
    public function levels()
    {
        return $this->hasMany(PassportLevelModel::class, 'passport_id', 'id');
    }

    // 定义与 ink_passport_reward 的 HasManyThrough 关系
    public function rewards()
    {
        return $this->hasManyThrough(
            PassportRewardModel::class,
            PassportLevelModel::class,
            'passport_id', // 中间模型的外键
            'level_id',    // 目标模型的外键
            'id',          // 主模型的主键
            'id'           // 中间模型的主键
        );
    }

    // 处理 INT 类型时间戳
    public function getDateFormat()
    {
        return 'U';
    }
}
