<?php

namespace App\Models;

class AdminAirdropModel extends BaseModel
{
    protected $table = 'ink_admin_airdrop';

    //状态
    const STATUS_ZERO = 0;
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    public static $statusMap = [
        self::STATUS_ZERO => "未空投",
        self::STATUS_ONE => "空投成功",
        self::STATUS_TWO => "空投失败"
    ];
}
