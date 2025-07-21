<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class PfpUserModel extends BaseModel
{
    protected $table = 'ink_pfp_user';
    public $timestamps=false;

    const STATUS_DESTROY = 0;
    const STATUS_SUCCESS = 10;
    const STATUS_TRADE = 20;
    public static $statusMap = [
        self::STATUS_DESTROY=>'销毁',
        self::STATUS_SUCCESS=>'正常',
        self::STATUS_TRADE=>'出售中',
    ];

    //来源
    const SOURCE_ONE = 1;
    const SOURCE_TWO = 2;
    const SOURCE_THREE = 3;
    const SOURCE_FOUR = 4;
    const SOURCE_FIVE = 5;
    const SOURCE_SEX = 6;
    const SOURCE_SEVEN = 7;
    const SOURCE_EIGHT = 8;
    const SOURCE_NINE = 9;
    const SOURCE_TEN = 10;
    public static $sourceMap = [
        self::SOURCE_ONE=>'官方商城',
        self::SOURCE_TWO=>'合成',
        self::SOURCE_THREE=>'分解',
        self::SOURCE_FOUR=>'置换',
        self::SOURCE_FIVE=>'竞价',
        self::SOURCE_SEX=>'委托',
        self::SOURCE_SEVEN=>'官方空投',
        self::SOURCE_NINE=>'商家空投',
        self::SOURCE_EIGHT=>'抽奖',
        self::SOURCE_TEN=>'抽签',
    ];
}
