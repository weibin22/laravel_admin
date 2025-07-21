<?php

namespace App\Admin\Controllers;

use App\Models\TradeOrderModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class TradeOrderController extends BaseController
{
    protected $title = "二级市场订单";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        return Grid::make(new TradeOrderModel(), function (Grid $grid)use ($public_service) {
            $grid->column("id", "ID");
            $grid->column('pay_user_id', '用户信息')->display(function ($val)use ($public_service) {
               return $public_service->get_user_info($val);
            });
            $grid->column("order_no", "订单号");
            $grid->column("other_id", "商品ID");
            $grid->column("other_type", "类型")->display(function ($val) {
                return TradeOrderModel::$otherTypeMap[$val];
            });
            $grid->column("other_name", "商品名字");
            $grid->column("other_image", "商品图片")->image("", 100, 100);
            $grid->column("money", "单价");
            $grid->column("price", "总价格");
            $grid->column("number", "购买总数量");
            $grid->column("status", "订单状态")->display(function ($val) {
                return TradeOrderModel::$statusMap[$val];
            });
            $grid->column("pay_status", "订单支付")->display(function ($val) {
                return TradeOrderModel::$payStatusMap[$val];
            });


            $grid->column("v5", "订单信息")->expand(function () {
                //[{"ref": 34, "name": "测试002", "image": "/index/header/20250430/f9af92b1ccbe60aed17a867e641d429a_XX 藏品公告 (2).png", "money": 1, "price": 1, "number": 1, "shop_id": 15, "user_id": "628135075ec9da147824f27679b6c9ff", "order_no": "4200032025050611150072681967", "other_id": 19389, "trade_id": "116835ZV37HVGK00042", "created_at": 1746501300, "other_type": 1, "trade_other_id": 48}]
                $trade_lst_info = json_decode($this->trade_json, 1);
                $data[] = [];
                foreach ($trade_lst_info as $val) {
                    $data[] = [$val['user_id'], $val['name'], $val['trade_id'], $val['money'], $val['price']];
                }

                return new Table(['用户编号', '名字', '挂售订单ID', '单价','总价'], $data);
            });

            $grid->column("expire_time", "订单失效时间");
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

            $grid->model()->orderBy("id", "desc");
           /* $titles = ['id' => 'ID', 'other_name' => '名称', 'order_no' => '订单号', 'pay_user_id' => '用户手机号', 'price' => '购买总价格','money' => '单价', 'other_type' => '购买商品类型', 'number' => '商品数量', 'pay_time' => '订单支付时间'];
            $grid->export()->xlsx()->titles($titles)->filename("二级市场订单列表")->rows(function ($rows) {
                $user_ids = [];
                foreach ($rows as $index => &$row) {
                    //处理商品类型
                    $row['type'] = OrderModel::$otherTypeMap[$row['type']];
                    $user_ids[] = $row['pay_user_id'];
                }
                if (!empty($user_ids)) {
                    $user_info = (new UserModel())
                        ->query()
                        ->whereIn("user_id", $user_ids)
                        ->get(["user_id", 'mobile'])
                        ->toArray();
                    $user_info = array_column($user_info, null, 'user_id');
                    foreach ($rows as $index => $row) {
                        $row['pay_user_id'] = substr($user_info[$row['pay_user_id']]['mobile'], 0, 3) . "****" . substr($user_info[$row['pay_user_id']]['mobile'], -4);
                        $row['pay_time'] = date("Y-m-d H:i:s", $row['pay_time']);
                    }
                }
                return $rows;
            });*/

            $grid->scrollbarX();
            $grid->paginate(5);
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();


            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();

                $filter->like("order_no", "订单号");
                $filter->like("name", "商品名字");
                $filter->equal("status", "订单状态")->select(TradeOrderModel::$statusMap);
                $filter->whereBetween("created_at", function ($q) {
                    $start = $this->input['start'] ?? null;
                    $end = $this->input['end'] ?? null;

                    if ($start !== null) {
                        $q->where("created_at", ">=", strtotime($start));
                    }
                    if ($end !== null) {
                        $q->where("created_at", "<=", strtotime($end));
                    }
                }, '创建时间')->datetime();
                $filter->where("phone", function ($query) {
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone", "=", $mobile)
                        ->value("user_id");
                    $query->where('pay_user_id', '=', $user_id);
                }, '用户手机号');
                $filter->where("account", function ($query) {
                    $account = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("account", "=", $account)
                        ->value("user_id");
                    $query->where('pay_user_id', '=', $user_id);
                }, '账号');
            });
        });
    }

}
