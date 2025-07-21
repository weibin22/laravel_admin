<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\AdTypeRefreshTemplate;
use App\Models\AdTypeModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class AdTypeController extends BaseController
{
    protected $title = "公告类型";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new AdTypeModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('title', '标题')->editable();
            $grid->column('image', '图片')->image("",100,100);
            $grid->column('sort', '排序')->editable();
            $grid->column('status', '状态')->radio(AdTypeModel::$statusMap);

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableDeleteButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("title", "标题");
                $filter->equal("status", "状态")->select(AdTypeModel::$statusMap);
            });

            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(AdTypeRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new AdTypeModel(), function (Form $form) {
            $form->text('title', "标题")->required();
            $form->image('image', "道具主图")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(1500)->required();
            $form->number('sort', "排序")->required();
            $form->radio('status', "状态")->options(AdTypeModel::$statusMap)->default(AdTypeModel::STATUS_NO)->required();
            (new PublicController())->public_form($form);
        });
    }

    /**
     * @Notes:获取全部分类
     * @Interface all_info
     * @return array
     * @author: yxn
     * @Time: 2024/10/9   12:23
     */
    public function all_info()
    {
        $model = new AdTypeModel();
        $data = $model
            ->query()
            ->orderByDesc("sort")
            ->get([
                "id",
                "title as text"
            ])
            ->toArray();
        return $data;
    }
}
