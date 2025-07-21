<?php

namespace App\Admin\Controllers;

use App\Models\PfpModel;
use App\Models\PfpUserModel;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;

class PfpController extends AdminController
{
    protected $title = "pfp";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new PfpModel(), function (Grid $grid){
            $grid->column('v5', "操作")->display(function () {
                    $count = (new PfpUserModel())
                        ->query()
                        ->where("pfp_id","=",$this->id)
                        ->count();
                    if(empty($count)){
                        return "<button class='btn btn-danger refresh' data-id='" . $this->id . "'>重置编号</button>&nbsp;";
                    }else{
                        return "";
                    }


            });
            $grid->column('id', 'ID');
            $grid->column('name', '名字');
            $grid->column('image', '主图')->image("", 100, 100);
            $grid->column('is_trade_status', '是否开放二级')->select(PfpModel::$isTradeStatusMap);
            $grid->column('money_up', '挂售金额上限')->editable();
            $grid->column('money_down', '挂售金额下限')->editable();
            $grid->column('sort', '排序')->editable();
            $grid->column('number', '总编号数量');

            $grid->model()->orderByDesc("id")->paginate(5);

            $this->script = <<<EOT
$('.refresh').unbind('click').click(function() {
            var id = $(this).data('id');
            Dcat.swal.fire({
                title: "确定要进行重置编号吗？",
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
                        data:{id:id,type:'pfp'},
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

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableDeleteButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "名字");
                $filter->equal("is_trade_status", "是否开放二级")->select(PfpModel::$isTradeStatusMap);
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
        return Form::make(new PfpModel(), function (Form $form) {
            $form->text('name', "名字")->required();
            $form->image('image', "主图")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(1500)->required();
            $form->number('money_up', "挂售金额上限")->default(0)->required();
            $form->number('money_down', "挂售金额下限")->default(0)->required();
            $form->number('sort', "排序")->default(0)->required();
            $form->number('number', "总编号数量")->default(1)->required();
            $form->select('is_trade_status', "是否开放二级")->options(PfpModel::$isTradeStatusMap)->default(PfpModel::IS_TRADE_STATUS_NO)->required();
            $form->editor('remark', "内容")->imageUrl('public_lst/upload_info')->imageDirectory("pfp/content")->required();
            (new PublicController())->public_form($form);
        });
    }
}
