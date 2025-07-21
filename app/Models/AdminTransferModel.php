<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminTransferModel extends BaseModel
{
    protected $table = 'ink_admin_transfer';

    //来源类型
    const SOURCE_TYPE_ONE = 1;
    const SOURCE_TYPE_TWO = 2;
    public static $sourceTypeMap = [
        self::SOURCE_TYPE_ONE => "账号",
        self::SOURCE_TYPE_TWO => "手机号"
    ];

    //接收类型
    const ACCEPT_TYPE_ONE = 1;
    const ACCEPT_TYPE_TWO = 2;
    public static $acceptTypeMap = [
        self::ACCEPT_TYPE_ONE => "账号",
        self::ACCEPT_TYPE_TWO => "手机号"
    ];

}
