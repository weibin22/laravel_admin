<?php

namespace App\Admin\Controllers;

use App\Models\ShopSystemConfigModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class ShopSystemConfigController extends BaseController
{
    protected $title = "配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $shop_lst = (new PublicService())->shop_info();

        return Grid::make(new ShopSystemConfigModel(), function (Grid $grid) use ($shop_lst) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_lst) {
                return $shop_lst[$val]['text'];
            });

            $grid->column('shop_apply_id', '店铺审核表ID');
            $grid->column('resell_free', '转售手续费')->editable();
            $grid->column('trade_free', '二级市场交易手续费')->editable();
            $grid->column('official_free', '项目首发手续费')->editable();
            $grid->column('trust_free', '委托交易手续费');
            $grid->column('bidding_free', '竞价交易手续费');
            $grid->column('series_number', '店铺默认系列数量')->editable();
            $grid->column('want_free', '求购交易手续费')->editable();
            $grid->column('draw_free', '抽签手续费')->editable();


            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $this->filter_user($filter);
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
        return Form::make(new ShopSystemConfigModel(), function (Form $form) {
            $form->text('resell_free', "转售手续费")->required();
            $form->text('trade_free', "二级市场交易手续费")->required();
            $form->text('official_free', "项目首发手续费")->required();
            $form->text('trust_free', "委托交易手续费")->required();
            $form->text('bidding_free', "竞价交易手续费")->required();
            $form->text('series_number', "店铺默认系列数量")->required();
            $form->text('want_free', "求购交易手续费")->required();
            $form->text('draw_free', "抽签手续费")->required();

            (new PublicController())->public_form($form);
        });
    }


}
