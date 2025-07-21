<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdModel extends BaseModel
{
    protected $table = 'ink_ad';

    //状态
    const STATUS_YES = 1;
    const STATUS_NO = 0;
    public static $statusMap = [
        self::STATUS_YES => "开启",
        self::STATUS_NO => "关闭"
    ];

    //是否关联信息
    const IS_IMAGE_STATUS_NO = 0;
    const IS_IMAGE_STATUS_YES = 1;
    public static $isImageStatusMap = [
        self::IS_IMAGE_STATUS_NO=>'否',
        self::IS_IMAGE_STATUS_YES=>'是'
    ];

    //活动类型
    const ACTIVITY_TYPE_ZERO = 0;
    const ACTIVITY_TYPE_ONE = 1;
    const ACTIVITY_TYPE_TWO = 2;
    const ACTIVITY_TYPE_THREE = 3;
    const ACTIVITY_TYPE_FOUR = 4;
    public static $activityTypeMap = [
        self::ACTIVITY_TYPE_ZERO=>'无',
        self::ACTIVITY_TYPE_ONE=>'合成分解置换缤纷',
        self::ACTIVITY_TYPE_TWO=>'抽奖',
        self::ACTIVITY_TYPE_THREE=>'抽签',
        self::ACTIVITY_TYPE_FOUR=>'空投',
    ];


}
