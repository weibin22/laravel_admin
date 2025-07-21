<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class ShopProjectApplyModel extends BaseModel
{
    protected $table = 'ink_shop_project_apply';

    //是否活动专属图
    const ACTIVITY_STATUS_NO = 0;
    const ACTIVITY_STATUS_YES = 10;
    public static $activityStatusMap = [
        self::ACTIVITY_STATUS_NO => '否',
        self::ACTIVITY_STATUS_YES => '是',
    ];

}
