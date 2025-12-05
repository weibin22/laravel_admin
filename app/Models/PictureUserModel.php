<?php

namespace App\Models;


use Faker\Provider\Base;
use Illuminate\Database\Eloquent\Model;

class PictureUserModel extends BaseModel
{

    protected $table = 'ink_picture_user';

    //状态
    const STATUS_FAIL = 0;
    const STATUS_SUCCESS = 10;
    const STATUS_TRADE = 20;
    const STATUS_RESELL = 30;
    const STATUS_EQUIP = 40;
    const STATUS_TRANSFER = 50;
    const STATUS_TRANSFER_FAILED = 60;

    public static $statusMap = [
        self::STATUS_FAIL => '销毁',
        self::STATUS_SUCCESS => '正常',
        self::STATUS_TRADE => '出售中',
        self::STATUS_RESELL => '转售中',
        self::STATUS_EQUIP => '装备中',
        self::STATUS_TRANSFER => '转移中',
        self::STATUS_TRANSFER_FAILED => '转移失败',
    ];


    //是否销毁NFT
    const NFT_DEL_STATUS_NO = 0;
    const NFT_DEL_STATUS_YES = 1;
    public static $nftDelStatusMap = [
        self::NFT_DEL_STATUS_NO => '未销毁',
        self::NFT_DEL_STATUS_YES => '已销毁',
    ];
}
