<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\SystemConfigRefreshTemplate;
use App\Models\ConfigModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class ConfigController extends BaseController
{
    protected $title = "系统配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new ConfigModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('name', 'key');
            $grid->column('value', '值');
            $grid->column('info', '描述');

            $grid->model()->orderBy("id","desc");
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("name","key值");
            });
            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(SystemConfigRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new ConfigModel(), function (Form $form) {
            $form->text("name","key");
            $form->textarea("value","值");
            $form->text("info","描述");
            (new PublicController())->public_form($form);
        });
    }
}
