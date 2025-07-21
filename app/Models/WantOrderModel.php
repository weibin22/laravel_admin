<?php

namespace App\Models;

class WantOrderModel extends BaseModel
{
    protected $table = 'ink_want_order';

    //状态
    const STATUS_FAIL = 0;
    const STATUS_SUCCESS = 10;
    const STATUS_DONE = 20;
    const STATUS_DOWN = 30;
    const STATUS_CLOSE = 40;
    public static $statusMap = [
        self::STATUS_FAIL => "发布失败",
        self::STATUS_SUCCESS => "发布成功",
        self::STATUS_DONE => "已完成",
        self::STATUS_DOWN => "下架",
        self::STATUS_CLOSE => "已关闭",
    ];

}
