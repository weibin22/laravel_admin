<?php

namespace App\Admin\Controllers;

use App\Models\TradeLstModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class TradeLstController extends BaseController
{
    protected $title = "二级市场挂售";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        $prop_info = $public_service->prop_info();
        $box_info = $public_service->box_info();
        $shop_info = $public_service->shop_info();

        return Grid::make(new TradeLstModel(), function (Grid $grid) use ($picture_info, $prop_info, $box_info, $shop_info, $public_service) {
            $grid->column("name", "名字");
            $grid->column("image", "图片")->image("", 100, 100);
            $grid->column('user_id', '用户信息')->display(function ($val) use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column("order_no", "订单号");
            $grid->column("other_type", "类型")->display(function ($val) {
                return TradeLstModel::$otherTypeMap[$val];
            });
            $grid->column("trade_other_id", "商品ID")->display(function ($val) use ($picture_info, $prop_info, $box_info) {
                if ($this->other_type == TradeLstModel::OTHER_TYPE_PICTURE) {
                    return $picture_info[$val]['text'];
                } elseif ($this->other_type == TradeLstModel::OTHER_TYPE_PROP) {
                    return $prop_info[$val]['text'];
                } elseif ($this->other_type == TradeLstModel::OTHER_TYPE_BOX) {
                    return $box_info[$val]['text'];
                } else {
                    return $val;
                }
            });
            $grid->column("other_id", "数字藏品ID")->help("只有数字藏品有数据");

            $grid->column("trade_other_id", "挂售使用者ID")->help("挂售商品关联主表ID");
            $grid->column("money", "单价");
            $grid->column("price", "总价");
            $grid->column("number", "总数量");
            $grid->column("ref", "编号")->help("只有数字藏品有编号");
            $grid->column("down_time", "下架时间");
            $grid->column("status", "订单状态")->display(function ($val) {
                return TradeLstModel::$statusMap[$val];
            });
            $grid->column("shop_id", "店铺信息")->display(function ($val) use ($shop_info) {
                if (!empty($shop_info[$val])) {
                    return $shop_info[$val]['text'];
                }
                return "-";
            });
            $grid->column("out_time", "出售成功时间");
            $grid->column("version", "版本号");
            $grid->column("created_at", "创建时间");
            $grid->model()->orderBy("id", "desc")->paginate(5);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "名字");
                $filter->equal("order_no", "订单号");
                $filter->equal("other_type", "商品类型")->select(TradeLstModel::$otherTypeMap);
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");

                $filter->equal("status", "订单状态")->select(TradeLstModel::$statusMap);
                $filter->whereBetween("创建时间", function ($q) {
                    $start = $this->input['start'] ?? null;
                    $end = $this->input['end'] ?? null;

                    if ($start !== null) {
                        $q->where("created_at", ">=", strtotime($start));
                    }
                    if ($end !== null) {
                        $q->where("created_at", "<=", strtotime($end));
                    }
                });
                $this->filter_user($filter);
            });
        });
    }

}
