<?php

namespace App\Models;

class PictureUserLogModel extends BaseModel
{
    protected $table = 'ink_picture_user_log';

    //类型
    const TYPE_ADD = 10;
    const TYPE_DEL = -10;
    public static $typeMap = [
        self::TYPE_ADD => '新增',
        self::TYPE_DEL => '删除',
    ];

}
