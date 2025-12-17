<?php

namespace App\Models;

use Dcat\Admin\Traits\HasDateTimeFormatter;
use Illuminate\Database\Eloquent\Model;

class ShoppingReviewModel extends Model
{
    use HasDateTimeFormatter;

    protected $table = 'ink_shopping_review';

    protected $casts = [
        'images' => 'json',
    ];

    // 状态映射
    public function getStatusLabelAttribute()
    {
        $labels = [
            -1 => '拒绝',
            0 => '待审',
            1 => '通过',
        ];
        return $labels[$this->status] ?? '未知';
    }

    // 评分显示为星星（可选）
    public function getRatingStarsAttribute()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
    // 处理 INT 类型时间戳
    public function getDateFormat()
    {
        return 'U';
    }
    function user()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'user_id');
    }
    function shopping()
    {
        return $this->belongsTo(ShoppingModel::class, 'shopping_id', 'id');
    }
}
