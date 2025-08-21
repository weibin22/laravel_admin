<?php

namespace App\Services;

class UrlsClass
{
    const BASE_URL = "https://api.ink-uni.com/";
    const BASE_URL_PAY = "https://fnreo.gtrewd.ink-uni.com/admin/";
    const BASE_URL_IMAGE = "https://image.ink-uni.com/";

    //上传图片
    public static $admin_upload_image_handle = self::BASE_URL_IMAGE . "admin_indexasd.php";
    //图片地址
    public static $admin_upload_image_url = self::BASE_URL_IMAGE;
    //重置数量
    public static $admin_refresh_handle = self::BASE_URL_PAY . "admin_refresh_handle";


    /* 据说都没有用到了
    //重置合成数量
    public static $admin_synthesis_refresh_handle = "https://pay.ink-uni.com/api/synthesis_number_refresh_handle";
    //重置分解数量
    public static $admin_decompose_refresh_handle = "https://pay.ink-uni.com/api/decompose_number_refresh_handle";


    //重置图片编号
    public static $admin_picture_ref_refresh_handle = "https://pay.htkome.szddxz.cn/api/picture_ref_refresh_handle";


    //重置盲盒奖品数量
    public static $admin_box_main_refresh_handle = "https://pay.htkome.szddxz.cn/api/box_main_number_refresh_handle";
    //空投活动操作
    public static $admin_airdrop_handle = "https://pay.htkome.szddxz.cn/api/airdrop_main_handle";


    //官方订单退款
    public static $admin_order_refund_handle = "https://api.fgreht.aykji.cn/index/admin_order_refund_handle";
    //图片市场订单退款
    public static $admin_pic_order_refund_handle = "https://api.fgreht.aykji.cn/index/admin_pic_order_refund_handle";
    //空投藏品
    public static $kongtou_good_model_handle = "https://api.fgreht.aykji.cn/index/admin_kongtou_good_handle";
    //操作道具
    public static $admin_prop_handle = "https://api.fgreht.aykji.cn/index/admin_prop_handle";
    //用户图片上链
    public static $picture_user_lian_address = "https://api.fgreht.aykji.cn/index/index_up_lian";
    //图片二级市场下架
    public static $picture_trade_pull = "https://api.cdrs.aykji.cn/index/admin_picture_Pull"; */
}
