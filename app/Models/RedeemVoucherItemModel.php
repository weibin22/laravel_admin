<?php

namespace App\Models;

class RedeemVoucherItemModel extends BaseModel
{
    protected $table = 'ink_redeem_voucher_item';

    protected $fillable = [
        'voucher_id',
        'reward_type',
        'reward_id',
        'reward_name',
        'reward_image',
        'reward_number',
        'created_at',
        'updated_at',
    ];

    const TYPE_PICTURE = 1;
    const TYPE_PROP = 2;
    const TYPE_BOX = 3;
    const TYPE_POINTS = 5;

    public static $rewardTypeMap = [
        self::TYPE_PICTURE => '数字藏品',
        self::TYPE_PROP => '道具',
        self::TYPE_BOX => '盲盒',
        self::TYPE_POINTS => '积分',
    ];

    public function voucher()
    {
        return $this->belongsTo(RedeemVoucherModel::class, 'voucher_id', 'id');
    }

    public function getRewardTypeLabelAttribute()
    {
        return self::$rewardTypeMap[$this->reward_type] ?? '未知';
    }
}
