<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassportLevelModel extends Model
{
    protected $table = 'ink_passport_level';
    public $timestamps = true;

    // 添加 fillable 属性
    protected $fillable = ['passport_id', 'level', 'exp_required', 'created_at', 'updated_at'];
    // 定义与 ink_passport_reward 的一对多关系
    public function rewards()
    {
        return $this->hasMany(PassportRewardModel::class, 'level_id', 'id');
    }

    // 定义反向关系到 ink_passport
    public function passport()
    {
        return $this->belongsTo(PassportModel::class, 'passport_id', 'id');
    }

    // 处理 INT 类型时间戳
    public function getDateFormat()
    {
        return 'U';
    }

    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::createFromTimestamp($value);
    }

    public function getUpdatedAtAttribute($value)
    {
        return \Carbon\Carbon::createFromTimestamp($value);
    }

    public function setCreatedAtAttribute($value)
    {
        $this->attributes['created_at'] = $value instanceof \Carbon\Carbon ? $value->timestamp : (int) $value;
    }

    public function setUpdatedAtAttribute($value)
    {
        $this->attributes['updated_at'] = $value instanceof \Carbon\Carbon ? $value->timestamp : (int) $value;
    }
}
