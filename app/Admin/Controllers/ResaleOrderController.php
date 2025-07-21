<?php

namespace App\Admin\Controllers;

use App\Models\ResaleOrderModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class ResaleOrderController extends BaseController
{
    protected $title = "转售订单";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new ResaleOrderModel(), function (Grid $grid) {
            $grid->column('ids', 'IDS');

            $grid->column("v1", "订单号")->expand(function () {
                $data[] = [
                    $this->user_order_no,
                    $this->pay_user_order_no
                ];
                return new Table(['转售者订单号','购买者订单号'], $data);
            });
            $grid->column('user_id', '出售者用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('pay_user_id', '购买者用户信息')->display(function ($val) {
                    return (new PublicService())->get_user_info($val);
            });
            $grid->column('other_name', '关联商品名称');
            $grid->column('other_image', '关联商品图片')->image('', 100, 100);
            $grid->column('other_user_id', '用户藏品表ID')->help("道具和盲盒没有此字段");
            $grid->column('ref', '编号')->help("道具和盲盒没有此字段");
            $grid->column('other_id', '关联ID');
            $grid->column('other_type', '关联类型')->display(function ($val) {
                return ResaleOrderModel::$otherTypeMap[$val];
            });

            $grid->column('money', '单价');
            $grid->column('price', '总价');
            $grid->column('number', '购买数量');
            $grid->column("status", "订单状态")->display(function ($val) {
                return ResaleOrderModel::$statusMap[$val];
            });
            $grid->column("expire_time", "支付失效时间");
            $grid->column("v2", "汇付信息")->expand(function () {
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
                $filter->like("other_name", "商品名称信息");
                $filter->like("user_order_no", "转售者订单号");
                $filter->like("pay_user_order_no", "购买者订单号");
                $filter->like("platform_seq_id", "汇付平台交易唯一标识号");
                $filter->equal("status", "订单状态")->select(ResaleOrderModel::$statusMap);
                $filter->whereBetween("pay_time", function ($q) {
                    $start = $this->input['start'] ?? null;
                    $end = $this->input['end'] ?? null;

                    if ($start !== null) {
                        $q->where("pay_time", ">=", strtotime($start));
                    }
                    if ($end !== null) {
                        $q->where("pay_time", "<=", strtotime($end));
                    }
                },"支付成功时间")->datetime();
                $this->filter_user($filter);
                $filter->where("pay_phone", function ($query) {
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone", "=", $mobile)
                        ->value("user_id");
                    $query->where('pay_user_id', '=', $user_id);
                }, '支付者用户手机号');
                $filter->where("pay_account", function ($query) {
                    $account = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("account", "=", $account)
                        ->value("user_id");
                    $query->where('pay_user_id', '=', $user_id);
                }, '支付者用户账号');
            });
        });
    }

}
