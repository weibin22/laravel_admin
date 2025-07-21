<?php

namespace App\Admin\Controllers;

use App\Models\BoxModel;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Database\Eloquent\Model;

class BoxController extends AdminController
{
    protected $title = "盲盒";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new BoxModel(), function (Grid $grid) {
            $grid->column('v5', "操作")->display(function () {
                return "<button class='btn btn-danger refresh' data-id='" . $this->id . "'>重置奖品数量</button>&nbsp;";
            });
            $grid->column('id', 'ID');
            $grid->column('name', '名字');
            $grid->column('image', '主图')->image("", 100, 100);

            $grid->column("is_open_status", "是否开启")->radio(BoxModel::$isOpenStatusMap);


            $grid->column("is_trade_status", "二级状态")->radio(BoxModel::$isTradeStatusMap);
            $grid->column("money_up", "二级价格上限")->editable();
            $grid->column("money_down", "二级价格下限")->editable();
            $grid->column("number_up", "二级数量上限")->editable();
            $grid->column("number_down", "二级数量下限")->editable();

            $grid->column("is_transfer_status", "转增状态")->radio(BoxModel::$isTransferStatusMap);
            $grid->column("transfer_number_up", "转增数量上限")->editable();
            $grid->column("transfer_number_down", "转增数量下限")->editable();

            $grid->column("is_resell_status", "转售状态")->radio(BoxModel::$isResellStatusMap);
            $grid->column("resell_money_up", "转售价格上限")->editable();
            $grid->column("resell_money_down", "转售价格下限")->editable();
            $grid->column("resell_number_up", "转售数量上限")->editable();
            $grid->column("resell_number_down", "转售数量下限")->editable();

            $grid->column("is_want_status", "求购状态")->radio(BoxModel::$isWantStatusMap);
            $grid->column("want_money_up", "求购价格上限")->editable();
            $grid->column("want_money_down", "求购价格下限")->editable();
            $grid->column("want_number_up", "求购数量上限")->editable();
            $grid->column("want_number_down", "求购数量下限")->editable();

            $grid->column("sort", "排序")->editable();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableDeleteButton();
            $this->script = <<<EOT
$('.refresh').unbind('click').click(function() {
            var id = $(this).data('id');
            Dcat.swal.fire({
                title: "确定要进行重置数量吗？",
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
                        data:{id:id,type:'box'},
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
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "名字");
                $filter->equal("is_trade_status", "二级状态")->select(BoxModel::$isTradeStatusMap);
                $filter->equal("is_transfer_status", "转增状态")->select(BoxModel::$isTransferStatusMap);
                $filter->equal("is_resell_status", "转售状态")->select(BoxModel::$isResellStatusMap);
                $filter->equal("is_want_status", "求购状态")->select(BoxModel::$isWantStatusMap);
                $filter->equal("is_open_status", "是否开启")->select(BoxModel::$isOpenStatusMap);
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
        return Form::make(new BoxModel(), function (Form $form) {

            $form->tab("基础信息",function(Form $form){
                $form->text("name", "盲盒名字")->required();
                $form->image('image', "盲盒主图")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(1500)->required();
                $form->number("sort","排序")->min(0)->max(99999999)->default(0)->required();
                $form->radio("is_open_status", "是否开启")->options(BoxModel::$isOpenStatusMap)->default(BoxModel::IS_OPEN_STATUS_NO);

                $form->editor('remark', "描述")->imageUrl('public_lst/upload_info')->required();
            });



            $form->tab("二级挂售",function(Form $form){
                $form->radio("is_trade_status", "二级挂售状态")->options(BoxModel::$isTradeStatusMap)->default(BoxModel::IS_TRADE_STATUS_NO);
                $form->decimal("money_up","二级挂售价格上限")->default(0)->required();
                $form->decimal("money_down","二级挂售价格下限")->default(0)->required();
                $form->number("number_up","二级挂售数量上限")->min(0)->max(99999999)->default(0)->required();
                $form->number("number_down","二级挂售数量下限")->min(0)->max(99999999)->default(0)->required();
            });

            $form->tab("转增",function(Form $form){
                $form->radio("is_transfer_status", "转增状态")->options(BoxModel::$isTransferStatusMap)->default(BoxModel::IS_TRANSFER_STATUS_NO);
                $form->number("transfer_number_up","转增数量上限")->min(0)->max(99999999)->default(0)->required();
                $form->number("transfer_number_down","转增数量下限")->min(0)->max(99999999)->default(0)->required();
            });

            $form->tab("转售",function(Form $form){
                $form->radio("is_resell_status", "转售状态")->options(BoxModel::$isResellStatusMap)->default(BoxModel::IS_RESELL_STATUS_NO);
                $form->decimal("resell_money_up","转售最高价")->default(0)->required();
                $form->decimal("resell_money_down","转售最低价")->default(0)->required();
                $form->number("resell_number_up","转售数量最低")->min(0)->max(99999999)->default(0)->required();
                $form->number("resell_number_down","转售数量最高")->min(0)->max(99999999)->default(0)->required();
            });

            $form->tab("求购",function(Form $form){
                $form->radio("is_want_status", "求购状态")->options(BoxModel::$isWantStatusMap)->default(BoxModel::IS_WANT_STATUS_NO);
                $form->decimal("want_money_up","求购最高价")->default(0)->required();
                $form->decimal("want_money_down","求购最低价")->default(0)->required();
                $form->number("want_number_up","求购数量最低")->min(0)->max(99999999)->default(0)->required();
                $form->number("want_number_down","求购数量最高")->min(0)->max(99999999)->default(0)->required();
            });



            (new PublicController())->public_form($form);
        });
    }

    /**
     * @Notes:全部盲盒列表
     * @Interface box_info
     * @return array
     * @author: yxn
     * @Time: 2024/10/29   11:23
     */
    public function box_info()
    {
        $model = new BoxModel();
        $box_info = $model
            ->query()
            ->orderByDesc("id")
            ->get(["id", "name as text"])
            ->toArray();
        return $box_info;
    }
}
