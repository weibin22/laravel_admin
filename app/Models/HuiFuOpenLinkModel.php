<?php

namespace App\Models;

class HuiFuOpenLinkModel extends BaseModel
{
    protected $table = 'ink_huifu_open_link';

    //状态
    const STATUS_ZERO= 0;
    const STATUS_ONE= 1;
    const STATUS_TWO= 2;
    public static $statusMap = [
        self::STATUS_ZERO => "未使用",
        self::STATUS_ONE => "使用成功",
        self::STATUS_TWO => "使用失败"
    ];

}
