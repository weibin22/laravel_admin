<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\RuleRefreshTemplate;
use App\Models\RuleModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class RuleController extends BaseController
{
    protected $title = "规则";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new RuleModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('type', '唯一标识')->editable();
            $grid->column('title', '标题')->editable();
            $grid->column('status', '状态')->radio(RuleModel::$statusMap);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("type","唯一标识");
                $filter->like("title","标题");
                $filter->equal("status","状态")->select(RuleModel::$statusMap);
            });
            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(RuleRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new RuleModel(), function (Form $form) {
            $form->text("type","唯一标识")->required();
            $form->text("title","标题")->required();
            $form->radio('status',"状态")->options(RuleModel::$statusMap)->default(RuleModel::STATUS_ONE)->required();
            $form->editor('content',"内容")->imageUrl('public_lst/upload_info')->imageDirectory("rule")->required();
            (new PublicController())->public_form($form);


        });
    }
}
