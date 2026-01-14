<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PictureConfigModel extends Model
{
    protected $table = 'ink_picture_config';

    protected $primaryKey = 'picture_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $guarded = [];

    protected $casts = [
        'config_value' => 'array',     // 自动 json ↔ array 转换（推荐）
        'created_at'   => 'integer',
    ];
    const  TYPE_LEGENDARY_BADGE = 1;
    const TYPE_MAP = [
        self::TYPE_LEGENDARY_BADGE => '传奇勋章',
    ];

    // 如果你希望 created_at 不自动维护（因为是 int 类型）
    public $timestamps = false;

    /**
     * 获取配置类型的中文名称
     */
    public function getConfigTypeTextAttribute(): string
    {

        return self::TYPE_MAP[$this->config_type] ?? '未知类型(' . $this->config_type . ')';
    }
    protected static function boot()
    {
        parent::boot();

        // ⭐⭐⭐ 核心：只在「真正 insert」时写 created_at
        static::creating(function ($model) {
            if (empty($model->created_at)) {
                $model->created_at = time();
            }
        });

        static::saving(function ($model) {
            // 確保是 array
            $config = (array) $model->config_value;

            // 如果為 0 就移除這個 key
            if (isset($config['mall_monthly_limit']) && $config['mall_monthly_limit'] == 0) {
                unset($config['mall_monthly_limit']);
            }
            if (isset($config['mall_discount']) && $config['mall_discount'] == 100) {
                unset($config['mall_discount']);
            }


            $model->config_value = $config;
        });
    }
    protected $fillable = [
        'picture_id',
        'config_type',
        'config_value',
    ];
    public function picture()
    {
        return $this->belongsTo(PictureModel::class, 'picture_id', 'id');
    }
}
