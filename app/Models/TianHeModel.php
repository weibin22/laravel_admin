<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TianHeModel extends BaseModel
{
    protected $table = 'ink_tianhe';

    //类型
    const TYPE_OPEN = 1;
    const TYPE_ISSUE = 2;
    const TYPE_TRANSFER = 3;
    const TYPE_DESTROY = 4;
    public static $typeMap = [
        self::TYPE_OPEN => "开户",
        self::TYPE_ISSUE => "发行",
        self::TYPE_TRANSFER => "转移",
        self::TYPE_DESTROY => "销毁"
    ];
}
