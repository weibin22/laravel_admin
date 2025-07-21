<?php

namespace App\Admin\Controllers;

use App\Models\HuiFuOpenLinkModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class HuiFuOpenLinkController extends BaseController
{
    protected $title = "汇付开户链接";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        return Grid::make(new HuiFuOpenLinkModel(), function (Grid $grid) use ($public_service) {
            $grid->column('id', 'ID');
            $grid->column('order_no', '订单号');
            $grid->column('user_id', '用户信息')->display(function ($val)use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('link', '链接')->link();
            $grid->column('expire', '结束时间')->display(function ($val) {
                return date("Y-m-d H:i:s",$val);
            });
            $grid->column('status', '状态')->display(function ($val)  {
               return HuiFuOpenLinkModel::$statusMap[$val];
            });
            $grid->column("created_at", "创建时间");
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("order_no", "订单号");
                $filter->equal("status", "状态")->select(HuiFuOpenLinkModel::$statusMap);
                $this->filter_user($filter);
            });
        });
    }

}
