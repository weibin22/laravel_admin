<?php

namespace App\Admin\Controllers;

use App\Models\ShopConsumeConfigModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class ShopConsumeConfigController extends BaseController
{
    protected $title = "消耗";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $prop_info = $public_service->prop_info();

        return Grid::make(new ShopConsumeConfigModel(), function (Grid $grid)use ($prop_info){
            $grid->column('id', 'ID');
            $grid->column('type', '类型')->display(function($val){
                if(!empty(ShopConsumeConfigModel::$typeMap[$val])){
                    return ShopConsumeConfigModel::$typeMap[$val];
                }
                return "-";
            });

            $grid->column('prop_id', '道具信息')->display(function($val)use ($prop_info){
                return $prop_info[$val]['text'];
            });
            $grid->column('number', '消耗数量')->editable();
            $grid->column('rebate', '审核失败返回多少')->editable();
            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("type","类型")->select(ShopConsumeConfigModel::$typeMap);
                $filter->equal("prop_id","道具信息")->select("prop_lst/all_info");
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
        return Form::make(new ShopConsumeConfigModel(), function (Form $form) {

            $form->select('type', "类型")->options(ShopConsumeConfigModel::$typeMap)->required();
            $form->select("prop_id","道具信息")->options("prop_lst/all_info")->required();
            $form->number('number',"消耗数量")->default(1)->min(1)->required();
            $form->number('rebate',"审核失败返回多少")->default(100)->required();

            (new PublicController())->public_form($form);
        });
    }

}
