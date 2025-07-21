<?php

namespace App\Models;


class UserPermissionSettingModel extends BaseModel
{

    protected $table = 'ink_user_permission_setting';



    //动态状态
    const TREND_STATUS_NO = 0;
    const TREND_STATUS_YES = 1;
    public static $trendStatusMap = [
        self::TREND_STATUS_NO => '否',
        self::TREND_STATUS_YES => '是',
    ];

    //数字藏品订单
    const PICTURE_STATUS_NO = 0;
    const PICTURE_STATUS_YES = 1;
    public static $pictureStatusMap = [
        self::PICTURE_STATUS_NO => '否',
        self::PICTURE_STATUS_YES => '是',
    ];

    //道具订单
    const PROP_STATUS_NO = 0;
    const PROP_STATUS_YES = 1;
    public static $propStatusMap = [
        self::PROP_STATUS_NO => '否',
        self::PROP_STATUS_YES => '是',
    ];

    //盲盒订单
    const BOX_STATUS_NO = 0;
    const BOX_STATUS_YES = 1;
    public static $boxStatusMap = [
        self::BOX_STATUS_NO => '否',
        self::BOX_STATUS_YES => '是',
    ];

    //pfp订单
    const PFP_STATUS_NO = 0;
    const PFP_STATUS_YES = 1;
    public static $pfpStatusMap = [
        self::PFP_STATUS_NO => '否',
        self::PFP_STATUS_YES => '是',
    ];


}
