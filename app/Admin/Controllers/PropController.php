<?php

namespace App\Admin\Controllers;

use App\Models\LabelModel;
use App\Models\PropModel;
use App\Models\PropUserModel;
use App\Models\ShopWithdrawModel;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Widgets\Table;

class PropController extends AdminController
{
    protected $title = "道具";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new PropModel(), function (Grid $grid) {
            $grid->column('v3123', "操作")->display(function () {
                $string = "<button class='btn btn-info look' data-id='" . $this->id . "'>查看持仓</button>&nbsp;";
                return $string;
            });
            $grid->column('id', 'ID');
            $grid->column('name', '道具名字')->editable();
            $grid->column('image', '道具图片')->image("", 100, 100);
            $grid->column('use', '用途')->radio(PropModel::$useMap);
            $grid->column("sort", "排序")->editable();

            $grid->column("v1", "二级信息")->expand(function () {
                $data[] = [
                    PropModel::$isTradeStatusMap[$this->is_trade_status],
                    $this->money_up,
                    $this->money_down,
                    $this->number_up,
                    $this->number_down,
                ];
                return new Table(["状态", '金额上限', '金额下限', '数量上限', '数量下限'], $data);
            });
            $grid->column("v2", "转增信息")->expand(function () {
                $data[] = [
                    PropModel::$isTransferStatusMap[$this->is_transfer_status],
                    $this->transfer_number_up,
                    $this->transfer_number_down
                ];
                return new Table(["状态", '数量上限', '数量下限'], $data);
            });
            $grid->column("v3", "转售信息")->expand(function () {
                $data[] = [
                    PropModel::$isResellStatusMap[$this->is_resell_status],
                    $this->resell_money_up,
                    $this->resell_money_down,
                    $this->resell_number_up,
                    $this->resell_number_down,
                ];
                return new Table(["状态", '金额上限', '金额下限', '数量上限', '数量下限'], $data);
            });
            $grid->column("v4", "求购信息")->expand(function () {
                $data[] = [
                    PropModel::$isWantStatusMap[$this->is_want_status],
                    $this->want_money_up,
                    $this->want_money_down,
                    $this->want_number_up,
                    $this->want_number_down,
                ];
                return new Table(["状态", '金额上限', '金额下限', '数量上限', '数量下限'], $data);
            });
            $grid->column("v123", "总持仓")->display(function ($val) {
                return (new PropUserModel())
                    ->query()
                    ->where("prop_id", "=", $this->id)
                    ->sum("number");
            });

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableDeleteButton();
            $grid->disableViewButton();
            $this->script = <<<EOT
//提现
$('.look').unbind('click').click(function() {
          var id = $(this).data('id');
           window.location.href="/admin/prop_user_chicang_lst?prop_id="+id;
});

EOT;
            Admin::script($this->script);
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "名字");
                $filter->equal("use", "用途")->select(PropModel::$useMap);
                $filter->equal("is_trade_status", "二级交易信息")->select(PropModel::$isTradeStatusMap);
                $filter->equal("is_integer_status", "是否为整数")->select(PropModel::$isIntegerStatusMap);
                $filter->equal("is_transfer_status", "是否转增")->select(PropModel::$isTransferStatusMap);
                $filter->equal("is_resell_status", "是否转售")->select(PropModel::$isResellStatusMap);
                $filter->equal("is_want_status", "是否求购")->select(PropModel::$isWantStatusMap);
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
        return Form::make(new PropModel(), function (Form $form) {

            $form->tab('基础信息', function (Form $form) {

                $form->text('name', "道具名字")->required();
                $form->image('image', "道具主图")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(5000)->required();
                $form->select('use', "用途")->options(PropModel::$useMap)->default(PropModel::USE_ZERO)->required();
                $form->number('sort', "排序")->default(0)->max(999999)->min(1)->required();
                $form->select('is_integer_status', "是否整数")->options(PropModel::$isIntegerStatusMap)->default(PropModel::IS_INTEGER_STATUS_NO)->required();
                $form->editor('remark', "描述")->imageUrl('public_lst/upload_info')->required();

            })->tab('二级信息', function (Form $form) {

                $form->select('is_trade_status', "是否可以二级交易")->options(PropModel::$isTradeStatusMap)->default(PropModel::IS_TRADE_STATUS_NO)->required();
                $form->decimal('money_up', "最高挂售金额")->default(0)->required();
                $form->decimal('money_down', "最低挂售金额")->default(0)->required();
                $form->number('number_up', "最高挂售数量")->default(0)->max(999999)->min(1)->required();
                $form->number('number_down', "最低挂售数量")->default(0)->max(999999)->min(1)->required();
            })->tab('转增信息', function (Form $form) {

                $form->select('is_transfer_status', "状态")->options(PropModel::$isTransferStatusMap)->default(PropModel::IS_TRANSFER_STATUS_NO)->required();
                $form->number('transfer_number_up', "最高转增数量")->default(0)->max(999999)->min(1)->required();
                $form->number('transfer_number_down', "最低转增数量")->default(0)->max(999999)->min(1)->required();

            })->tab('转售信息', function (Form $form) {

                $form->select('is_resell_status', "状态")->options(PropModel::$isResellStatusMap)->default(PropModel::IS_RESELL_STATUS_NO)->required();
                $form->number('resell_money_up', "金额上限")->min(0)->max(9999999)->default(0)->required();
                $form->number('resell_money_down', "金额下限")->min(0)->max(9999999)->default(0)->required();
                $form->number('resell_number_up', "数量上限")->default(0)->max(999999)->min(1)->required();
                $form->number('resell_number_down', "数量下限")->default(0)->max(999999)->min(1)->required();

            })->tab('求购信息', function (Form $form) {

                $form->select('is_want_status', "状态")->options(PropModel::$isWantStatusMap)->default(PropModel::IS_WANT_STATUS_NO)->required();
                $form->number('want_money_up', "金额上限")->min(0)->max(9999999)->default(0)->required();
                $form->number('want_money_down', "金额下限")->min(0)->max(9999999)->default(0)->required();
                $form->number('want_number_up', "数量上限")->default(0)->max(999999)->min(1)->required();
                $form->number('want_number_down', "数量下限")->default(0)->max(999999)->min(1)->required();

            });


            (new PublicController())->public_form($form);
        });
    }


    public function all_info()
    {
        $model = new PropModel();
        return $model->query()
            ->orderByDesc("id")
            ->get(["id", "name as text"])
            ->toArray();
    }
}
