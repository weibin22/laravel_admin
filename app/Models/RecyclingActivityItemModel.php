<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecyclingActivityItemModel extends Model
{
    protected $table = 'ink_recycling_activity_item';

    protected $primaryKey = 'id';

    public $incrementing = true;
    public $timestamps = true;
    protected $casts = [
        'id' => 'integer',
        'activity_id' => 'integer',
        'item_id' => 'integer',
        'point_reward' => 'decimal:2',
        'total_number' => 'integer',
        'exchanged_number' => 'integer',
        'created_at' => 'integer',
        'updated_at' => 'integer',
    ];

    protected $fillable = [
        'activity_id',
        'item_id',
        'point_reward',
        'total_number',
        'exchanged_number',
        'created_at',
        'updated_at',
    ];

    public function activity()
    {
        return $this->belongsTo(RecyclingActivityModel::class, 'activity_id', 'id');
    }
        // 处理 INT 类型时间戳
    public function getDateFormat()
    {
        return 'U';
    }
}
