<?php

namespace App\Models;

class RedeemVoucherModel extends BaseModel
{
    protected $table = 'ink_redeem_voucher';

    protected $fillable = [
        'batch_no',
        'code',
        'title',
        'status',
        'user_id',
        'claimed_at',
        'start_at',
        'end_at',
        'remark',
        'created_at',
        'updated_at',
    ];

    const STATUS_DISABLED = 0;
    const STATUS_UNUSED = 1;
    const STATUS_CLAIMED = 2;
    const STATUS_CANCELLED = 3;

    public static $statusMap = [
        self::STATUS_DISABLED => '禁用',
        self::STATUS_UNUSED => '未领取',
        self::STATUS_CLAIMED => '已领取',
        self::STATUS_CANCELLED => '作废',
    ];

    public function items()
    {
        return $this->hasMany(RedeemVoucherItemModel::class, 'voucher_id', 'id');
    }
}
