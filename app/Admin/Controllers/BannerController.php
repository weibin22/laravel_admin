<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\BannerRefreshTemplate;
use App\Models\BannerModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class BannerController extends BaseController
{
    protected $title = "Banner";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new BannerModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('image', '主图')->image("",100,100);
            $grid->column('sort', '排序')->editable();
            $grid->column('link', '跳转链接地址')->editable();
            $grid->column('status', '状态')->radio(BannerModel::$statusMap);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableDeleteButton();
            $grid->model()->orderByDesc("status")->orderByDesc("sort")->paginate(10);
            $grid->scrollbarX();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("title","标题");
                $filter->equal("status","状态")->select(BannerModel::$statusMap);
            });

            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(BannerRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new BannerModel(), function (Form $form) {
            $form->image('image', "主图")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(1500)->required();
            $form->text("link","跳转链接");
            $form->number("sort","排序")->default(0)->required();
            $form->radio('status',"状态")->options(BannerModel::$statusMap)->default(BannerModel::STATUS_NO)->required();
            (new PublicController())->public_form($form);
        });
    }
}
