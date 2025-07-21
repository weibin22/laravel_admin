<?php

namespace App\Admin\Controllers;


use App\Models\RuleModel;
use App\Models\StockLimitConfigModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class StockLimitConfigController extends BaseController
{
    protected $title = "限购";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new StockLimitConfigModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('key', 'key值');
            $grid->column('number', '操作数量')->editable();
            $grid->column('type', '类型')->display(function ($val) {
                return StockLimitConfigModel::$typeMap[$val];
            });
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("key", "key值");
                $filter->equal("type", "类型")->select(StockLimitConfigModel::$typeMap);
                $this->filter_user($filter);
            });
        });
    }

    protected function form()
    {
        return Form::make(new RuleModel(), function (Form $form) {
            $form->number("number","数量")->required();

            (new PublicController())->public_form($form);


        });
    }
}
