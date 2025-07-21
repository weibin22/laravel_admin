<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class WechatModel extends BaseModel
{

    protected $table = 'ink_wechat';

    //状态
    const STATUS_NO = 0;
    const STATUS_OPEN = 1;
    const STATUS_CLOSE = 2;
    public static $statusMap = [
        self::STATUS_NO => "未开启",
        self::STATUS_OPEN => "已开启",
        self::STATUS_CLOSE => "已关闭",
    ];
}
