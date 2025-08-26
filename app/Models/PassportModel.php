<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassportModel extends BaseModel
{
    protected $table = 'ink_passport';
    public $timestamps = false; // 使用自定义 created_at / updated_at

    protected $fillable = [
        'title', 'season', 'price', 'image', 'start_time', 'end_time', 'created_at', 'updated_at'
    ];

    public function levels()
    {
        return $this->hasMany(PassportLevelModel::class, 'passport_id');
    }
}
