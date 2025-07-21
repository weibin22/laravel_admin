<?php

namespace App\Models;

class InnerUserModel extends BaseModel
{
    protected $table = 'ink_inner_user';

    //状态
    const STATUS_YES = 1;
    const STATUS_NO = 0;
    public static $statusMap = [
        self::STATUS_YES => "启用",
        self::STATUS_NO => "关闭"
    ];
}
