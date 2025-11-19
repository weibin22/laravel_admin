<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LotteryChanceModel extends Model

{
    use SoftDeletes;

    protected $table = 'ink_lottery_chances';

    protected $fillable = [
        'activity_id',
        'phone',
        'num',
    ];

    protected $dates = ['deleted_at'];

    public $timestamps = false; // 表里只有 created_at，手动维护

    protected $casts = [
        'activity_id' => 'integer',
        'num'         => 'integer',
    ];

    // 创建时间字段名是 created_at
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;
}
