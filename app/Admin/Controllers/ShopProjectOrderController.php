<?php

namespace App\Admin\Controllers;


use App\Models\AdModel;
use App\Models\ShopProjectOrderModel;
use App\Models\UserModel;
use App\Services\CurlClass;
use App\Services\PublicService;
use App\Services\UrlsClass;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ShopProjectOrderController extends BaseController
{
    protected $title = "项目订单";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $shop_info = $public_service->shop_info();
        return Grid::make(new ShopProjectOrderModel(), function (Grid $grid) use ($shop_info, $public_service) {
            $grid->column('id', 'ID');
            $grid->column('project_id', '项目ID');
            $grid->column('shop_id', '商品信息')->display(function ($val) use ($shop_info) {
                if (!empty($shop_info[$val])) {
                    return $shop_info[$val]['text'];
                }
                return "-";
            });
            $grid->column('user_id', '用户信息')->display(function ($val) use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column("type", "类型")->display(function ($val) {
                return ShopProjectOrderModel::$typeMap[$val];
            });
            $grid->column('order_no', '订单号');
            $grid->column('money', '单价');
            $grid->column('price', '总价');
            $grid->column('real_price', '实际收益');
            $grid->column('number', '订单数量');

            $grid->column('name', '项目名称');
            $grid->column('image', '项目图片')->image('', 100, 100);
            $grid->column('picture_id', '数字藏品ID');

            $grid->column("status", "状态")->display(function ($val) {
                return ShopProjectOrderModel::$statusMap[$val];
            });

            $grid->column("v22", "汇付信息")->expand(function () {
                $data[] = [
                    $this->pay_time,
                    $this->order_date,
                    $this->fee_amt,
                    $this->platform_seq_id,
                    $this->pay_type
                ];
                return new Table(['支付成功时间', '汇付请求时间', '汇付手续费', '汇付平台交易唯一标识号', '支付类型'], $data);
            });

            $grid->column("is_fake_status", "是否虚假订单")->display(function ($val) {
                if ($val == ShopProjectOrderModel::IS_FAKE_STATUS_YES) {
                    return "<strong style='color:red'>" . ShopProjectOrderModel::$isFakeStatusMap[$val] . "</strong>";
                } else {
                    return "<strong style='color:blue'>" . ShopProjectOrderModel::$isFakeStatusMap[$val] . "</strong>";
                }

            });
            $grid->column("created_at", "创建时间");
            $grid->model()->orderBy("id", "desc")->paginate(5);

            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("project_id", "项目ID");
                $filter->like("name", "数字藏品信息");
                $filter->like("order_no", "订单号");
                $filter->equal("picture_id", "数字藏品信息")->select("picture_lst/picture_info");
                $filter->equal("status", "订单状态")->select(ShopProjectOrderModel::$statusMap);
                $filter->equal("type", "类型")->select(ShopProjectOrderModel::$typeMap);
                $filter->equal("is_fake_status", "是否虚假挂单")->select(ShopProjectOrderModel::$isFakeStatusMap);
                $filter->whereBetween("pay_time", function ($q) {
                    $start = $this->input['start'] ?? null;
                    $end = $this->input['end'] ?? null;

                    if ($start !== null) {
                        $q->where("pay_time", ">=", strtotime($start));
                    }
                    if ($end !== null) {
                        $q->where("pay_time", "<=", strtotime($end));
                    }
                }, "支付时间")->datetime();
                $this->filter_user($filter);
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
        return Form::make(new ShopProjectOrderModel(), function (Form $form) {
            $form->saving(function (Form $form) {

                if ($form->number > 500) {
                    return $form->response()->error("单次最多500笔。");
                }

                $url = UrlsClass::$admin_refresh_handle;
                $code = (new CurlClass())->curl($url, [
                    "shop_id" => $form->shop_id,
                    "project_id" => $form->project_id,
                    "number" => $form->number,
                    "pwd" => "aCLeDC2i9pXv9p",
                    "type" => 'add_fake_project_order',
                    "tiaoshi" => 'ys9qww8h'
                ]);
                if($code == 301){
                    return $this->response()->error("data为空。");
                }
                return $this->response()->success("新增成功。")->refresh();
            });
            $form->select('shop_id', "店铺信息")->options("shop_lst/all_info")->load("project_id", 'shop_project_lst/all_info');
            $form->select('project_id', "项目信息")->required();
            $form->number("number", "空投订单数量")->min(1)->default(1)->max(500)->required();


            (new PublicController())->public_form($form);
        });
    }

}
