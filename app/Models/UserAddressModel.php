<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddressModel extends Model
{
    protected $table = 'ink_user_address';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'receiver_name', 'receiver_phone', 'province',
        'city', 'district', 'address_detail', 'remark', 'is_default',
        'created_at', 'updated_at',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($m) => $m->created_at = $m->created_at ?: time());
        static::updating(fn($m) => $m->updated_at = time());
    }

    public function user()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'user_id');
    }

    public function getIsDefaultLabelAttribute()
    {
        return $this->is_default
            ? '<span class="label label-success">默认</span>'
            : '<span class="label label-default">—</span>';
    }
}
