<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\LabelRefreshTemplate;
use App\Models\AdModel;
use App\Models\LabelModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class LabelController extends BaseController
{
    protected $title = "标签";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new LabelModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('name', '名字');
            $grid->column('image', '图片')->image('', 100, 100);
            $grid->column('status', '状态')->select(LabelModel::$statusMap);
            $grid->column("sort", "排序")->editable();

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableViewButton();
            $grid->disableDeleteButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "名字");
                $filter->equal("status", "状态")->select(LabelModel::$statusMap);
            });
            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(LabelRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new LabelModel(), function (Form $form) {
            $form->text('name', "名字")->disable()->required();
            $form->image('image', "主图")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(1500)->required();
            $form->select('status', "状态")->options(AdModel::$statusMap)->default(LabelModel::STATUS_YES)->required();
            $form->number('sort', "排序")->default(0)->required();
            (new PublicController())->public_form($form);
        });
    }

    public function all_info()
    {
        $model = new LabelModel();
        return $model->query()
            ->orderByDesc("id")
            ->get(["id", "name as text"])
            ->toArray();
    }
}
