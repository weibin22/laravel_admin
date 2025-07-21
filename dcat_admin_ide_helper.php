<?php

/**
 * A helper file for Dcat Admin, to provide autocomplete information to your IDE
 *
 * This file should not be included in your code, only analyzed by your IDE!
 *
 * @author jqh <841324345@qq.com>
 */
namespace Dcat\Admin {
    use Illuminate\Support\Collection;

    /**
     * @property Grid\Column|Collection created_at
     * @property Grid\Column|Collection detail
     * @property Grid\Column|Collection id
     * @property Grid\Column|Collection name
     * @property Grid\Column|Collection type
     * @property Grid\Column|Collection updated_at
     * @property Grid\Column|Collection version
     * @property Grid\Column|Collection is_enabled
     * @property Grid\Column|Collection extension
     * @property Grid\Column|Collection icon
     * @property Grid\Column|Collection order
     * @property Grid\Column|Collection parent_id
     * @property Grid\Column|Collection uri
     * @property Grid\Column|Collection menu_id
     * @property Grid\Column|Collection permission_id
     * @property Grid\Column|Collection http_method
     * @property Grid\Column|Collection http_path
     * @property Grid\Column|Collection slug
     * @property Grid\Column|Collection role_id
     * @property Grid\Column|Collection user_id
     * @property Grid\Column|Collection value
     * @property Grid\Column|Collection avatar
     * @property Grid\Column|Collection password
     * @property Grid\Column|Collection remember_token
     * @property Grid\Column|Collection username
     * @property Grid\Column|Collection con
     * @property Grid\Column|Collection en_con
     * @property Grid\Column|Collection en_title
     * @property Grid\Column|Collection img
     * @property Grid\Column|Collection order_sort
     * @property Grid\Column|Collection status
     * @property Grid\Column|Collection time
     * @property Grid\Column|Collection access_token
     * @property Grid\Column|Collection content
     * @property Grid\Column|Collection account
     * @property Grid\Column|Collection department_id
     * @property Grid\Column|Collection email
     * @property Grid\Column|Collection isAdmin
     * @property Grid\Column|Collection key
     * @property Grid\Column|Collection last_login_ip
     * @property Grid\Column|Collection last_login_time
     * @property Grid\Column|Collection pas_salt
     * @property Grid\Column|Collection passwd
     * @property Grid\Column|Collection phone
     * @property Grid\Column|Collection admin_id
     * @property Grid\Column|Collection guanfang_money
     * @property Grid\Column|Collection guanfang_number
     * @property Grid\Column|Collection market_money
     * @property Grid\Column|Collection market_number
     * @property Grid\Column|Collection people
     * @property Grid\Column|Collection prop_money
     * @property Grid\Column|Collection prop_number
     * @property Grid\Column|Collection send_money
     * @property Grid\Column|Collection create_time
     * @property Grid\Column|Collection href_url
     * @property Grid\Column|Collection image
     * @property Grid\Column|Collection sort
     * @property Grid\Column|Collection fee
     * @property Grid\Column|Collection memo
     * @property Grid\Column|Collection user_wallet
     * @property Grid\Column|Collection wallet
     * @property Grid\Column|Collection bank_mobile
     * @property Grid\Column|Collection bank_name
     * @property Grid\Column|Collection bank_user
     * @property Grid\Column|Collection card_id
     * @property Grid\Column|Collection card_number
     * @property Grid\Column|Collection money
     * @property Grid\Column|Collection order_code
     * @property Grid\Column|Collection remark
     * @property Grid\Column|Collection review
     * @property Grid\Column|Collection extend_value
     * @property Grid\Column|Collection info
     * @property Grid\Column|Collection module
     * @property Grid\Column|Collection module_name
     * @property Grid\Column|Collection use_for
     * @property Grid\Column|Collection auction_number
     * @property Grid\Column|Collection auction_pay_balance
     * @property Grid\Column|Collection auction_pay_online
     * @property Grid\Column|Collection d
     * @property Grid\Column|Collection date
     * @property Grid\Column|Collection default_num
     * @property Grid\Column|Collection dinglian_num
     * @property Grid\Column|Collection m
     * @property Grid\Column|Collection pay_balance
     * @property Grid\Column|Collection pay_online
     * @property Grid\Column|Collection pay_order
     * @property Grid\Column|Collection purchase_number
     * @property Grid\Column|Collection purchase_pay_balance
     * @property Grid\Column|Collection purchase_pay_online
     * @property Grid\Column|Collection purchase_pull_pay
     * @property Grid\Column|Collection sale_money
     * @property Grid\Column|Collection sale_num
     * @property Grid\Column|Collection shipan_num
     * @property Grid\Column|Collection sub_order
     * @property Grid\Column|Collection trade_number
     * @property Grid\Column|Collection trade_pay_balance
     * @property Grid\Column|Collection trade_pay_online
     * @property Grid\Column|Collection user_num
     * @property Grid\Column|Collection withdrawal
     * @property Grid\Column|Collection y
     * @property Grid\Column|Collection zhitan_num
     * @property Grid\Column|Collection creat_time
     * @property Grid\Column|Collection good_id
     * @property Grid\Column|Collection update_time
     * @property Grid\Column|Collection upper_order_id
     * @property Grid\Column|Collection is_status
     * @property Grid\Column|Collection user_goods_id
     * @property Grid\Column|Collection err_code
     * @property Grid\Column|Collection goodsinfo_id
     * @property Grid\Column|Collection idcard
     * @property Grid\Column|Collection is_c
     * @property Grid\Column|Collection user_status
     * @property Grid\Column|Collection con_news
     * @property Grid\Column|Collection h_time
     * @property Grid\Column|Collection reply_msg
     * @property Grid\Column|Collection title_mgs
     * @property Grid\Column|Collection uid
     * @property Grid\Column|Collection openid
     * @property Grid\Column|Collection prop_id
     * @property Grid\Column|Collection all_stock
     * @property Grid\Column|Collection con_img
     * @property Grid\Column|Collection end_time
     * @property Grid\Column|Collection good_type
     * @property Grid\Column|Collection is_background_show
     * @property Grid\Column|Collection is_buy_num
     * @property Grid\Column|Collection is_buy_status
     * @property Grid\Column|Collection is_hecheng
     * @property Grid\Column|Collection is_hecheng_part
     * @property Grid\Column|Collection is_show
     * @property Grid\Column|Collection is_two_buy_status
     * @property Grid\Column|Collection money_up
     * @property Grid\Column|Collection pay_number
     * @property Grid\Column|Collection series_type
     * @property Grid\Column|Collection start_time
     * @property Grid\Column|Collection stock
     * @property Grid\Column|Collection story
     * @property Grid\Column|Collection nft_class_id
     * @property Grid\Column|Collection goods_id
     * @property Grid\Column|Collection nft_hash
     * @property Grid\Column|Collection nft_height
     * @property Grid\Column|Collection nft_id
     * @property Grid\Column|Collection nft_operation_id
     * @property Grid\Column|Collection nft_zr_operation_id
     * @property Grid\Column|Collection num
     * @property Grid\Column|Collection source
     * @property Grid\Column|Collection other_id
     * @property Grid\Column|Collection other_number
     * @property Grid\Column|Collection other_type
     * @property Grid\Column|Collection probability
     * @property Grid\Column|Collection send_num
     * @property Grid\Column|Collection gid
     * @property Grid\Column|Collection login_ip
     * @property Grid\Column|Collection login_time
     * @property Grid\Column|Collection action
     * @property Grid\Column|Collection controller
     * @property Grid\Column|Collection menu_name
     * @property Grid\Column|Collection module_id
     * @property Grid\Column|Collection startTime
     * @property Grid\Column|Collection filename
     * @property Grid\Column|Collection img_url
     * @property Grid\Column|Collection ipfsid
     * @property Grid\Column|Collection txid
     * @property Grid\Column|Collection url
     * @property Grid\Column|Collection jieshou_remark
     * @property Grid\Column|Collection operation_id
     * @property Grid\Column|Collection qingqiu_remark
     * @property Grid\Column|Collection admin_remarks
     * @property Grid\Column|Collection c_time
     * @property Grid\Column|Collection is_parts
     * @property Grid\Column|Collection is_refund
     * @property Grid\Column|Collection order_no
     * @property Grid\Column|Collection pay_status
     * @property Grid\Column|Collection pay_time
     * @property Grid\Column|Collection pay_type
     * @property Grid\Column|Collection refund_time
     * @property Grid\Column|Collection sub_order_id
     * @property Grid\Column|Collection amount
     * @property Grid\Column|Collection is_buy
     * @property Grid\Column|Collection use
     * @property Grid\Column|Collection number_all
     * @property Grid\Column|Collection number_buy
     * @property Grid\Column|Collection number_coll
     * @property Grid\Column|Collection price
     * @property Grid\Column|Collection pay_user_id
     * @property Grid\Column|Collection prop_trade_id
     * @property Grid\Column|Collection model_id
     * @property Grid\Column|Collection crowd_image
     * @property Grid\Column|Collection crowd_name
     * @property Grid\Column|Collection expire_time
     * @property Grid\Column|Collection good_name
     * @property Grid\Column|Collection ip
     * @property Grid\Column|Collection notify_url
     * @property Grid\Column|Collection return_url
     * @property Grid\Column|Collection fee_money
     * @property Grid\Column|Collection shou_user_id
     * @property Grid\Column|Collection token
     * @property Grid\Column|Collection ctime
     * @property Grid\Column|Collection id_num
     * @property Grid\Column|Collection trade_id
     * @property Grid\Column|Collection order_nos
     * @property Grid\Column|Collection size
     * @property Grid\Column|Collection tid
     * @property Grid\Column|Collection all_number
     * @property Grid\Column|Collection exchange_number
     * @property Grid\Column|Collection user_number
     * @property Grid\Column|Collection add_time
     * @property Grid\Column|Collection balance
     * @property Grid\Column|Collection card_status
     * @property Grid\Column|Collection head_img
     * @property Grid\Column|Collection invite_code
     * @property Grid\Column|Collection mobile
     * @property Grid\Column|Collection nft_address
     * @property Grid\Column|Collection nickname
     * @property Grid\Column|Collection p_time
     * @property Grid\Column|Collection pass_word
     * @property Grid\Column|Collection pid
     * @property Grid\Column|Collection salt
     * @property Grid\Column|Collection session_id
     * @property Grid\Column|Collection session_time
     * @property Grid\Column|Collection shande_masteraccount
     * @property Grid\Column|Collection time_out
     * @property Grid\Column|Collection trade_pwd
     * @property Grid\Column|Collection trade_salt
     * @property Grid\Column|Collection address
     * @property Grid\Column|Collection bank
     * @property Grid\Column|Collection branch
     * @property Grid\Column|Collection card_num
     * @property Grid\Column|Collection id_number
     * @property Grid\Column|Collection syn_time
     * @property Grid\Column|Collection is_check
     * @property Grid\Column|Collection status_1
     * @property Grid\Column|Collection source_user_id
     * @property Grid\Column|Collection notice_id
     * @property Grid\Column|Collection period_status
     * @property Grid\Column|Collection period_time
     *
     * @method Grid\Column|Collection created_at(string $label = null)
     * @method Grid\Column|Collection detail(string $label = null)
     * @method Grid\Column|Collection id(string $label = null)
     * @method Grid\Column|Collection name(string $label = null)
     * @method Grid\Column|Collection type(string $label = null)
     * @method Grid\Column|Collection updated_at(string $label = null)
     * @method Grid\Column|Collection version(string $label = null)
     * @method Grid\Column|Collection is_enabled(string $label = null)
     * @method Grid\Column|Collection extension(string $label = null)
     * @method Grid\Column|Collection icon(string $label = null)
     * @method Grid\Column|Collection order(string $label = null)
     * @method Grid\Column|Collection parent_id(string $label = null)
     * @method Grid\Column|Collection uri(string $label = null)
     * @method Grid\Column|Collection menu_id(string $label = null)
     * @method Grid\Column|Collection permission_id(string $label = null)
     * @method Grid\Column|Collection http_method(string $label = null)
     * @method Grid\Column|Collection http_path(string $label = null)
     * @method Grid\Column|Collection slug(string $label = null)
     * @method Grid\Column|Collection role_id(string $label = null)
     * @method Grid\Column|Collection user_id(string $label = null)
     * @method Grid\Column|Collection value(string $label = null)
     * @method Grid\Column|Collection avatar(string $label = null)
     * @method Grid\Column|Collection password(string $label = null)
     * @method Grid\Column|Collection remember_token(string $label = null)
     * @method Grid\Column|Collection username(string $label = null)
     * @method Grid\Column|Collection con(string $label = null)
     * @method Grid\Column|Collection en_con(string $label = null)
     * @method Grid\Column|Collection en_title(string $label = null)
     * @method Grid\Column|Collection img(string $label = null)
     * @method Grid\Column|Collection order_sort(string $label = null)
     * @method Grid\Column|Collection status(string $label = null)
     * @method Grid\Column|Collection time(string $label = null)
     * @method Grid\Column|Collection access_token(string $label = null)
     * @method Grid\Column|Collection content(string $label = null)
     * @method Grid\Column|Collection account(string $label = null)
     * @method Grid\Column|Collection department_id(string $label = null)
     * @method Grid\Column|Collection email(string $label = null)
     * @method Grid\Column|Collection isAdmin(string $label = null)
     * @method Grid\Column|Collection key(string $label = null)
     * @method Grid\Column|Collection last_login_ip(string $label = null)
     * @method Grid\Column|Collection last_login_time(string $label = null)
     * @method Grid\Column|Collection pas_salt(string $label = null)
     * @method Grid\Column|Collection passwd(string $label = null)
     * @method Grid\Column|Collection phone(string $label = null)
     * @method Grid\Column|Collection admin_id(string $label = null)
     * @method Grid\Column|Collection guanfang_money(string $label = null)
     * @method Grid\Column|Collection guanfang_number(string $label = null)
     * @method Grid\Column|Collection market_money(string $label = null)
     * @method Grid\Column|Collection market_number(string $label = null)
     * @method Grid\Column|Collection people(string $label = null)
     * @method Grid\Column|Collection prop_money(string $label = null)
     * @method Grid\Column|Collection prop_number(string $label = null)
     * @method Grid\Column|Collection send_money(string $label = null)
     * @method Grid\Column|Collection create_time(string $label = null)
     * @method Grid\Column|Collection href_url(string $label = null)
     * @method Grid\Column|Collection image(string $label = null)
     * @method Grid\Column|Collection sort(string $label = null)
     * @method Grid\Column|Collection fee(string $label = null)
     * @method Grid\Column|Collection memo(string $label = null)
     * @method Grid\Column|Collection user_wallet(string $label = null)
     * @method Grid\Column|Collection wallet(string $label = null)
     * @method Grid\Column|Collection bank_mobile(string $label = null)
     * @method Grid\Column|Collection bank_name(string $label = null)
     * @method Grid\Column|Collection bank_user(string $label = null)
     * @method Grid\Column|Collection card_id(string $label = null)
     * @method Grid\Column|Collection card_number(string $label = null)
     * @method Grid\Column|Collection money(string $label = null)
     * @method Grid\Column|Collection order_code(string $label = null)
     * @method Grid\Column|Collection remark(string $label = null)
     * @method Grid\Column|Collection review(string $label = null)
     * @method Grid\Column|Collection extend_value(string $label = null)
     * @method Grid\Column|Collection info(string $label = null)
     * @method Grid\Column|Collection module(string $label = null)
     * @method Grid\Column|Collection module_name(string $label = null)
     * @method Grid\Column|Collection use_for(string $label = null)
     * @method Grid\Column|Collection auction_number(string $label = null)
     * @method Grid\Column|Collection auction_pay_balance(string $label = null)
     * @method Grid\Column|Collection auction_pay_online(string $label = null)
     * @method Grid\Column|Collection d(string $label = null)
     * @method Grid\Column|Collection date(string $label = null)
     * @method Grid\Column|Collection default_num(string $label = null)
     * @method Grid\Column|Collection dinglian_num(string $label = null)
     * @method Grid\Column|Collection m(string $label = null)
     * @method Grid\Column|Collection pay_balance(string $label = null)
     * @method Grid\Column|Collection pay_online(string $label = null)
     * @method Grid\Column|Collection pay_order(string $label = null)
     * @method Grid\Column|Collection purchase_number(string $label = null)
     * @method Grid\Column|Collection purchase_pay_balance(string $label = null)
     * @method Grid\Column|Collection purchase_pay_online(string $label = null)
     * @method Grid\Column|Collection purchase_pull_pay(string $label = null)
     * @method Grid\Column|Collection sale_money(string $label = null)
     * @method Grid\Column|Collection sale_num(string $label = null)
     * @method Grid\Column|Collection shipan_num(string $label = null)
     * @method Grid\Column|Collection sub_order(string $label = null)
     * @method Grid\Column|Collection trade_number(string $label = null)
     * @method Grid\Column|Collection trade_pay_balance(string $label = null)
     * @method Grid\Column|Collection trade_pay_online(string $label = null)
     * @method Grid\Column|Collection user_num(string $label = null)
     * @method Grid\Column|Collection withdrawal(string $label = null)
     * @method Grid\Column|Collection y(string $label = null)
     * @method Grid\Column|Collection zhitan_num(string $label = null)
     * @method Grid\Column|Collection creat_time(string $label = null)
     * @method Grid\Column|Collection good_id(string $label = null)
     * @method Grid\Column|Collection update_time(string $label = null)
     * @method Grid\Column|Collection upper_order_id(string $label = null)
     * @method Grid\Column|Collection is_status(string $label = null)
     * @method Grid\Column|Collection user_goods_id(string $label = null)
     * @method Grid\Column|Collection err_code(string $label = null)
     * @method Grid\Column|Collection goodsinfo_id(string $label = null)
     * @method Grid\Column|Collection idcard(string $label = null)
     * @method Grid\Column|Collection is_c(string $label = null)
     * @method Grid\Column|Collection user_status(string $label = null)
     * @method Grid\Column|Collection con_news(string $label = null)
     * @method Grid\Column|Collection h_time(string $label = null)
     * @method Grid\Column|Collection reply_msg(string $label = null)
     * @method Grid\Column|Collection title_mgs(string $label = null)
     * @method Grid\Column|Collection uid(string $label = null)
     * @method Grid\Column|Collection openid(string $label = null)
     * @method Grid\Column|Collection prop_id(string $label = null)
     * @method Grid\Column|Collection all_stock(string $label = null)
     * @method Grid\Column|Collection con_img(string $label = null)
     * @method Grid\Column|Collection end_time(string $label = null)
     * @method Grid\Column|Collection good_type(string $label = null)
     * @method Grid\Column|Collection is_background_show(string $label = null)
     * @method Grid\Column|Collection is_buy_num(string $label = null)
     * @method Grid\Column|Collection is_buy_status(string $label = null)
     * @method Grid\Column|Collection is_hecheng(string $label = null)
     * @method Grid\Column|Collection is_hecheng_part(string $label = null)
     * @method Grid\Column|Collection is_show(string $label = null)
     * @method Grid\Column|Collection is_two_buy_status(string $label = null)
     * @method Grid\Column|Collection money_up(string $label = null)
     * @method Grid\Column|Collection pay_number(string $label = null)
     * @method Grid\Column|Collection series_type(string $label = null)
     * @method Grid\Column|Collection start_time(string $label = null)
     * @method Grid\Column|Collection stock(string $label = null)
     * @method Grid\Column|Collection story(string $label = null)
     * @method Grid\Column|Collection nft_class_id(string $label = null)
     * @method Grid\Column|Collection goods_id(string $label = null)
     * @method Grid\Column|Collection nft_hash(string $label = null)
     * @method Grid\Column|Collection nft_height(string $label = null)
     * @method Grid\Column|Collection nft_id(string $label = null)
     * @method Grid\Column|Collection nft_operation_id(string $label = null)
     * @method Grid\Column|Collection nft_zr_operation_id(string $label = null)
     * @method Grid\Column|Collection num(string $label = null)
     * @method Grid\Column|Collection source(string $label = null)
     * @method Grid\Column|Collection other_id(string $label = null)
     * @method Grid\Column|Collection other_number(string $label = null)
     * @method Grid\Column|Collection other_type(string $label = null)
     * @method Grid\Column|Collection probability(string $label = null)
     * @method Grid\Column|Collection send_num(string $label = null)
     * @method Grid\Column|Collection gid(string $label = null)
     * @method Grid\Column|Collection login_ip(string $label = null)
     * @method Grid\Column|Collection login_time(string $label = null)
     * @method Grid\Column|Collection action(string $label = null)
     * @method Grid\Column|Collection controller(string $label = null)
     * @method Grid\Column|Collection menu_name(string $label = null)
     * @method Grid\Column|Collection module_id(string $label = null)
     * @method Grid\Column|Collection startTime(string $label = null)
     * @method Grid\Column|Collection filename(string $label = null)
     * @method Grid\Column|Collection img_url(string $label = null)
     * @method Grid\Column|Collection ipfsid(string $label = null)
     * @method Grid\Column|Collection txid(string $label = null)
     * @method Grid\Column|Collection url(string $label = null)
     * @method Grid\Column|Collection jieshou_remark(string $label = null)
     * @method Grid\Column|Collection operation_id(string $label = null)
     * @method Grid\Column|Collection qingqiu_remark(string $label = null)
     * @method Grid\Column|Collection admin_remarks(string $label = null)
     * @method Grid\Column|Collection c_time(string $label = null)
     * @method Grid\Column|Collection is_parts(string $label = null)
     * @method Grid\Column|Collection is_refund(string $label = null)
     * @method Grid\Column|Collection order_no(string $label = null)
     * @method Grid\Column|Collection pay_status(string $label = null)
     * @method Grid\Column|Collection pay_time(string $label = null)
     * @method Grid\Column|Collection pay_type(string $label = null)
     * @method Grid\Column|Collection refund_time(string $label = null)
     * @method Grid\Column|Collection sub_order_id(string $label = null)
     * @method Grid\Column|Collection amount(string $label = null)
     * @method Grid\Column|Collection is_buy(string $label = null)
     * @method Grid\Column|Collection use(string $label = null)
     * @method Grid\Column|Collection number_all(string $label = null)
     * @method Grid\Column|Collection number_buy(string $label = null)
     * @method Grid\Column|Collection number_coll(string $label = null)
     * @method Grid\Column|Collection price(string $label = null)
     * @method Grid\Column|Collection pay_user_id(string $label = null)
     * @method Grid\Column|Collection prop_trade_id(string $label = null)
     * @method Grid\Column|Collection model_id(string $label = null)
     * @method Grid\Column|Collection crowd_image(string $label = null)
     * @method Grid\Column|Collection crowd_name(string $label = null)
     * @method Grid\Column|Collection expire_time(string $label = null)
     * @method Grid\Column|Collection good_name(string $label = null)
     * @method Grid\Column|Collection ip(string $label = null)
     * @method Grid\Column|Collection notify_url(string $label = null)
     * @method Grid\Column|Collection return_url(string $label = null)
     * @method Grid\Column|Collection fee_money(string $label = null)
     * @method Grid\Column|Collection shou_user_id(string $label = null)
     * @method Grid\Column|Collection token(string $label = null)
     * @method Grid\Column|Collection ctime(string $label = null)
     * @method Grid\Column|Collection id_num(string $label = null)
     * @method Grid\Column|Collection trade_id(string $label = null)
     * @method Grid\Column|Collection order_nos(string $label = null)
     * @method Grid\Column|Collection size(string $label = null)
     * @method Grid\Column|Collection tid(string $label = null)
     * @method Grid\Column|Collection all_number(string $label = null)
     * @method Grid\Column|Collection exchange_number(string $label = null)
     * @method Grid\Column|Collection user_number(string $label = null)
     * @method Grid\Column|Collection add_time(string $label = null)
     * @method Grid\Column|Collection balance(string $label = null)
     * @method Grid\Column|Collection card_status(string $label = null)
     * @method Grid\Column|Collection head_img(string $label = null)
     * @method Grid\Column|Collection invite_code(string $label = null)
     * @method Grid\Column|Collection mobile(string $label = null)
     * @method Grid\Column|Collection nft_address(string $label = null)
     * @method Grid\Column|Collection nickname(string $label = null)
     * @method Grid\Column|Collection p_time(string $label = null)
     * @method Grid\Column|Collection pass_word(string $label = null)
     * @method Grid\Column|Collection pid(string $label = null)
     * @method Grid\Column|Collection salt(string $label = null)
     * @method Grid\Column|Collection session_id(string $label = null)
     * @method Grid\Column|Collection session_time(string $label = null)
     * @method Grid\Column|Collection shande_masteraccount(string $label = null)
     * @method Grid\Column|Collection time_out(string $label = null)
     * @method Grid\Column|Collection trade_pwd(string $label = null)
     * @method Grid\Column|Collection trade_salt(string $label = null)
     * @method Grid\Column|Collection address(string $label = null)
     * @method Grid\Column|Collection bank(string $label = null)
     * @method Grid\Column|Collection branch(string $label = null)
     * @method Grid\Column|Collection card_num(string $label = null)
     * @method Grid\Column|Collection id_number(string $label = null)
     * @method Grid\Column|Collection syn_time(string $label = null)
     * @method Grid\Column|Collection is_check(string $label = null)
     * @method Grid\Column|Collection status_1(string $label = null)
     * @method Grid\Column|Collection source_user_id(string $label = null)
     * @method Grid\Column|Collection notice_id(string $label = null)
     * @method Grid\Column|Collection period_status(string $label = null)
     * @method Grid\Column|Collection period_time(string $label = null)
     */
    class Grid {}

    class MiniGrid extends Grid {}

    /**
     * @property Show\Field|Collection created_at
     * @property Show\Field|Collection detail
     * @property Show\Field|Collection id
     * @property Show\Field|Collection name
     * @property Show\Field|Collection type
     * @property Show\Field|Collection updated_at
     * @property Show\Field|Collection version
     * @property Show\Field|Collection is_enabled
     * @property Show\Field|Collection extension
     * @property Show\Field|Collection icon
     * @property Show\Field|Collection order
     * @property Show\Field|Collection parent_id
     * @property Show\Field|Collection uri
     * @property Show\Field|Collection menu_id
     * @property Show\Field|Collection permission_id
     * @property Show\Field|Collection http_method
     * @property Show\Field|Collection http_path
     * @property Show\Field|Collection slug
     * @property Show\Field|Collection role_id
     * @property Show\Field|Collection user_id
     * @property Show\Field|Collection value
     * @property Show\Field|Collection avatar
     * @property Show\Field|Collection password
     * @property Show\Field|Collection remember_token
     * @property Show\Field|Collection username
     * @property Show\Field|Collection con
     * @property Show\Field|Collection en_con
     * @property Show\Field|Collection en_title
     * @property Show\Field|Collection img
     * @property Show\Field|Collection order_sort
     * @property Show\Field|Collection status
     * @property Show\Field|Collection time
     * @property Show\Field|Collection access_token
     * @property Show\Field|Collection content
     * @property Show\Field|Collection account
     * @property Show\Field|Collection department_id
     * @property Show\Field|Collection email
     * @property Show\Field|Collection isAdmin
     * @property Show\Field|Collection key
     * @property Show\Field|Collection last_login_ip
     * @property Show\Field|Collection last_login_time
     * @property Show\Field|Collection pas_salt
     * @property Show\Field|Collection passwd
     * @property Show\Field|Collection phone
     * @property Show\Field|Collection admin_id
     * @property Show\Field|Collection guanfang_money
     * @property Show\Field|Collection guanfang_number
     * @property Show\Field|Collection market_money
     * @property Show\Field|Collection market_number
     * @property Show\Field|Collection people
     * @property Show\Field|Collection prop_money
     * @property Show\Field|Collection prop_number
     * @property Show\Field|Collection send_money
     * @property Show\Field|Collection create_time
     * @property Show\Field|Collection href_url
     * @property Show\Field|Collection image
     * @property Show\Field|Collection sort
     * @property Show\Field|Collection fee
     * @property Show\Field|Collection memo
     * @property Show\Field|Collection user_wallet
     * @property Show\Field|Collection wallet
     * @property Show\Field|Collection bank_mobile
     * @property Show\Field|Collection bank_name
     * @property Show\Field|Collection bank_user
     * @property Show\Field|Collection card_id
     * @property Show\Field|Collection card_number
     * @property Show\Field|Collection money
     * @property Show\Field|Collection order_code
     * @property Show\Field|Collection remark
     * @property Show\Field|Collection review
     * @property Show\Field|Collection extend_value
     * @property Show\Field|Collection info
     * @property Show\Field|Collection module
     * @property Show\Field|Collection module_name
     * @property Show\Field|Collection use_for
     * @property Show\Field|Collection auction_number
     * @property Show\Field|Collection auction_pay_balance
     * @property Show\Field|Collection auction_pay_online
     * @property Show\Field|Collection d
     * @property Show\Field|Collection date
     * @property Show\Field|Collection default_num
     * @property Show\Field|Collection dinglian_num
     * @property Show\Field|Collection m
     * @property Show\Field|Collection pay_balance
     * @property Show\Field|Collection pay_online
     * @property Show\Field|Collection pay_order
     * @property Show\Field|Collection purchase_number
     * @property Show\Field|Collection purchase_pay_balance
     * @property Show\Field|Collection purchase_pay_online
     * @property Show\Field|Collection purchase_pull_pay
     * @property Show\Field|Collection sale_money
     * @property Show\Field|Collection sale_num
     * @property Show\Field|Collection shipan_num
     * @property Show\Field|Collection sub_order
     * @property Show\Field|Collection trade_number
     * @property Show\Field|Collection trade_pay_balance
     * @property Show\Field|Collection trade_pay_online
     * @property Show\Field|Collection user_num
     * @property Show\Field|Collection withdrawal
     * @property Show\Field|Collection y
     * @property Show\Field|Collection zhitan_num
     * @property Show\Field|Collection creat_time
     * @property Show\Field|Collection good_id
     * @property Show\Field|Collection update_time
     * @property Show\Field|Collection upper_order_id
     * @property Show\Field|Collection is_status
     * @property Show\Field|Collection user_goods_id
     * @property Show\Field|Collection err_code
     * @property Show\Field|Collection goodsinfo_id
     * @property Show\Field|Collection idcard
     * @property Show\Field|Collection is_c
     * @property Show\Field|Collection user_status
     * @property Show\Field|Collection con_news
     * @property Show\Field|Collection h_time
     * @property Show\Field|Collection reply_msg
     * @property Show\Field|Collection title_mgs
     * @property Show\Field|Collection uid
     * @property Show\Field|Collection openid
     * @property Show\Field|Collection prop_id
     * @property Show\Field|Collection all_stock
     * @property Show\Field|Collection con_img
     * @property Show\Field|Collection end_time
     * @property Show\Field|Collection good_type
     * @property Show\Field|Collection is_background_show
     * @property Show\Field|Collection is_buy_num
     * @property Show\Field|Collection is_buy_status
     * @property Show\Field|Collection is_hecheng
     * @property Show\Field|Collection is_hecheng_part
     * @property Show\Field|Collection is_show
     * @property Show\Field|Collection is_two_buy_status
     * @property Show\Field|Collection money_up
     * @property Show\Field|Collection pay_number
     * @property Show\Field|Collection series_type
     * @property Show\Field|Collection start_time
     * @property Show\Field|Collection stock
     * @property Show\Field|Collection story
     * @property Show\Field|Collection nft_class_id
     * @property Show\Field|Collection goods_id
     * @property Show\Field|Collection nft_hash
     * @property Show\Field|Collection nft_height
     * @property Show\Field|Collection nft_id
     * @property Show\Field|Collection nft_operation_id
     * @property Show\Field|Collection nft_zr_operation_id
     * @property Show\Field|Collection num
     * @property Show\Field|Collection source
     * @property Show\Field|Collection other_id
     * @property Show\Field|Collection other_number
     * @property Show\Field|Collection other_type
     * @property Show\Field|Collection probability
     * @property Show\Field|Collection send_num
     * @property Show\Field|Collection gid
     * @property Show\Field|Collection login_ip
     * @property Show\Field|Collection login_time
     * @property Show\Field|Collection action
     * @property Show\Field|Collection controller
     * @property Show\Field|Collection menu_name
     * @property Show\Field|Collection module_id
     * @property Show\Field|Collection startTime
     * @property Show\Field|Collection filename
     * @property Show\Field|Collection img_url
     * @property Show\Field|Collection ipfsid
     * @property Show\Field|Collection txid
     * @property Show\Field|Collection url
     * @property Show\Field|Collection jieshou_remark
     * @property Show\Field|Collection operation_id
     * @property Show\Field|Collection qingqiu_remark
     * @property Show\Field|Collection admin_remarks
     * @property Show\Field|Collection c_time
     * @property Show\Field|Collection is_parts
     * @property Show\Field|Collection is_refund
     * @property Show\Field|Collection order_no
     * @property Show\Field|Collection pay_status
     * @property Show\Field|Collection pay_time
     * @property Show\Field|Collection pay_type
     * @property Show\Field|Collection refund_time
     * @property Show\Field|Collection sub_order_id
     * @property Show\Field|Collection amount
     * @property Show\Field|Collection is_buy
     * @property Show\Field|Collection use
     * @property Show\Field|Collection number_all
     * @property Show\Field|Collection number_buy
     * @property Show\Field|Collection number_coll
     * @property Show\Field|Collection price
     * @property Show\Field|Collection pay_user_id
     * @property Show\Field|Collection prop_trade_id
     * @property Show\Field|Collection model_id
     * @property Show\Field|Collection crowd_image
     * @property Show\Field|Collection crowd_name
     * @property Show\Field|Collection expire_time
     * @property Show\Field|Collection good_name
     * @property Show\Field|Collection ip
     * @property Show\Field|Collection notify_url
     * @property Show\Field|Collection return_url
     * @property Show\Field|Collection fee_money
     * @property Show\Field|Collection shou_user_id
     * @property Show\Field|Collection token
     * @property Show\Field|Collection ctime
     * @property Show\Field|Collection id_num
     * @property Show\Field|Collection trade_id
     * @property Show\Field|Collection order_nos
     * @property Show\Field|Collection size
     * @property Show\Field|Collection tid
     * @property Show\Field|Collection all_number
     * @property Show\Field|Collection exchange_number
     * @property Show\Field|Collection user_number
     * @property Show\Field|Collection add_time
     * @property Show\Field|Collection balance
     * @property Show\Field|Collection card_status
     * @property Show\Field|Collection head_img
     * @property Show\Field|Collection invite_code
     * @property Show\Field|Collection mobile
     * @property Show\Field|Collection nft_address
     * @property Show\Field|Collection nickname
     * @property Show\Field|Collection p_time
     * @property Show\Field|Collection pass_word
     * @property Show\Field|Collection pid
     * @property Show\Field|Collection salt
     * @property Show\Field|Collection session_id
     * @property Show\Field|Collection session_time
     * @property Show\Field|Collection shande_masteraccount
     * @property Show\Field|Collection time_out
     * @property Show\Field|Collection trade_pwd
     * @property Show\Field|Collection trade_salt
     * @property Show\Field|Collection address
     * @property Show\Field|Collection bank
     * @property Show\Field|Collection branch
     * @property Show\Field|Collection card_num
     * @property Show\Field|Collection id_number
     * @property Show\Field|Collection syn_time
     * @property Show\Field|Collection is_check
     * @property Show\Field|Collection status_1
     * @property Show\Field|Collection source_user_id
     * @property Show\Field|Collection notice_id
     * @property Show\Field|Collection period_status
     * @property Show\Field|Collection period_time
     *
     * @method Show\Field|Collection created_at(string $label = null)
     * @method Show\Field|Collection detail(string $label = null)
     * @method Show\Field|Collection id(string $label = null)
     * @method Show\Field|Collection name(string $label = null)
     * @method Show\Field|Collection type(string $label = null)
     * @method Show\Field|Collection updated_at(string $label = null)
     * @method Show\Field|Collection version(string $label = null)
     * @method Show\Field|Collection is_enabled(string $label = null)
     * @method Show\Field|Collection extension(string $label = null)
     * @method Show\Field|Collection icon(string $label = null)
     * @method Show\Field|Collection order(string $label = null)
     * @method Show\Field|Collection parent_id(string $label = null)
     * @method Show\Field|Collection uri(string $label = null)
     * @method Show\Field|Collection menu_id(string $label = null)
     * @method Show\Field|Collection permission_id(string $label = null)
     * @method Show\Field|Collection http_method(string $label = null)
     * @method Show\Field|Collection http_path(string $label = null)
     * @method Show\Field|Collection slug(string $label = null)
     * @method Show\Field|Collection role_id(string $label = null)
     * @method Show\Field|Collection user_id(string $label = null)
     * @method Show\Field|Collection value(string $label = null)
     * @method Show\Field|Collection avatar(string $label = null)
     * @method Show\Field|Collection password(string $label = null)
     * @method Show\Field|Collection remember_token(string $label = null)
     * @method Show\Field|Collection username(string $label = null)
     * @method Show\Field|Collection con(string $label = null)
     * @method Show\Field|Collection en_con(string $label = null)
     * @method Show\Field|Collection en_title(string $label = null)
     * @method Show\Field|Collection img(string $label = null)
     * @method Show\Field|Collection order_sort(string $label = null)
     * @method Show\Field|Collection status(string $label = null)
     * @method Show\Field|Collection time(string $label = null)
     * @method Show\Field|Collection access_token(string $label = null)
     * @method Show\Field|Collection content(string $label = null)
     * @method Show\Field|Collection account(string $label = null)
     * @method Show\Field|Collection department_id(string $label = null)
     * @method Show\Field|Collection email(string $label = null)
     * @method Show\Field|Collection isAdmin(string $label = null)
     * @method Show\Field|Collection key(string $label = null)
     * @method Show\Field|Collection last_login_ip(string $label = null)
     * @method Show\Field|Collection last_login_time(string $label = null)
     * @method Show\Field|Collection pas_salt(string $label = null)
     * @method Show\Field|Collection passwd(string $label = null)
     * @method Show\Field|Collection phone(string $label = null)
     * @method Show\Field|Collection admin_id(string $label = null)
     * @method Show\Field|Collection guanfang_money(string $label = null)
     * @method Show\Field|Collection guanfang_number(string $label = null)
     * @method Show\Field|Collection market_money(string $label = null)
     * @method Show\Field|Collection market_number(string $label = null)
     * @method Show\Field|Collection people(string $label = null)
     * @method Show\Field|Collection prop_money(string $label = null)
     * @method Show\Field|Collection prop_number(string $label = null)
     * @method Show\Field|Collection send_money(string $label = null)
     * @method Show\Field|Collection create_time(string $label = null)
     * @method Show\Field|Collection href_url(string $label = null)
     * @method Show\Field|Collection image(string $label = null)
     * @method Show\Field|Collection sort(string $label = null)
     * @method Show\Field|Collection fee(string $label = null)
     * @method Show\Field|Collection memo(string $label = null)
     * @method Show\Field|Collection user_wallet(string $label = null)
     * @method Show\Field|Collection wallet(string $label = null)
     * @method Show\Field|Collection bank_mobile(string $label = null)
     * @method Show\Field|Collection bank_name(string $label = null)
     * @method Show\Field|Collection bank_user(string $label = null)
     * @method Show\Field|Collection card_id(string $label = null)
     * @method Show\Field|Collection card_number(string $label = null)
     * @method Show\Field|Collection money(string $label = null)
     * @method Show\Field|Collection order_code(string $label = null)
     * @method Show\Field|Collection remark(string $label = null)
     * @method Show\Field|Collection review(string $label = null)
     * @method Show\Field|Collection extend_value(string $label = null)
     * @method Show\Field|Collection info(string $label = null)
     * @method Show\Field|Collection module(string $label = null)
     * @method Show\Field|Collection module_name(string $label = null)
     * @method Show\Field|Collection use_for(string $label = null)
     * @method Show\Field|Collection auction_number(string $label = null)
     * @method Show\Field|Collection auction_pay_balance(string $label = null)
     * @method Show\Field|Collection auction_pay_online(string $label = null)
     * @method Show\Field|Collection d(string $label = null)
     * @method Show\Field|Collection date(string $label = null)
     * @method Show\Field|Collection default_num(string $label = null)
     * @method Show\Field|Collection dinglian_num(string $label = null)
     * @method Show\Field|Collection m(string $label = null)
     * @method Show\Field|Collection pay_balance(string $label = null)
     * @method Show\Field|Collection pay_online(string $label = null)
     * @method Show\Field|Collection pay_order(string $label = null)
     * @method Show\Field|Collection purchase_number(string $label = null)
     * @method Show\Field|Collection purchase_pay_balance(string $label = null)
     * @method Show\Field|Collection purchase_pay_online(string $label = null)
     * @method Show\Field|Collection purchase_pull_pay(string $label = null)
     * @method Show\Field|Collection sale_money(string $label = null)
     * @method Show\Field|Collection sale_num(string $label = null)
     * @method Show\Field|Collection shipan_num(string $label = null)
     * @method Show\Field|Collection sub_order(string $label = null)
     * @method Show\Field|Collection trade_number(string $label = null)
     * @method Show\Field|Collection trade_pay_balance(string $label = null)
     * @method Show\Field|Collection trade_pay_online(string $label = null)
     * @method Show\Field|Collection user_num(string $label = null)
     * @method Show\Field|Collection withdrawal(string $label = null)
     * @method Show\Field|Collection y(string $label = null)
     * @method Show\Field|Collection zhitan_num(string $label = null)
     * @method Show\Field|Collection creat_time(string $label = null)
     * @method Show\Field|Collection good_id(string $label = null)
     * @method Show\Field|Collection update_time(string $label = null)
     * @method Show\Field|Collection upper_order_id(string $label = null)
     * @method Show\Field|Collection is_status(string $label = null)
     * @method Show\Field|Collection user_goods_id(string $label = null)
     * @method Show\Field|Collection err_code(string $label = null)
     * @method Show\Field|Collection goodsinfo_id(string $label = null)
     * @method Show\Field|Collection idcard(string $label = null)
     * @method Show\Field|Collection is_c(string $label = null)
     * @method Show\Field|Collection user_status(string $label = null)
     * @method Show\Field|Collection con_news(string $label = null)
     * @method Show\Field|Collection h_time(string $label = null)
     * @method Show\Field|Collection reply_msg(string $label = null)
     * @method Show\Field|Collection title_mgs(string $label = null)
     * @method Show\Field|Collection uid(string $label = null)
     * @method Show\Field|Collection openid(string $label = null)
     * @method Show\Field|Collection prop_id(string $label = null)
     * @method Show\Field|Collection all_stock(string $label = null)
     * @method Show\Field|Collection con_img(string $label = null)
     * @method Show\Field|Collection end_time(string $label = null)
     * @method Show\Field|Collection good_type(string $label = null)
     * @method Show\Field|Collection is_background_show(string $label = null)
     * @method Show\Field|Collection is_buy_num(string $label = null)
     * @method Show\Field|Collection is_buy_status(string $label = null)
     * @method Show\Field|Collection is_hecheng(string $label = null)
     * @method Show\Field|Collection is_hecheng_part(string $label = null)
     * @method Show\Field|Collection is_show(string $label = null)
     * @method Show\Field|Collection is_two_buy_status(string $label = null)
     * @method Show\Field|Collection money_up(string $label = null)
     * @method Show\Field|Collection pay_number(string $label = null)
     * @method Show\Field|Collection series_type(string $label = null)
     * @method Show\Field|Collection start_time(string $label = null)
     * @method Show\Field|Collection stock(string $label = null)
     * @method Show\Field|Collection story(string $label = null)
     * @method Show\Field|Collection nft_class_id(string $label = null)
     * @method Show\Field|Collection goods_id(string $label = null)
     * @method Show\Field|Collection nft_hash(string $label = null)
     * @method Show\Field|Collection nft_height(string $label = null)
     * @method Show\Field|Collection nft_id(string $label = null)
     * @method Show\Field|Collection nft_operation_id(string $label = null)
     * @method Show\Field|Collection nft_zr_operation_id(string $label = null)
     * @method Show\Field|Collection num(string $label = null)
     * @method Show\Field|Collection source(string $label = null)
     * @method Show\Field|Collection other_id(string $label = null)
     * @method Show\Field|Collection other_number(string $label = null)
     * @method Show\Field|Collection other_type(string $label = null)
     * @method Show\Field|Collection probability(string $label = null)
     * @method Show\Field|Collection send_num(string $label = null)
     * @method Show\Field|Collection gid(string $label = null)
     * @method Show\Field|Collection login_ip(string $label = null)
     * @method Show\Field|Collection login_time(string $label = null)
     * @method Show\Field|Collection action(string $label = null)
     * @method Show\Field|Collection controller(string $label = null)
     * @method Show\Field|Collection menu_name(string $label = null)
     * @method Show\Field|Collection module_id(string $label = null)
     * @method Show\Field|Collection startTime(string $label = null)
     * @method Show\Field|Collection filename(string $label = null)
     * @method Show\Field|Collection img_url(string $label = null)
     * @method Show\Field|Collection ipfsid(string $label = null)
     * @method Show\Field|Collection txid(string $label = null)
     * @method Show\Field|Collection url(string $label = null)
     * @method Show\Field|Collection jieshou_remark(string $label = null)
     * @method Show\Field|Collection operation_id(string $label = null)
     * @method Show\Field|Collection qingqiu_remark(string $label = null)
     * @method Show\Field|Collection admin_remarks(string $label = null)
     * @method Show\Field|Collection c_time(string $label = null)
     * @method Show\Field|Collection is_parts(string $label = null)
     * @method Show\Field|Collection is_refund(string $label = null)
     * @method Show\Field|Collection order_no(string $label = null)
     * @method Show\Field|Collection pay_status(string $label = null)
     * @method Show\Field|Collection pay_time(string $label = null)
     * @method Show\Field|Collection pay_type(string $label = null)
     * @method Show\Field|Collection refund_time(string $label = null)
     * @method Show\Field|Collection sub_order_id(string $label = null)
     * @method Show\Field|Collection amount(string $label = null)
     * @method Show\Field|Collection is_buy(string $label = null)
     * @method Show\Field|Collection use(string $label = null)
     * @method Show\Field|Collection number_all(string $label = null)
     * @method Show\Field|Collection number_buy(string $label = null)
     * @method Show\Field|Collection number_coll(string $label = null)
     * @method Show\Field|Collection price(string $label = null)
     * @method Show\Field|Collection pay_user_id(string $label = null)
     * @method Show\Field|Collection prop_trade_id(string $label = null)
     * @method Show\Field|Collection model_id(string $label = null)
     * @method Show\Field|Collection crowd_image(string $label = null)
     * @method Show\Field|Collection crowd_name(string $label = null)
     * @method Show\Field|Collection expire_time(string $label = null)
     * @method Show\Field|Collection good_name(string $label = null)
     * @method Show\Field|Collection ip(string $label = null)
     * @method Show\Field|Collection notify_url(string $label = null)
     * @method Show\Field|Collection return_url(string $label = null)
     * @method Show\Field|Collection fee_money(string $label = null)
     * @method Show\Field|Collection shou_user_id(string $label = null)
     * @method Show\Field|Collection token(string $label = null)
     * @method Show\Field|Collection ctime(string $label = null)
     * @method Show\Field|Collection id_num(string $label = null)
     * @method Show\Field|Collection trade_id(string $label = null)
     * @method Show\Field|Collection order_nos(string $label = null)
     * @method Show\Field|Collection size(string $label = null)
     * @method Show\Field|Collection tid(string $label = null)
     * @method Show\Field|Collection all_number(string $label = null)
     * @method Show\Field|Collection exchange_number(string $label = null)
     * @method Show\Field|Collection user_number(string $label = null)
     * @method Show\Field|Collection add_time(string $label = null)
     * @method Show\Field|Collection balance(string $label = null)
     * @method Show\Field|Collection card_status(string $label = null)
     * @method Show\Field|Collection head_img(string $label = null)
     * @method Show\Field|Collection invite_code(string $label = null)
     * @method Show\Field|Collection mobile(string $label = null)
     * @method Show\Field|Collection nft_address(string $label = null)
     * @method Show\Field|Collection nickname(string $label = null)
     * @method Show\Field|Collection p_time(string $label = null)
     * @method Show\Field|Collection pass_word(string $label = null)
     * @method Show\Field|Collection pid(string $label = null)
     * @method Show\Field|Collection salt(string $label = null)
     * @method Show\Field|Collection session_id(string $label = null)
     * @method Show\Field|Collection session_time(string $label = null)
     * @method Show\Field|Collection shande_masteraccount(string $label = null)
     * @method Show\Field|Collection time_out(string $label = null)
     * @method Show\Field|Collection trade_pwd(string $label = null)
     * @method Show\Field|Collection trade_salt(string $label = null)
     * @method Show\Field|Collection address(string $label = null)
     * @method Show\Field|Collection bank(string $label = null)
     * @method Show\Field|Collection branch(string $label = null)
     * @method Show\Field|Collection card_num(string $label = null)
     * @method Show\Field|Collection id_number(string $label = null)
     * @method Show\Field|Collection syn_time(string $label = null)
     * @method Show\Field|Collection is_check(string $label = null)
     * @method Show\Field|Collection status_1(string $label = null)
     * @method Show\Field|Collection source_user_id(string $label = null)
     * @method Show\Field|Collection notice_id(string $label = null)
     * @method Show\Field|Collection period_status(string $label = null)
     * @method Show\Field|Collection period_time(string $label = null)
     */
    class Show {}

    /**
     
     */
    class Form {}

}

namespace Dcat\Admin\Grid {
    /**
     
     */
    class Column {}

    /**
     
     */
    class Filter {}
}

namespace Dcat\Admin\Show {
    /**
     
     */
    class Field {}
}
