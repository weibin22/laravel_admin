<?php

namespace App\Models;

use Dcat\Admin\Traits\HasDateTimeFormatter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PassportTaskModel extends Model
{
    use HasDateTimeFormatter, SoftDeletes;

    protected $table = 'ink_passport_task';

    protected $dates = ['deleted_at'];

    public $timestamps = false; // created_at / updated_at 手动维护（int）

    protected $fillable = [
        'task_period',
        'task_category',
        'target',
        'title',
        'description',
        'exp_reward',
        'type',
        'status',
        'created_at',
        'updated_at',
    ];

    // 自动维护 int 时间戳
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $time = time();
            $model->created_at = $time;
            $model->updated_at = $time;
        });

        static::updating(function ($model) {
            $model->updated_at = time();
        });
    }
}
