<?php

namespace App\Models;

class CompanyLogModel extends BaseModel
{
    protected $table = 'ink_company_log';

    //状态
    const STATUS_ZERO = 0;
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    public static $statusMap = [
        self::STATUS_ZERO => '未请求',
        self::STATUS_ONE => '请求成功',
        self::STATUS_TWO => '请求关闭',
    ];

}
