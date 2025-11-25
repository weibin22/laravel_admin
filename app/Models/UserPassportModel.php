<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserPassportModel extends Model
{
    use SoftDeletes;

    protected $table = 'ink_user_passport';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'passport_id',
        'level',
        'exp',
        'service_fee_discount',
        'mall_discount',
        'priority_monthly_purchase_limit',
        'mall_daily_purchase_limit',
        'mall_weekly_purchase_limit',
        'mall_monthly_purchase_limit',
        'slot_num',
        'serial_no',
        'created_at',
        'updated_at'
        // 注意：不要把 deleted_at 放进 fillable！
    ];

    // 完全清空 deleted_at 相关的 cast，让它走 datetime 默认逻辑
    protected $casts = [
        // created_at / updated_at 继续保持整型
        'created_at' => 'integer',
        'updated_at' => 'integer',
        // 千万不要写 deleted_at => 'integer'！
    ];

    // 必须加这一行！否则/Laravel 官方要求
    protected $dates = ['deleted_at'];

    protected static function boot()
    {
        parent::boot();

        // 只维护你自己的整型时间戳
        static::creating(function ($model) {
            $now = time();
            $model->created_at = $now;
            $model->updated_at = $now;
        });

        static::updating(function ($model) {
            $model->updated_at = time();
        });

        // 绝对、绝对、绝对不要再写 deleting 事件！！！
        // SoftDeletes 会自动把 deleted_at 写成 datetime，任何手动干预都会爆炸
    }
    // 关联用户表
    public function user()
    {
        return $this->belongsTo(\App\Models\UserModel::class, 'user_id', 'user_id');
    }

    // 关联通行证赛季表（假设表名是 passports）
    public function passport()
    {
        return $this->belongsTo(\App\Models\PassportModel::class, 'passport_id', 'id');
    }
}
