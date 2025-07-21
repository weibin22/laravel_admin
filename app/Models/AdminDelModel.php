<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminDelModel extends BaseModel
{
    protected $table = 'ink_admin_del';

    //状态
    const TYPE_ONE = 1;
    const TYPE_TWO = 2;
    public static $typeMap = [
        self::TYPE_ONE => "账号",
        self::TYPE_TWO => "手机号"
    ];

}
