<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassportLevelModel extends Model
{
    protected $table = 'ink_passport_level';
    public $timestamps = false;

    protected $fillable = [
        'passport_id', 'level', 'exp_required', 'created_at', 'updated_at'
    ];

    public function passport()
    {
        return $this->belongsTo(PassportModel::class, 'passport_id');
    }

    public function rewards()
    {
        return $this->hasMany(PassportRewardModel::class, 'level_id', 'id');
    }
}
