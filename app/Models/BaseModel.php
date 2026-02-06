<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    public $timestamps = false;

    //来源
    const SOURCE_TYPE_ONE                 = 1;
    const SOURCE_TYPE_TWO                 = 2;
    const SOURCE_TYPE_THREE               = 3;
    const SOURCE_TYPE_FOUR                = 4;
    const SOURCE_TYPE_FIVE                = 5;
    const SOURCE_TYPE_SEX                 = 6;
    const SOURCE_TYPE_SEVEN               = 7;
    const SOURCE_TYPE_EIGHT               = 8;
    const SOURCE_TYPE_NINE                = 9;
    const SOURCE_TYPE_TEN                 = 10;
    const SOURCE_TYPE_OFFICIAL            = 1;
    const SOURCE_TYPE_SYNTHESIS           = 2;
    const SOURCE_TYPE_DECOMPOSE           = 3;
    const SOURCE_TYPE_DISPLACE            = 4;
    const SOURCE_TYPE_BIDDING             = 5;
    const SOURCE_TYPE_OFFICIAL_AIRDROP    = 7;
    const SOURCE_TYPE_SHOP_AIRDROP        = 8;
    const SOURCE_TYPE_LOTTERY             = 9;
    const SOURCE_TYPE_DRAW                = 10;
    const SOURCE_TYPE_OFFICIAL_ACTIVITY   = 11;
    const SOURCE_TYPE_SCAN_DISPLACE       = 12;
    const SOURCE_TYPE_FURNACE             = 13;
    const SOURCE_TYPE_SCAN_DESTORY        = 14;
    const SOURCE_TYPE_COLORFUL            = 15;
    const SOURCE_TYPE_TRANSFER            = 16;
    const SOURCE_TYPE_BOX                 = 17;
    const SOURCE_TYPE_TRADE               = 18;
    const SOURCE_TYPE_WANT                = 19;
    const SOURCE_TYPE_RESALE              = 20;
    const SOURCE_TYPE_PROJECT             = 21;
    const SOURCE_TYPE_INNER_BUY           = 22;
    const SOURCE_TYPE_INNER_SELL          = 23;
    const SOURCE_TYPE_TRUST               = 24;
    const SOURCE_TYPE_REGISTER            = 25;
    const SOURCE_TYPE_OFFICIAL_DELETE     = 26;
    const SOURCE_TYPE_USE_DELETE          = 27;
    const SOURCE_TYPE_OFFICIAL_TRANSFER   = 28;
    const SOURCE_TYPE_RECYCLING            = 29;
    const SOURCE_TYPE_EXCHANGE_PASSPORT_EXP            = 30;
    const SOURCE_TYPE_PASSPORT            = 31;

    public static $sourceTypeMap          = [
        self::SOURCE_TYPE_OFFICIAL          => '官方商城',
        self::SOURCE_TYPE_SYNTHESIS         => '合成',
        self::SOURCE_TYPE_DECOMPOSE         => '分解',
        self::SOURCE_TYPE_DISPLACE          => '置换',
        self::SOURCE_TYPE_BIDDING           => '竞价',
        self::SOURCE_TYPE_OFFICIAL_AIRDROP  => '官方空投',
        self::SOURCE_TYPE_SHOP_AIRDROP      => '俱乐部空投',
        self::SOURCE_TYPE_LOTTERY           => '抽奖',
        self::SOURCE_TYPE_DRAW              => '抽签',
        self::SOURCE_TYPE_OFFICIAL_ACTIVITY => '活动领取',
        self::SOURCE_TYPE_SCAN_DISPLACE     => '扫码置换',
        self::SOURCE_TYPE_FURNACE           => '熔炉',
        self::SOURCE_TYPE_SCAN_DESTORY      => '扫码销毁',
        self::SOURCE_TYPE_COLORFUL          => '缤纷',
        self::SOURCE_TYPE_TRANSFER          => '转增',
        self::SOURCE_TYPE_BOX               => '盲盒',
        self::SOURCE_TYPE_TRADE             => '二级市场',
        self::SOURCE_TYPE_WANT              => '求购',
        self::SOURCE_TYPE_RESALE            => '转售',
        self::SOURCE_TYPE_PROJECT           => '项目',
        self::SOURCE_TYPE_INNER_BUY         => '内部--买入配置',
        self::SOURCE_TYPE_INNER_SELL         => '内部--卖出配置',
        self::SOURCE_TYPE_TRUST             => '委托',
        self::SOURCE_TYPE_REGISTER          => '注册奖励',
        self::SOURCE_TYPE_OFFICIAL_DELETE   => '官方删除',
        self::SOURCE_TYPE_USE_DELETE        => '使用删除',
        self::SOURCE_TYPE_OFFICIAL_TRANSFER => '官方转账',
        self::SOURCE_TYPE_RECYCLING          => '熔炼',
        self::SOURCE_TYPE_EXCHANGE_PASSPORT_EXP          => '升华',
        self::SOURCE_TYPE_PASSPORT          => '通行证奖励',
    ];

    //审核状态
    const APPLY_STATUS_DEFAULT = 0;
    const APPLY_STATUS_SUCCESS = 1;
    const APPLY_STATUS_FAIL = 2;
    public static $applyStatusMap = [
        self::APPLY_STATUS_DEFAULT => '待审核',
        self::APPLY_STATUS_SUCCESS => '审核通过',
        self::APPLY_STATUS_FAIL => '审核失败',
    ];

    //活动类型
    const ACTIVITY_TYPE_ONE = 1;
    const ACTIVITY_TYPE_TWO = 2;
    const ACTIVITY_TYPE_THREE = 3;
    const ACTIVITY_TYPE_FOUR = 4;
    public static $activityTypeMap = [
        self::ACTIVITY_TYPE_ONE=>'合成分解置换缤纷',
        self::ACTIVITY_TYPE_TWO=>'抽奖',
        self::ACTIVITY_TYPE_THREE=>'抽签',
        self::ACTIVITY_TYPE_FOUR=>'空投',
    ];

    //类型
    const OTHER_TYPE_PICTURE = 1;
    const OTHER_TYPE_PROP = 2;
    const OTHER_TYPE_BOX = 3;
    const OTHER_TYPE_PFP = 4;
    const OTHER_TYPE_PROJECT = 5;
    const OTHER_TYPE_SHOPPING = 6;
    const OHTER_TYPE_GOODS = 8;
    const OTHER_TYPE_PASSPORT = 9;
    const OTHER_TYPE_VIRTUAL = 10;
    const OTHER_TYPE_TREND = 20;
    public static $otherTypeMap = [
        self::OTHER_TYPE_PICTURE => '数字藏品',
        self::OTHER_TYPE_PROP => '道具',
        self::OTHER_TYPE_BOX => '盒子',
        self::OTHER_TYPE_PFP => 'PFP',
        self::OHTER_TYPE_GOODS => '实物',
        self::OTHER_TYPE_PASSPORT => '通行证',
        self::OTHER_TYPE_VIRTUAL => '虚拟商品',
        self::OTHER_TYPE_PROJECT => '项目',
        self::OTHER_TYPE_SHOPPING => '官方商城',
        self::OTHER_TYPE_TREND => '动态',
    ];
    //消耗配置防傻子
    public static $consumeTypeMap = [
        self::OTHER_TYPE_PICTURE => '数字藏品',
        self::OTHER_TYPE_PROP => '道具',
        self::OTHER_TYPE_BOX => '盒子',
        self::OTHER_TYPE_PASSPORT => '通行证',
    ];

    //是否首页推荐
    const IS_RECOMMEND_STATUS_NO = 0;
    const IS_RECOMMEND_STATUS_YES = 1;
    public static $isRecommendMap = [
        self::IS_RECOMMEND_STATUS_NO => '否',
        self::IS_RECOMMEND_STATUS_YES => '是'
    ];

    //状态
    const STATUS_UNAUDITED = 0;
    const STATUS_SUCCESS = 10;
    const STATUS_FAIL = 20;
    public static $statusMap = [
        self::STATUS_UNAUDITED => '待审核',
        self::STATUS_SUCCESS => '审核通过',
        self::STATUS_FAIL => '审核失败',
    ];


    //是否有白名单
    const IS_WHITE_STATUS_NO = 0;
    const IS_WHITE_STATUS_YES = 1;
    public static $isWhiteStatusMap = [
        self::IS_WHITE_STATUS_NO => '否',
        self::IS_WHITE_STATUS_YES => '是'
    ];

    //是否开启批量
    const IS_BATCH_STATUS_NO = 0;
    const IS_BATCH_STATUS_YES = 1;
    public static $isBatchStatusMap = [
        self::IS_BATCH_STATUS_NO => '关闭',
        self::IS_BATCH_STATUS_YES => '开启'
    ];

    //是否强制冻结
    const IS_FREEZE_NO = 0;
    const IS_FREEZE_YES = 1;
    public static $isFreezeMap = [
        self::IS_FREEZE_NO => '否',
        self::IS_FREEZE_YES => '是'
    ];

    //身份
    const IDEN_TYPE_USER = 0;
    const IDEN_TYPE_OFFICIAL = 1;
    const IDEN_TYPE_SHOPPING = 2;
    const IDEN_TYPE_BLUE = 3;
    const IDEN_TYPE_RED = 4;
    public static $idenTypeMap = [
        self::IDEN_TYPE_USER => '普通用户',
        self::IDEN_TYPE_OFFICIAL => '官方',
        self::IDEN_TYPE_SHOPPING => '商户',
        self::IDEN_TYPE_BLUE => '蓝V',
        self::IDEN_TYPE_RED => '红V',
    ];

    //二级交易状态
    const IS_TRADE_STATUS_NO = 0;
    const IS_TRADE_STATUS_YES = 1;
    public static $isTradeStatusMap = [
        self::IS_TRADE_STATUS_NO => '关闭',
        self::IS_TRADE_STATUS_YES => '开启'
    ];

    //是否开启转增
    const IS_TRANSFER_STATUS_NO = 0;
    const IS_TRANSFER_STATUS_YES = 1;
    public static $isTransferStatusMap = [
        self::IS_TRANSFER_STATUS_NO => '关闭',
        self::IS_TRANSFER_STATUS_YES => '开启'
    ];


    //是否开启转售
    const IS_RESELL_STATUS_NO = 0;
    const IS_RESELL_STATUS_YES = 1;
    public static $isResellStatusMap = [
        self::IS_RESELL_STATUS_NO => "关闭",
        self::IS_RESELL_STATUS_YES => "开启"
    ];

    //是否开启求购
    const IS_WANT_STATUS_NO = 0;
    const IS_WANT_STATUS_YES = 1;
    public static $isWantStatusMap = [
        self::IS_WANT_STATUS_NO => '关闭',
        self::IS_WANT_STATUS_YES => '开启'
    ];

    //是否开启委托
    const IS_TRUST_STATUS_NO = 0;
    const IS_TRUST_STATUS_YES = 1;
    public static $isTrustStatusMap = [
        self::IS_TRUST_STATUS_NO => '关闭',
        self::IS_TRUST_STATUS_YES => '开启'
    ];

    //是否开启转售
    const IS_FURNACE_STATUS_NO = 0;
    const IS_FURNACE_STATUS_YES = 1;
    public static $isFurnaceStatusMap = [
        self::IS_FURNACE_STATUS_NO => "关闭",
        self::IS_FURNACE_STATUS_YES => "开启"
    ];


    // 快照状态
    const SNAPSHOT_STATUS_NO = 0;
    const SNAPSHOT_STATUS_YES = 1;
    const SNAPSHOT_STATUS_EXEC = 2;
    public static $snapshotStatusMap = [
        self::SNAPSHOT_STATUS_NO => '未开始',
        self::SNAPSHOT_STATUS_YES => '快照中',
        self::SNAPSHOT_STATUS_EXEC => '快照结束',
    ];

    //支付状态
    const PAY_STATUS_ZERO = 0;
    const PAY_STATUS_ONE = 1;
    const PAY_STATUS_TWO = 2;
    public static $payStatusMap = [
        self::PAY_STATUS_ZERO => '拉起未支付',
        self::PAY_STATUS_ONE => '已支付未分账',
        self::PAY_STATUS_TWO => '已支付已分账',
    ];

    //支付类型
    const PAY_TYPE_QUICK = 12;
    const PAY_TYPE_WECHAT = 15;
    const PAY_TYPE_ALPAY = 22;
    const PAY_TYPE_WX_GZH = 23;
    const PAY_TYPE_WX_XCX = 27;
    const PAY_TYPE_YUE = 30;
    const ALIPAY = 99;
    public static $payTypeMap = [
        self::PAY_TYPE_QUICK => '快捷支付',
        self::PAY_TYPE_WECHAT => '微信支付',
        self::PAY_TYPE_ALPAY => '支付宝支付',
        self::PAY_TYPE_WX_GZH => '微信公众号支付',
        self::PAY_TYPE_WX_XCX => '微信小程序支付',
        self::PAY_TYPE_YUE => '余额支付',
        self::ALIPAY => '支付宝'

    ];


    /**
     * @Notes:创建时间获取器
     * @Interface getCreatedAtAttribute
     * @param $value
     * @return false|string
     * @author: yxn
     * @Time: 2025/5/7   10:55
     */
    public function getCreatedAtAttribute($value)
    {
        if (!empty($value)) {
            if (strlen($value) == 10) {
                return date('Y-m-d H:i:s', $value);
            } else {
                return $value;
            }
        } else {
            return '';
        }
    }

    /**
     * @Notes:订单失效时间获取器
     * @Interface getExpireTimeAttribute
     * @param $value
     * @return false|string
     * @author: yxn
     * @Time: 2025/5/9   19:18
     */
    public function getExpireTimeAttribute($value)
    {
        if (!empty($value)) {
            return date('Y-m-d H:i:s', $value);
        } else {
            return $value;
        }
    }

    /**
     * @Notes:支付时间获取器
     * @Interface getPayTimeAttribute
     * @param $value
     * @return false|string
     * @author: yxn
     * @Time: 2025/5/12   14:38
     */
    public function getPayTimeAttribute($value)
    {
        if (!empty($value)) {
            return date('Y-m-d H:i:s', $value);
        } else {
            return $value;
        }
    }

    /**
     * @Notes:订单关闭时间获取器
     * @Interface getCloseTimeAttribute
     * @param $value
     * @return false|string
     * @author: yxn
     * @Time: 2025/5/9   19:19
     */
    public function getCloseTimeAttribute($value)
    {
        if (!empty($value)) {
            return date('Y-m-d H:i:s', $value);
        } else {
            return $value;
        }
    }

    /**
     * @Notes:支付类型获取器
     * @Interface getPayTypeAttribute
     * @param $value
     * @return false|string
     * @author: yxn
     * @Time: 2025/5/9   19:21
     */
    public function getPayTypeAttribute($value)
    {
        if (!empty($value) && is_numeric($value)) {
            return self::$payTypeMap[$value];
        } else {
            return $value;
        }
    }


}
