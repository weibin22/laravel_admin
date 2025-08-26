<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassportRewardModel extends Model
{
    protected $table = 'ink_passport_reward';
    public $timestamps = false;

    protected $fillable = [
        'passport_id', 'level', 'reward_category', 'reward_ref_id', 'reward_amount', 'created_at', 'updated_at'
    ];

    public function level()
    {
        return $this->belongsTo(PassportLevelModel::class, 'level_id');
    }

    public function passport()
    {
        return $this->belongsTo(PassportModel::class, 'passport_id');
    }
}
