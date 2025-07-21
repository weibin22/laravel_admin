<?php

namespace App\Admin\Controllers;

use App\Models\AdModel;
use App\Models\OpenPageModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class OpenPageController extends BaseController
{
    protected $title = "首页开平";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new OpenPageModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('image', '图片')->image("",100,100);
            $grid->column('status', '公告状态')->radio(OpenPageModel::$statusMap);
            $grid->column('remark', '描述');
            $grid->column('start_time', '开始时间')->display(function ($val){
                return date("Y-m-d H:i:s",$val);
            });
            $grid->column('end_time', '结束时间')->display(function ($val){
                return date("Y-m-d H:i:s",$val);
            });

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("remark", "描述");
                $filter->equal("status", "状态")->select(OpenPageModel::$statusMap);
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
        return Form::make(new OpenPageModel(), function (Form $form) {

            $form->image("image", "图片")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(1500)->required();
            $form->radio('status', "状态")->options(OpenPageModel::$statusMap)->default(OpenPageModel::STATUS_YES)->required();

            $form->textarea("remark", "描述")->required();
            $form->datetime("start_time", "开始时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->required();
            $form->datetime("end_time", "结束时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->required();


            (new PublicController())->public_form($form);
        });
    }

}
