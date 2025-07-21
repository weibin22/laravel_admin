<?php

namespace App\Models;

class AdminPortalMaterialConfigModel extends BaseModel
{
    protected $table = 'ink_admin_portal_material_config';

    //状态
    const IS_ENABLE_NO = 0;
    const IS_ENABLE_YES = 1;
    public static $isEnableMap = [
        self::IS_ENABLE_NO => "禁用",
        self::IS_ENABLE_YES => "启用"
    ];

    //分类
    const TOP_PROJECT = 'top_project';
    const MIN_MATERIAL = 'mix_material';
    public static $categoryMap = [
        self::TOP_PROJECT => "项目",
        self::MIN_MATERIAL => "商品"
    ];

    //类型
    const SELL_TYPE_OFFICIAL = 0;
    const SELL_TYPE_TRADE = 1;
    public static $sellTypeMap = [
        self::SELL_TYPE_OFFICIAL => "官方",
        self::SELL_TYPE_TRADE => "市场"
    ];
}
