<?php

namespace App\Admin\Controllers;

use App\Models\UserModel;
use App\Services\CurlClass;
use App\Services\PublicService;
use App\Services\UrlsClass;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class UserController extends BaseController
{
    protected $title = "用户";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new UserModel(), function (Grid $grid) {
            $grid->column('user_id', '用户编号');
            $grid->column('phone', '手机号');
            $grid->column('account', '账号');
            $grid->column('password', '登录密码');
            $grid->column('status', "状态")->select(UserModel::$statusMap);
            $grid->column('nickname', '用户昵称')->editable();
            $grid->column('avatar', '头像')->image("",100,100);
            $grid->column('pid', '上级用户编号')->display(function($val){
                if(!empty($val)){
                    return (new PublicService())->get_user_info($val);
                }
                return "-";
            });
            $grid->column('iden_type', '身份')->display(function($val){
                return UserModel::$idenTypeMap[$val];
            });
            $grid->column('token', 'token值');
            $grid->column('card_status', '钱包状态')->display(function($val){
                return UserModel::$cardStatusMap[$val];
            });
            $grid->column('pay_password', '二级支付密码')->editable();
            $grid->column('invite_code', '邀请码');
            $grid->column('查看', '链信息')->expand(function () {
                $data[] = [$this->nft_public_key, $this->nft_address, $this->nft_user_key];
                return new Table(['nft用户公钥', 'nft公钥地址','天河链地址'], $data);
            });

            $grid->column('fans_number', '粉丝数量');
            $grid->column('follow_number', '关注数量');
            $grid->column('username', '真实姓名');
            $grid->column('idcard', '身份证号');
            //$grid->column('acct_id', '汇付钱包子账户号');
            //$grid->column('user_cust_id', '汇付钱包用户客户号');
            $grid->column('iden_status', '是否实名')->display(function($val){
                return UserModel::$idenStatusMap[$val];
            });
            $grid->column('created_at', '注册时间');

            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();

         /*   $titles = ['id' => 'ID', 'phone' => '手机号', 'nickname' => '昵称'];

            $grid->export($titles)->xlsx()->filename('用户列表');*/
            //禁止创建
            $grid->disableCreateButton();
            //禁止行选择器
            $grid->disableRowSelector();
            //禁止操作
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("user_id", "用户编号");
                $filter->equal("invite_code", "邀请码");
                $filter->equal("phone", "手机号");
                $filter->like("token", "TOKEN值");
                $filter->like("nickname", "昵称");
                $filter->like("username", "实名真实姓名");
                $filter->like("idcard", "实名真实身份证号");
                $filter->like("acct_id", "汇付钱包子账户号");
                $filter->like("user_cust_id", "汇付钱包用户客户号");

                $filter->equal("card_status", "实名状态")->select(UserModel::$cardStatusMap);
                $filter->equal("iden_status", "是否实名")->select(UserModel::$idenStatusMap);
                $filter->equal("status", "状态")->select(UserModel::$statusMap);
                $filter->equal("iden_type", "身份")->select(UserModel::$idenTypeMap);
                $filter->where("pid_mobile",function($query){
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone","=",$mobile)
                        ->value("user_id");
                    $query->where('pid', '=', $user_id);
                },'上级手机号');
                $filter->whereBetween('created_at', function ($q) {
                    $start = $this->input['start'] ?? null;
                    $end = $this->input['end'] ?? null;

                    if ($start !== null) {
                        $start = strtotime($start);
                        $q->where('created_at', '>=', $start);
                    }

                    if ($end !== null) {
                        $end = strtotime($end);
                        $q->where('created_at', '<=', $end);
                    }


                }, "注册时间");

            });
        });
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new UserModel(), function (Form $form) {

            $form->text('nickname');
            $form->radio('status');
            $form->text('invite_code');
            $form->text('pay_password');
            $form->saved(function (Form $form) {
                $model = $form->model();  // 获取模型实例
                $status = $model->status;  // 获取保存后的 status 字段
                $token = $model->token;  // 获取 token

                // API 请求部分
                $url = UrlsClass::$admin_refresh_handle;
                (new CurlClass())->curl($url, [
                    "user_token" => $token,
                    "pwd" => 'aCLeDC2i9pXv9p',
                    "type" => 'user_info_status',
                    "tiaoshi" => 'ys9qww8h',
                    "status" => $status
                ]);
            });
        });
    }
}
