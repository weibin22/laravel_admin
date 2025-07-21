<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class BoxUserLogModel extends BaseModel
{
    protected $table = 'ink_box_user_log';

    const TYPE_ADD = 1;
    const TYPE_DEL = 2;
    public static $typeMap = [
        self::TYPE_ADD => '新增',
        self::TYPE_DEL => '删除',
    ];

}
