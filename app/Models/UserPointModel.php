<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPointModel extends Model
{
    protected $table = 'ink_user_points';
    public $timestamps = false; // 因为你用了自定义的 int 时间戳字段
    function user()
    {
        return $this->belongsTo('App\Models\UserModel', 'user_id', 'user_id');
    }
}
