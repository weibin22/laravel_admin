<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class UserWechatModel extends BaseModel
{

    protected $table = 'ink_user_wechat';

    //状态
    const STATUS_YES = 1;
    const STATUS_NO = 0;
    public static $statusMap = [
        self::STATUS_YES => "已绑定用户表",
        self::STATUS_NO => "未绑定"
    ];

}
