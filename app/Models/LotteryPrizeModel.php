<?php

namespace App\Models;


class LotteryPrizeModel extends BaseModel
{
    protected $table = 'ink_lottery_prize';

    protected $fillable = [
        'activity_id', 'name', 'type', 'target_id', 'target_name',
        'target_image',
        'target_num',
        'stock',
        'current_stock',
        'sort',
        'status',
    ];



    // 奖品类型映射
    const TYPE_MAP = [
        0 =>'谢谢参与',
        1 => '数字藏品',
        2 => '道具',
        3 => '盲盒',
        // 4 => '实物',
        5 => '积分',
    ];


    public function activity()
    {
        return $this->belongsTo(LotteryActivityModel::class, 'activity_id');
    }

    public function getTypeLabelAttribute()
    {
        return self::TYPE_MAP[$this->type] ?? '未知';
    }


}
