<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\KeFuRefreshTemplate;
use App\Models\KeFuModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class KeFuController extends BaseController
{
    protected $title = "专属客服";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new KeFuModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('name', '名字');
            $grid->column('image', '主图')->image("",100,100);
            $grid->column('status', '状态')->radio(KeFuModel::$statusMap);
            $grid->column('type', '类型')->radio(KeFuModel::$typeMap);
            $grid->column("sort","排序")->editable();
            $grid->model()->orderByDesc("sort")->paginate(10);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name","名字");
                $filter->equal("status","状态")->select(KeFuModel::$statusMap);
                $filter->equal("type","类型")->select(KeFuModel::$typeMap);
            });
            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(KeFuRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new KeFuModel(), function (Form $form) {
            $form->text('name',"名字")->required();
            $form->image('image', "logo图")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(1500)->required();;
            $form->radio('status',"状态")->options(KeFuModel::$statusMap)->default(KeFuModel::STATUS_NO)->required();
            $form->radio('type',"类型")->options(KeFuModel::$typeMap)->default(KeFuModel::TYPE_SHOPPING_KEFU)->required();
            $form->number('sort',"排序")->min(0)->max(99999)->default(0)->required();
            (new PublicController())->public_form($form);


        });
    }
}
