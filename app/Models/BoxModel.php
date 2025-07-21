<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class BoxModel extends BaseModel
{
    protected $table = 'ink_box';

    //是否可以开启
    const IS_OPEN_STATUS_NO = 0;
    const IS_OPEN_STATUS_YES = 1;
    public static $isOpenStatusMap = [
        self::IS_OPEN_STATUS_NO => '否',
        self::IS_OPEN_STATUS_YES => '是',
    ];
}
