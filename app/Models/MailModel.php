<?php

namespace App\Models;

class MailModel extends BaseModel
{

    protected $table = 'ink_mail';

    //状态
    const IS_READ_YES = 1;
    const IS_READ_NO = 0;
    public static $isReadMap = [
        self::IS_READ_YES => "已读",
        self::IS_READ_NO => "未读"
    ];
}
