<?php

namespace App\Admin\Controllers;

use App\Models\CompanyLogModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class CompanyLogController extends BaseController
{
    protected $title = "三方支付请求日志";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new CompanyLogModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('order_no', '请求订单号');
            $grid->column('type', '请求类型');
            $grid->column('pay_type', '支付类型');
            $grid->column('status', '状态')->display(function ($val) {
                return CompanyLogModel::$statusMap[$val];
            });
            $grid->column('v1', '请求数据')->expand(function () {
                return $this->request_data;
            });
            $grid->column('v2', '返回数据')->expand(function () {
                return $this->return_data;
            });
            $grid->column("v3", "退款快捷支付 异步回调json")->expand(function () {
                return $this->refund_return_data;
            });

            $grid->column('success_time', '请求成功时间')->display(function ($val) {
               if(!empty($val)){
                   return date("Y-m-d H:i:s", $val);
               }
               return "";
            });
            $grid->column("other_order_no", "三方平台订单号");
            $grid->column("old_order_no", "老订单号(分账使用)");
            $grid->column("created_at", "创建时间");
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(10);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("status", "状态")->select(CompanyLogModel::$statusMap);
                $filter->like("type", "请求类型");
                $filter->like("order_no", "请求订单号");
                $filter->like("old_order_no", "老订单号(分账使用)");
                $this->filter_user($filter);
            });
        });
    }

}
