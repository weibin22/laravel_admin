<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecyclingActivityModel extends Model
{
    protected $table = 'ink_recycling_activity';

    protected $primaryKey = 'id';

    public $incrementing = true;
    public $timestamps = true;

    protected $casts = [
        'id' => 'integer',
        'start_time' => 'integer',
        'end_time' => 'integer',
        'status' => 'integer',
        'created_at' => 'integer',
        'updated_at' => 'integer',
    ];

    protected $fillable = [
        'name',
        'description',
        'start_time',
        'end_time',
        'status',
        'created_at',
        'updated_at',
    ];

    public function items()
    {
        return $this->hasMany(RecyclingActivityItemModel::class, 'activity_id', 'id');
    }

        // 处理 INT 类型时间戳
    public function getDateFormat()
    {
        return 'U';
    }
}
