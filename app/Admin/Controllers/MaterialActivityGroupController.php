<?php

namespace App\Admin\Controllers;

use App\Admin\Modals\MaterialActivityGroupConfig;
use App\Models\MaterialActivityGroupModel;
use Dcat\Admin\Grid;

class MaterialActivityGroupController extends BaseController
{
    protected $title = "合分置缤配置组";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new MaterialActivityGroupModel(), function (Grid $grid){
            $grid->column('v123', '查看配置')->modal(function($modal){
                $modal->title("配置");
                // 自定义图标
                $modal->icon('fa-align-justify');

                // 允许在闭包内返回异步加载类的实例
                return MaterialActivityGroupConfig::make(['activity_id' => $this->activity_id]);
            });
            $grid->column('id', 'ID');
            $grid->column('activity_id', '活动ID');
            $grid->column('type', '类型')->display(function ($value){
                return MaterialActivityGroupModel::$typeMap[$value];
            });
            $grid->column('number_total', '总奖品数量');
            $grid->column('number_consume', '已发送数量');
            $grid->column('created_at', '创建时间');
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("activity_id","活动ID");
                $filter->equal("type","类型")->select(MaterialActivityGroupModel::$typeMap);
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
