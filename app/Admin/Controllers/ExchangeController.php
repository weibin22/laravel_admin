<?php

namespace App\Admin\Controllers;

use App\Models\BoxModel;
use App\Models\ExchangeModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use App\Models\ShopProjectModel;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class ExchangeController extends BaseController
{
    protected $title = "配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new ExchangeModel(), function (Grid $grid){
            $grid->column('v1', "操作")->display(function () {
                return "<button class='btn btn-danger refresh' data-id='" . $this->id . "'>重置库存</button>&nbsp;";
            });
            $grid->column('id', 'ID');
            $grid->column('type', '活动类型')->display(function($val){
                return ExchangeModel::$typeMap[$val];
            });
            $grid->column('other_type', '获得类型')->display(function ($val) {
                return ExchangeModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '获得ID');
            $grid->column('other_name', '获得名字');
            $grid->column('other_image', '获得图片')->image("",100,100);
            $grid->column('other_number', '获得数量');
            $grid->column('stock', '真实库存');
            $grid->column('all_stock', '展示库存');
            $grid->column('limit', '单人限制次数');
            $grid->column('start_at', '开始时间')->display(function ($val) {
                return $val?date("Y-m-d H:i:s", $val):"";
            });
            $grid->column('end_at', '结束时间')->display(function ($val) {
                return $val?date("Y-m-d H:i:s", $val):"";
            });

            $grid->column('consume_type', '消耗类型')->display(function ($val) {
                return ExchangeModel::$otherTypeMap[$val];
            });
            $grid->column('consume_id', '消耗ID');
            $grid->column('consume_number', '消耗数量');
            $grid->column('consume_name', '消耗名字');
            $grid->column('consume_image', '消耗图片')->image("",100,100);

            $grid->column('sort', '排序')->editable();
            $grid->column('status', '状态')->radio(ExchangeModel::$statusMap);

            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableDeleteButton();
            $grid->disableViewButton();

            $this->script = <<<EOT
$('.refresh').unbind('click').click(function() {
            var id = $(this).data('id');
            Dcat.swal.fire({
                title: "确定要进行重置库存数量吗？",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "确认",
                showLoaderOnConfirm: true,
                cancelButtonText: "取消",
                preConfirm: function() {
                   $.ajax({
                        method: 'post',
                        url: '/admin/public_lst/admin_url_handle',
                        data:{id:id,type:'exchange'},
                        success: function (data) {

                            if(data.code == 200){
                                Dcat.swal.fire('SUCCESS',data.msg,'success');
                                location.href = location.href;
                            }else{
                               Dcat.swal.fire({
                                        title: data.msg,
                                        type: "warning"
                                });
                            }
                        }
                    });
                }
            });
});

EOT;
            Admin::script($this->script);

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("other_name", "获得名字");
                $filter->like("consume_name", "消耗名字");
                $filter->equal("type", "活动类型")->select(ExchangeModel::$typeMap);
                $filter->equal("status", "状态")->select(ExchangeModel::$statusMap);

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
        return Form::make(new ExchangeModel(), function (Form $form) {
            $form->saving(function (Form $form) {

                if($form->isCreating()){
                    $picture_info = (new PictureModel())
                        ->query()
                        ->get(['id', 'name', 'image'])
                        ->toArray();
                    $picture_info = array_column($picture_info, null, 'id');

                    $prop_info = (new PropModel())
                        ->query()
                        ->get(['id', 'name', 'image'])
                        ->toArray();
                    $prop_info = array_column($prop_info, null, 'id');

                    $box_info = (new BoxModel())
                        ->query()
                        ->get(['id', 'name', 'image'])
                        ->toArray();
                    $box_info = array_column($box_info, null, 'id');

                    $shop_project_info = (new ShopProjectModel())
                        ->query()
                        ->get(['id', 'name', 'image'])
                        ->toArray();
                    $shop_project_info = array_column($shop_project_info, null, 'id');

                    if ($form->other_type == ExchangeModel::OTHER_TYPE_PICTURE) {
                        $form->other_name = $picture_info[$form->other_id]['name'];
                        $form->other_image = $picture_info[$form->other_id]['image'];
                    } elseif ($form->other_type == ExchangeModel::OTHER_TYPE_PROP) {
                        $form->other_name = $prop_info[$form->other_id]['name'];
                        $form->other_image = $prop_info[$form->other_id]['image'];
                    } elseif ($form->other_type == ExchangeModel::OTHER_TYPE_BOX) {
                        $form->other_name = $box_info[$form->other_id]['name'];
                        $form->other_image = $box_info[$form->other_id]['image'];
                    } elseif ($form->other_type == ExchangeModel::OTHER_TYPE_PROJECT) {
                        $form->other_name = $shop_project_info[$form->other_id]['name'];
                        $form->other_image = $shop_project_info[$form->other_id]['image'];
                    } else {
                        return $form->response()->error("获得类型错误。");
                    }
                    $form->created_at = time();

                    if($form->consume_type == ExchangeModel::OTHER_TYPE_PICTURE){
                        $form->consume_name = $picture_info[$form->consume_id]['name'];
                        $form->consume_image = $picture_info[$form->consume_id]['image'];
                    }elseif($form->consume_type == ExchangeModel::OTHER_TYPE_PROP){
                        $form->consume_name = $prop_info[$form->consume_id]['name'];
                        $form->consume_image = $prop_info[$form->consume_id]['image'];
                    }else{
                        return $form->response()->error("消耗类型错误。");
                    }
                }

            });

            $form->select('type', "兑换类型")->options(ExchangeModel::$typeMap)->default(ExchangeModel::TYPE_ONE)->required();
            $form->select('other_type', "获得类型")->options(ExchangeModel::$otherTypeMap)->load("other_id", "public_lst/good_other_info")->required();
            $form->select('other_id', "获得ID")->required();
            $form->number('other_number', "获得数量")->default(1)->required();
            $form->number('stock', "真实库存")->default(1)->required();
            $form->number('all_stock', "展示总库存")->default(1)->required();
            $form->number('limit', "单人限制兑换次数")->default(1)->required();
            $form->number('sort', "排序")->default(1)->required();
            $form->radio('status', "状态")->options(ExchangeModel::$statusMap)->default(ExchangeModel::STATUS_YES)->required();
            $form->datetime('start_at', "开始时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->help("结束时间")->required();
            $form->datetime('end_at_at', "结束时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->help("结束时间")->required();

            $form->select('consume_type', "消耗类型")->options(ExchangeModel::$otherTypeMap)->load("consume_id", "public_lst/good_other_info")->required();
            $form->select('consume_id', "消耗ID")->required();
            $form->number('consume_number', "消耗数量")->default(1)->required();

            $form->hidden("other_name", "获得名称");
            $form->hidden("other_image", "获得名称");
            $form->hidden("consume_name", "获得名称");
            $form->hidden("consume_image", "获得名称");
            $form->hidden("created_at");
            (new PublicController())->public_form($form);
        });
    }

}
