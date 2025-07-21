<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class LabelModel extends BaseModel
{

    protected $table = 'ink_label';

    //状态
    const STATUS_YES = 1;
    const STATUS_NO = 0;
    public static $statusMap = [
        self::STATUS_YES => "开启",
        self::STATUS_NO => "关闭"
    ];

}
