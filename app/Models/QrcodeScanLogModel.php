<?php

namespace App\Models;


class QrcodeScanLogModel extends BaseModel
{
    protected $table = 'ink_qrcode_scan_log';

    //状态
    const STATUS_DEFAULT = 0;
    const STATUS_SUCCESS = 10;
    const STATUS_FAIL = 20;
    public static $statusMap = [
        self::STATUS_DEFAULT => "已创建，未核销",
        self::STATUS_SUCCESS => "核销成功",
        self::STATUS_FAIL => "核销失败",
    ];
}
