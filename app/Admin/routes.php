<?php

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use Dcat\Admin\Admin;

Admin::routes();

Route::group([
    'prefix' => config('admin.route.prefix'),
    'namespace' => config('admin.route.namespace'),
    'middleware' => config('admin.route.middleware'),
], function (Router $router) {
    $router->resource('/', HomeController::class);

    /***************************************************************************************/
    /****************************     公共类管理      ***************************************/
    /**************************************************************************************/
    //上传图片
    $router->any('public_lst/upload_info', 'PublicController@upload_info');
    //后台统一请求支付服务器
    $router->any('public_lst/admin_url_handle', 'PublicController@admin_url_handle');
    //奖品信息
    $router->get('public_lst/good_other_info', 'PublicController@good_other_info');


    /***************************************************************************************/
    /****************************       公告管理      ***************************************/
    /**************************************************************************************/
    //公告列表
    $router->get('ad_lst/all_info', "AdController@all_info");
    $router->get('ad_lst/all_is_image_status_info', "AdController@all_is_image_status_info");
    $router->resource('ad_lst', AdController::class);
    //公告类型列表
    $router->get("ad_type_lst", 'AdTypeController@index');
    $router->post('ad_type_lst', 'AdTypeController@store');
    $router->get('ad_type_lst/{id}/edit', 'AdTypeController@edit');
    $router->put('ad_type_lst/{id}', 'AdTypeController@update');
    $router->get('ad_type_lst/create', 'AdTypeController@create');
    $router->get('ad_type_lst/all_info', "AdTypeController@all_info");
    //公告关联列表
    $router->resource('ad_other_lst', AdOtherController::class);
    //公告用户列表
    $router->resource('ad_user_lst', AdUserController::class);


    /***************************************************************************************/
    /****************************     空投管理        ***************************************/
    /**************************************************************************************/
    //兑换券管理
    $router->get('redeem_voucher_lst/options', 'RedeemVoucherController@options');
    $router->get('redeem_voucher_lst/export', 'RedeemVoucherController@export');
    $router->get('redeem_voucher_lst/batch-create', 'RedeemVoucherController@batchCreate');
    $router->post('redeem_voucher_lst/batch-create', 'RedeemVoucherController@batchCreate');
    $router->resource('redeem_voucher_lst', RedeemVoucherController::class);

    //空投列表
    $router->resource('admin_airdrop_lst', AdminAirdropController::class);
    //删除列表
    $router->resource('admin_del_lst', AdminDelController::class);
    //平台转移列表
    $router->resource('admin_transfer_lst', AdminTransferController::class);
    //虚假用户转移藏品列表
    $router->resource('admin_picture_transfer_lst', AdminPictureTransferController::class);


    /***************************************************************************************/
    /****************************    首页配置管理      ***************************************/
    /**************************************************************************************/
    //项目详情
    $router->get('portal_project_lst/project_info', "AdminPortalMaterialConfigProjectController@project_info");
    //热门项目列表
    $router->resource('portal_project_lst', AdminPortalMaterialConfigProjectController::class);

    //商品类型
    $router->get('portal_good_lst/good_other_type', "AdminPortalMaterialConfigGoodController@good_other_type");
    //商品ID
    $router->get('portal_good_lst/good_other_id', "AdminPortalMaterialConfigGoodController@good_other_id");
    //商品列表
    $router->resource('portal_good_lst', AdminPortalMaterialConfigGoodController::class);


    /***************************************************************************************/
    /****************************     活动管理        ***************************************/
    /**************************************************************************************/
    //活动快照表
    $router->resource('material_snapshot_user_lst', MaterialSnapshotUserController::class);
    //活动白名单列表
    $router->resource('material_white_lst', MaterialWhiteController::class);
    ///////////////////////////////////空投活动/////////////////////////////////////////
    //主列表
    $router->resource("airdrop_lst", AirdropController::class);
    //配置列表
    $router->resource('airdrop_config_lst', AirdropConfigController::class);
    //用户列表
    $router->resource('airdrop_user_lst', AirdropUserController::class);
    ///////////////////////////////////抽签活动/////////////////////////////////////////
    //抽签配置列表
    $router->get('draw_lst/all_info', 'DrawController@all_info');
    $router->resource('draw_lst', DrawController::class);
    //抽签用户日志列表
    $router->resource('draw_user_log_lst', DrawUserLogController::class);
    //抽奖用户中间中奖列表
    $router->resource('draw_win_lst', DrawWinController::class);
    ///////////////////////////////////抽奖活动/////////////////////////////////////////
    //配置列表
    $router->resource('lottery_lst', LotteryController::class);
    //日志列表
    $router->resource('lottery_user_lst', LotteryUserController::class);
    ////////////////////////////////合分置缤前台活动/////////////////////////////////////////
    //配置列表
    $router->resource('material_activity_lst', MaterialActivityController::class);
    //配置组列表
    $router->resource('material_activity_group_lst', MaterialActivityGroupController::class);
    //参与日志列表
    $router->resource('material_activity_log_lst', MaterialActivityLogController::class);
    ////////////////////////////////合分置缤后台活动/////////////////////////////////////////
    //预制配置列表
    $router->get('activity_precut_lst/all_info', 'MaterialActivityPrecutController@all_info');
    $router->get('activity_precut_lst/project_picture_info', 'MaterialActivityPrecutController@project_picture_info');
    $router->post('activity_precut_lst/hebing', 'MaterialActivityPrecutController@hebing');
    $router->resource('activity_precut_lst', MaterialActivityPrecutController::class);
    //预制组列表
    $router->get('activity_group_precut_lst/all_info', 'MaterialActivityGroupPrecutController@all_info');
    $router->resource('activity_group_precut_lst', MaterialActivityGroupPrecutController::class);
    //预制组配置列表
    $router->resource('activity_config_precut_lst', MaterialActivityGroupConfigPrecutController::class);
    //熔炼积分
    $router->resource('recycling_lst', RecyclingActivityController::class);



    /***************************************************************************************/
    /****************************     banner管理     ***************************************/
    /**************************************************************************************/
    //banner列表
    $router->resource("banner_lst", BannerController::class);


    /***************************************************************************************/
    /****************************       用户管理      ***************************************/
    /**************************************************************************************/
    //用户权限列表
    $router->resource("batch_power_lst", BatchPowerController::class);
    //排行榜列表
    $router->get('fake_rank_config_lst/fake_rank_info', 'FakeRankConfigController@fake_rank_info');
    $router->resource("fake_rank_config_lst", FakeRankConfigController::class);
    //粉丝列表
    $router->resource("fans_lst", FansController::class);
    //关注列表
    $router->resource("follow_lst", FollowController::class);
    //用户二要素认证列表
    $router->resource("iden2factors_log_lst", Iden2factorsLogController::class);
    //用户邮件列表
    $router->resource("mail_lst", MailController::class);
    //短信列表
    $router->resource('send_code_lst', SendCodeController::class);
    //限购列表
    $router->resource('stock_limit_config_lst', StockLimitConfigController::class);
    //用户列表
    $router->resource("user_lst", UserController::class);
    //用户金额列表
    $router->resource("user_money_lst", UserMoneyController::class);
    //用户隐私列表
    $router->resource("user_permission_setting_lst", UserPermissionSettingController::class);
    //用户转售码列表
    $router->resource("user_resell_code_lst", UserResellCodeController::class);
    $router->resource("user_address_lst", UserAddressController::class);
    $router->resource("user_passport", UserPassportController::class);
    $router->resource("user_behavior", UserTaskProgressController::class);
    $router->resource("user_point", UserPointsController::class);


    /***************************************************************************************/
    /****************************       盲盒管理      ***************************************/
    /**************************************************************************************/
    //盲盒主列表
    $router->get('box_lst/box_info', 'BoxController@box_info');
    $router->resource('box_lst', BoxController::class);
    //盲盒配置列表
    $router->post('box_config_lst/box_picture_refund', 'BoxConfigController@box_picture_refund');
    $router->resource('box_config_lst', BoxConfigController::class);
    //盲盒用户列表
    $router->resource('box_user_lst', BoxUserController::class);
    //盲盒用户日志列表
    $router->resource('box_user_log_lst', BoxUserLogController::class);


    /***************************************************************************************/
    /****************************       评论/帖子管理      ***********************************/
    /**************************************************************************************/
    //评论列表
    $router->resource("comment_lst", CommentController::class);
    //评论点赞列表
    $router->resource("comment_like_lst", CommentLikeController::class);
    //动态列表
    $router->resource('trend_lst', TrendController::class);
    //动态审核列表
    $router->resource('trend_apply_lst', TrendApplyController::class);


    /***************************************************************************************/
    /****************************     三方支付管理     ***************************************/
    /**************************************************************************************/
    //三方支付请求列表
    $router->resource('company_log_lst', CompanyLogController::class);
    //汇付开户链接列表
    $router->resource('huifu_open_link_lst', HuiFuOpenLinkController::class);
    //天河链列表
    $router->resource('tianhe_lst', TianHeController::class);


    /***************************************************************************************/
    /****************************       系统管理      ***************************************/
    /**************************************************************************************/
    //系统配置列表
    $router->resource('config_lst', ConfigController::class);
    //专属客服列表
    $router->resource('kefu_lst', KeFuController::class);
    //标签列表
    $router->get('label_lst/all_info', "LabelController@all_info");
    $router->resource('label_lst', LabelController::class);
    //平台规则列表
    $router->resource('rule_lst', RuleController::class);
    //首页开平列表
    $router->resource('open_page_lst', OpenPageController::class);


    /***************************************************************************************/
    /****************************     数字藏品管理       *************************************/
    /**************************************************************************************/
    //熔炉日志列表
    $router->resource('furnace_lst', FurnaceController::class);
    //数字藏品列表
    $router->get('picture_lst/rest_export', "PictureController@restExport");
    $router->post('picture_lst/picture_ref_force', "PictureController@picture_ref_force");
    $router->get('picture_lst/picture_info', "PictureController@picture_info");
    $router->resource('picture_lst', PictureController::class);
    $router->resource('picture_config', PictureConfigController::class);
    //用户数字藏品列表
    $router->resource('picture_user_lst', PictureUserController::class);
    //用户数字藏品日志列表
    $router->resource('picture_user_log_lst', PictureUserLogController::class);
    //系列列表
    $router->resource('picture_user_log_lst', PictureUserLogController::class);
    //系列列表
    $router->get('series_lst/all_info', "SeriesController@all_info");
    $router->get('series_lst/official_info', "SeriesController@official_info");
    $router->resource("series_lst", SeriesController::class);


    /***************************************************************************************/
    /****************************     微信管理        ***************************************/
    /**************************************************************************************/
    //小程序展馆列表
    $router->get('gallery_lst/good_other_info', "GalleryController@good_other_info");
    $router->resource('gallery_lst', GalleryController::class);
    //小程序二维码列表
    $router->resource('qrcode_scan_log_lst', QrcodeScanLogController::class);
    //小程序配置列表
    $router->resource('wechat_lst', WechatController::class);
    //小程序用户授权列表
    $router->resource('user_wechat_lst', UserWechatController::class);
    //小程序领取活动列表
    $router->get('wechat_activity_lst/good_other_info', "WechatActivityController@good_other_info");
    $router->resource('wechat_activity_lst', WechatActivityController::class);


    /***************************************************************************************/
    /****************************      官方商城管理    ***************************************/
    /**************************************************************************************/
    //官方商城订单列表
    $router->resource('order_lst', OrderController::class);
    //官方商城列表
    $router->get('shopping_lst/all_info', "ShoppingController@all_info");
    $router->get('shopping_lst/good_other_info', "ShoppingController@good_other_info");
    $router->get('shopping_lst/good_other_info2', "ShoppingController@good_other_info2");
    $router->resource('shopping_lst', ShoppingController::class);
    //白名单列表
    $router->resource('shopping_white_user_lst', ShoppingWhiteUserController::class);

    /***************************************************************************************/
    /****************************       实物管理      ***************************************/
    /**************************************************************************************/
    $router->resource('goods_lst', PhysicalGoodController::class);
    $router->post('goods_order_lst/import-express', "GoodsOrderController@importExpress");
    $router->resource('goods_order_lst', GoodsOrderController::class);
    $router->resource('order_review', ShoppingReviewController::class);


    /***************************************************************************************/
    /****************************       道具管理      ***************************************/
    /**************************************************************************************/
    //道具列表
    $router->get('prop_lst/all_info', "PropController@all_info");
    $router->resource('prop_lst', PropController::class);
    //用户道具列表
    $router->resource("prop_user_lst", PropUserController::class);
    //用户道具日志列表
    $router->resource("prop_user_log_lst", PropUserLogController::class);
    //用户道具持仓列表
    $router->resource("prop_user_chicang_lst", PropUserChiCangController::class);


    /***************************************************************************************/
    /****************************      订单管理       ***************************************/
    /**************************************************************************************/
    //转售订单列表
    $router->resource('resale_order_lst', ResaleOrderController::class);
    //挂售列表
    $router->resource('trade_list_lst', TradeLstController::class);
    //订单列表
    $router->resource('trade_order_lst', TradeOrderController::class);
    //交易日志列表
    $router->resource('trade_record_log_lst', TradeRecordLogController::class);
    //转增记录列表
    $router->resource('transfer_order_lst', TransferOrderController::class);
    //抽签支付订单列表
    $router->resource('draw_order_lst', DrawOrderController::class);
    //项目订单列表
    $router->resource("shop_project_order_lst", ShopProjectOrderController::class);
    //求购订单列表
    $router->resource("want_order_lst", WantOrderController::class);
    //求购订单供给者列表
    $router->resource("want_info_lst", WantInfoController::class);


    /***************************************************************************************/
    /****************************     商家管理        ***************************************/    /**************************************************************************************/
    //系列审核列表
    $router->resource("series_apply_lst", SeriesApplyController::class);
    //消耗列表
    $router->resource("shop_consume_config_lst", ShopConsumeConfigController::class);
    ///////////////////////////店铺/////////////////////////////////
    //店铺列表
    $router->get('shop_lst/all_info', "ShopController@all_info");
    $router->resource("shop_lst", ShopController::class);
    //店铺审核列表
    $router->resource("shop_apply_lst", ShopApplyController::class);
    //配置列表
    $router->resource("shop_system_config_lst", ShopSystemConfigController::class);
    //提现列表
    $router->any("shop_withdraw_lst/shop_withdraw_handle", "ShopWithdrawController@shop_withdraw_handle");
    $router->resource("shop_withdraw_lst", ShopWithdrawController::class);
    ///////////////////////////项目/////////////////////////////////
    //列表
    $router->get('shop_project_lst/all_info', "ShopProjectController@all_info");
    $router->resource("shop_project_lst", ShopProjectController::class);
    //审核列表
    $router->resource("shop_project_apply_lst", ShopProjectApplyController::class);



    /***************************************************************************************/
    /****************************      注册成功获得管理      *********************************/
    /**************************************************************************************/
    //注册成功获得列表
    $router->resource("register_good_lst", RegisterGoodController::class);
    //注册邀请获得列表
    $router->resource("register_activity_lst", RegisterActivityController::class);



    /***************************************************************************************/
    /****************************         兑换管理          *********************************/
    /**************************************************************************************/
    //配置列表
    $router->resource("exchange_lst", ExchangeController::class);
    //日志列表
    $router->resource("exchange_user_lst", ExchangeUserController::class);



    /************************************  old  ***********************************/











    /***************************************************************************************/
    /****************************      PFP管理       ***************************************/
    /**************************************************************************************/
    //pfp列表
    $router->resource('pfp_lst', PfpController::class);
    //pfp用户列表
    $router->resource('pfp_user_lst', PfpUserController::class);


    /***************************************************************************************/
    /****************************      投票管理       ***************************************/
    /**************************************************************************************/
    //白名单列表
    $router->resource('vote_whitelist_lst', VoteWhitelistController::class);
    $router->get('vote_lst/picture_info', "VoteController@picturInfo");
    $router->resource('vote_lst', VoteController::class);

    /***************************************************************************************/
    /****************************      通行证管理       ***************************************/
    /**************************************************************************************/
    $router->get('passport_lst/reward_options', "PassportController@rewardOptions");
    //通行证列表
    $router->resource('passport_lst', PassportController::class);
    $router->resource('passport_task', PassportTaskController::class);

    //互亿虚拟商品
    $router->resource('huyi_product_lst', HuyiProductController::class);
    //新抽奖
    $router->resource('lottery_activity', LotteryActivityController::class);
    $router->get('lottery_prize/options', "LotteryActivityController@options");
    $router->get('lottery_prize/prize_export', "LotteryActivityController@prizeExport");

    $router->post('lottery_chances/import', "LotteryChanceController@import");
    $router->get('lottery_chances/template', "LotteryChanceController@template");
    $router->get('lottery-chances/import-modal', "LotteryChanceController@importModal");
    $router->resource('lottery_chances', LotteryChanceController::class);
    $router->resource('lottery_draw_log', LotteryDrawLogController::class);
});
