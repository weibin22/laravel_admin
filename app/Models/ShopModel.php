<?php

namespace App\Models;

class ShopModel extends BaseModel
{

    protected $table = 'ink_shop';

    //状态
    const STATUS_OPEN = 10;
    const STATUS_CLOSE = 0;
    public static $statusMap = [
        self::STATUS_OPEN => "开店",
        self::STATUS_CLOSE => "关店"
    ];

    //是否精选
    const IS_SELECTED_STATUS_NO = 0;
    const IS_SELECTED_STATUS_YES = 1;
    public static $isSelectedStatusMap = [
        self::IS_SELECTED_STATUS_NO => "否",
        self::IS_SELECTED_STATUS_YES => "是"
    ];

}
