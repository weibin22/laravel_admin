<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegisterActivityModel extends BaseModel
{
    protected $table = 'ink_register_activity';

    //状态
    const STATUS_YES = 1;
    const STATUS_NO = 0;
    public static $statusMap = [
        self::STATUS_YES => "开启",
        self::STATUS_NO => "关闭"
    ];

    //活动类型
    const TYPE_ONE = 1;
    public static $typeMap = [
        self::TYPE_ONE => "邀请好友获得"
    ];

}
