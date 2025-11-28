<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LotteryDrawLogModel extends Model
{
    use SoftDeletes;

    protected $table = 'ink_lottery_draw_log';

    protected $casts = [
        'reward_detail' => 'json',
    ];

    public function activity()
    {
        return $this->belongsTo(LotteryActivityModel::class, 'activity_id');
    }
    public function user()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'user_id');
    }
}
