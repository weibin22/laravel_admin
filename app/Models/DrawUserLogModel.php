<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class DrawUserLogModel extends Model
{

    protected $table = 'ink_draw_user';
    public $timestamps = false;

    //状态
    const STATUS_YES = 1;
    const STATUS_NO = 0;
    public static $statusMap = [
        self::STATUS_YES => "已中奖",
        self::STATUS_NO => "未中奖"
    ];

    //是否必中
    const IS_WIN_STATUS_NO = 0;
    const IS_WIN_STATUS_YES = 1;
    public static $isWinStatusMap = [
        self::IS_WIN_STATUS_NO=>'未设置',
        self::IS_WIN_STATUS_YES=>'必中'
    ];

    //是否支付
    const IS_PAY_STATUS_NO = 0;
    const IS_PAY_STATUS_YES = 1;
    public static $isPayStatusMap = [
        self::IS_PAY_STATUS_NO=>'未支付',
        self::IS_PAY_STATUS_YES=>'已支付'
    ];
}
