<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LotteryActivityModel extends BaseModel
{
    use SoftDeletes;
    protected $table = 'ink_lottery_activity';

    const TYPE_NAMELIST = 1;  //名单
    const TYPE_POINTS = 2;    //积分
    const TYPE_ACTIVITY = 3;    //拉新活动
    protected $fillable = [
        'name',
        'description',
        'start_at',
        'end_at',
        'max_draws_per_user',
        'max_draws_per_day',
        'status',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at'   => 'datetime',
    ];

    public function prizes()
    {
        return $this->hasMany(LotteryPrizeModel::class, 'activity_id');
    }
    /*     public function toArray()
{
    dd($this->attributes, $this->casts, get_parent_class($this));
    return parent::toArray();
} */
}
