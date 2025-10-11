<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassportRewardModel extends Model
{
    protected $table = 'ink_passport_reward';
    public $timestamps = true;

    // 添加 fillable 属性
    protected $fillable = ['passport_id', 'level_id', 'reward_category', 'reward_ref_id', 'reward_amount', 'created_at', 'updated_at'];
    const TYPE_INFO = [
        1 => '藏品',
        2 => '道具',
        3 => '盲盒',
        4 => '每月优先购次数',
        5 => '手续费费率',
        6 => '每日盲盒额度',
        7 => '积分商城折扣',
        8 => '卡槽',
        9 => '每周盲盒额度',
        10 => '每月盲盒额度',
    ];
    // 定义反向关系到 ink_passport_level
    public function level()
    {
        return $this->belongsTo(PassportLevelModel::class, 'level_id', 'id');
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
