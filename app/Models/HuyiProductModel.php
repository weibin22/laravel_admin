<?php

namespace App\Models;

use Dcat\Admin\Traits\HasDateTimeFormatter;
use Illuminate\Database\Eloquent\Model;

class HuyiProductModel extends Model
{
    use HasDateTimeFormatter;

    const STATUS_OFF = 0;
    const STATUS_ON = 1;
    // 表名
    protected $table = 'ink_huyi_products';

    // 主键
    protected $primaryKey = 'id';

    // 可填充字段
    protected $fillable = [
        'productid', 'name', 'value', 'price', 'discount',
        'public_stock', 'private_stock', 'status', 'synced_at', 'delete_time',
    ];

    // 是否自动维护时间戳
    public $timestamps = false;
}
