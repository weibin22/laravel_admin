<?php

namespace App\Admin\Controllers;

use App\Models\OrderModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class OrderController extends BaseController
{
    protected $title = "订单";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new OrderModel(), function (Grid $grid) {

            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('order_no', '订单号');
            $grid->column('other_id', '商品ID');
            $grid->column('other_type', '商品类型')->display(function ($val) {
                return OrderModel::$otherTypeMap[$val];
            });
            $grid->column('other_name', '商品名称');
            $grid->column('other_image', '商品图片')->image('', 100, 100);

            $grid->column("status", "订单状态")->display(function ($val) {
                if($val == OrderModel::STATUS_ZERO){
                    return "<strong style='color:black;'>".OrderModel::$statusMap[$val]."</strong>";
                }elseif($val == OrderModel::STATUS_ONE){
                    return "<strong style='color:green;'>" . OrderModel::$statusMap[$val] . "</strong>";
                } elseif ($val == OrderModel::STATUS_TWO) {
                    return "<strong style='color:blue;'>" . OrderModel::$statusMap[$val] . "</strong>";
                } elseif ($val == OrderModel::STATUS_REFUND) {
                    return "<strong style='color:red;'>" . OrderModel::$statusMap[$val] . "</strong>";
                }
                return OrderModel::$statusMap[$val];
            });
            $grid->column("pay_status", "支付状态")->display(function ($val) {
                return OrderModel::$payStatusMap[$val];
            });
            $grid->column('money', '订单总金额');
            $grid->column('price', '单价');
            $grid->column("buy_number", "订单数量");
            $grid->column("shopping_id", "商城的ID");
            $grid->column("expire_time", "订单失效期");
            $grid->column("close_time", "订单关闭时间");

            $grid->column("v12", "汇付信息")->expand(function () {
                $data[] = [
                    $this->pay_time,
                    $this->order_date,
                    $this->fee_amt,
                    $this->platform_seq_id,
                    $this->pay_type
                ];
                return new Table(['支付成功时间','汇付请求时间','汇付手续费','汇付平台交易唯一标识号','支付类型'], $data);
            });

            $grid->column("created_at", "创建时间");
            $grid->model()->orderBy("id", "desc")->paginate(5);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("order_no", "订单号");
                $filter->equal("other_id", "商品ID");
                $filter->like("other_name", "商品名字");
                $filter->equal("status", "订单状态")->select(OrderModel::$statusMap);
                $filter->equal("shopping_type", "物品类型")->select(OrderModel::$otherTypeMap);
                $filter->equal("shopping_id", "商城ID");
                $filter->equal("pay_type", "支付类型")->select(OrderModel::$payTypeMap);
                $filter->equal("platform_seq_id", "汇付平台交易唯一标识号");
                $filter->whereBetween("pay_time", function ($q) {
                    $start = $this->input['start'] ?? null;
                    $end = $this->input['end'] ?? null;

                    if ($start !== null) {
                        $q->where("pay_time", ">=", strtotime($start));
                    }
                    if ($end !== null) {
                        $q->where("pay_time", "<=", strtotime($end));
                    }
                },"支付时间")->datetime();
               $this->filter_user($filter);
            });
        });
    }

}
