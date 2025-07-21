<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Iden2factorsLogModel extends BaseModel
{

    protected $table = 'ink_iden2factors_log';

    //状态
    const RES_ONE = 1;
    const RES_TWO = 2;
    const RES_THREE = 3;
    public static $resMap = [
        self::RES_ONE => "一致",
        self::RES_TWO => "不一致",
        self::RES_THREE => "无记录(预留)"
    ];


}
