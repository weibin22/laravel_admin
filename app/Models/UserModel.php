<?php

namespace App\Models;

class UserModel extends BaseModel
{

    protected $table = 'ink_user';

    //状态
    const STATUS_ONE = 1;
    const STATUS_TWO = 2;
    const STATUS_THREE = 3;
    const STATUS_BUY_FROBIT = 4;
    const STATUS_TRADE_FROBIT = 5;
    public static $statusMap = [
        self::STATUS_ONE=>'正常',
        self::STATUS_TWO=>'冻结',
        self::STATUS_THREE => '注销',
        self::STATUS_BUY_FROBIT => '禁止买入',
        self::STATUS_TRADE_FROBIT => '禁止交易',
    ];

    //实名状态
    const CARD_STATUS_ZERO = 0;
    const CARD_STATUS_ONE = 1;
    const CARD_STATUS_TWO = 2;
    public static $cardStatusMap = [
        self::CARD_STATUS_ZERO => "未支付2元",
        self::CARD_STATUS_ONE => "已支付2元，未开通钱包",
        self::CARD_STATUS_TWO => "已实名",
    ];

    //
    const IDEN_STATUS_NO = 0;
    const IDEN_STATUS_YES = 1;
    public static $idenStatusMap = [
        self::IDEN_STATUS_NO => '否',
        self::IDEN_STATUS_YES => '是',
    ];


}
