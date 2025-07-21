<?php

namespace App\Admin\Controllers;

use App\Models\InnerUserModel;
use App\Models\UserModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class InnerUserController extends BaseController
{
    protected $title = "用户";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new InnerUserModel(), function (Grid $grid) {
            $grid->column('user_id', '用户编号');
            $grid->column('phone', '手机号');
            $grid->column('nickname', '用户昵称');
            $grid->column('card_status', '钱包状态')->display(function($val){
                return UserModel::$cardStatusMap[$val];
            });
            $grid->column('account', '登录账号');
            $grid->column('password', '登录密码');
            $grid->column('pay_password', '交易密码');
            $grid->column('status', "状态")->select(InnerUserModel::$statusMap);
            $grid->model()->leftJoin("ink_user","ink_user.user_id","=","ink_inner_user.user_id")->paginate(5);
            $grid->scrollbarX();

            //禁止创建
            $grid->disableCreateButton();
            //禁止行选择器
            $grid->disableRowSelector();
            //禁止操作
            $grid->disableEditButton();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("user_id", "用户编号");
                $filter->equal("phone", "手机号");
                $filter->like("nickname", "昵称");
                $filter->equal("account", "登录账号");
                $filter->equal("card_status", "实名状态")->select(UserModel::$cardStatusMap);
                $filter->equal("status", "状态")->select(UserModel::$statusMap);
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
        return Form::make(new InnerUserModel(), function (Form $form) {
            $form->select('user_id', '用户编号');
            $form->radio('status');
        });
    }
}
