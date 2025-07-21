<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class WechatActivityModel extends BaseModel
{
    protected $table = 'ink_wechat_activity';

    //类型
    const RULE_TYPE_ONE = 1;
    const RULE_TYPE_TWO = 2;
    const RULE_TYPE_THREE = 3;
    const RULE_TYPE_FOUR = 4;
    public static $ruleTypeMap = [
        self::RULE_TYPE_ONE => "注册并实名",
        self::RULE_TYPE_TWO => "专属用户领取",
        self::RULE_TYPE_THREE => "持有X领取",
        self::RULE_TYPE_FOUR => "邀请好友领取",
    ];

}
