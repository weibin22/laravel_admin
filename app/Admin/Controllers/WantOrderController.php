<?php

namespace App\Admin\Controllers;

use App\Admin\Modals\WantOrder;
use App\Models\WantOrderModel;
use App\Services\PublicService;
use Dcat\Admin\Admin;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class WantOrderController extends BaseController
{
    protected $title = "求购订单";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        return Grid::make(new WantOrderModel(), function (Grid $grid) use ($public_service) {
            $grid->column('v52', "查看供给者")->display(function () {
                return "<button class='btn btn-danger view-info' data-id='" . $this->order_no . "'>查看</button>&nbsp;";
            });
            $grid->column('ids', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val)use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('order_no', '订单号');
            $grid->column('number', '求购数量');
            $grid->column('stock', '剩余数量');
            $grid->column('other_type', '求购类型')->display(function($val){
                return WantOrderModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '求购ID');
            $grid->column('other_name', '求购名字');
            $grid->column('other_image', '求购图片');
            $grid->column('price', '总价');
            $grid->column('money', '单价');
            $grid->column('status', '状态')->display(function ($val) {
                return WantOrderModel::$statusMap[$val];
            });
            $grid->column('close_time', '订单关闭时间');
            $grid->column("v12", "汇付信息")->expand(function () {
                $data[] = [
                    $this->pay_time,
                    $this->success_time,
                    $this->order_date,
                    $this->fee_amt,
                    $this->platform_seq_id,
                    $this->pay_type
                ];
                return new Table(['支付成功时间','完成支付时间','汇付请求时间','汇付手续费','汇付平台交易唯一标识号','支付类型'], $data);
            });
            $grid->column("v13","退款信息")->expand(function () {
                $data[] = [
                    $this->refund_order_no,
                    $this->refund_price,
                    $this->refund_fee_amt
                ];
                return new Table(['退款订单号','退款金额','退款手续费'], $data);
            });
            $grid->column('created_at', '创建时间');


            $grid->scrollbarX();
            $grid->model()->orderByDesc("ids")->paginate(5);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();
            $this->script = <<<EOT
$('.view-info').unbind('click').click(function() {
            var id = $(this).data('id');
            window.location.href = "/admin/want_info_lst?order_order_no="+id;
});

EOT;
            Admin::script($this->script);
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("other_name", "求购商品名字");
                $filter->like("order_no", "订单号");
                $filter->equal("other_type", "求购类型")->select(WantOrderModel::$otherTypeMap);
                $filter->equal("status", "状态")->select(WantOrderModel::$statusMap);
                $filter->equal("platform_seq_id", "三方支付订单号");
                $this->filter_user($filter);

            });
        });
    }

}
