<?php

namespace App\Admin\Controllers;


use App\Models\WechatModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class WechatController extends BaseController
{
    protected $title = "小程序配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new WechatModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('title', '公众号昵称')->editable();
            $grid->column('app_id', '公众号APPID')->editable();
            $grid->column('app_secret', '公众号密钥')->editable();
            $grid->column('status', '状态')->select(WechatModel::$statusMap);
            $grid->column('access_token', 'access_token值');
            $grid->column('access_token_expire', '过期时间')->display(function($val){
                return date("Y-m-d H:i:s",$val);
            });
            $grid->column('aes_key', '微信 aes 配置')->textarea();
            $grid->column('title_key', '唯一标识')->editable();
            $grid->model()->orderByDesc("id");
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableDeleteButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("title", "公众号昵称");
                $filter->equal("status", "状态")->select(WechatModel::$statusMap);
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
        return Form::make(new WechatModel(), function (Form $form) {
            $form->text('title', "公众号昵称")->required();
            $form->text('app_id', "公众号APPID")->required();
            $form->text('app_secret', "公众号密钥")->required();
            $form->textarea('aes_key', "微信 aes 配置")->required();
            $form->text('title_key', "唯一标识")->required();

            $form->select('status', "状态")->options(WechatModel::$statusMap)->required();

            (new PublicController())->public_form($form);
        });
    }

}
