<?php

namespace App\Admin\Controllers;

use App\Models\DrawModel;
use App\Models\DrawOrderModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Database\Eloquent\Model;

class DrawOrderController extends AdminController
{
    protected $title = "支付订单";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $draw_main_info = (new DrawModel())
            ->query()
            ->get(['id', 'other_type as type', 'other_number as number', 'other_id'])
            ->toArray();
        $draw_main_info = array_column($draw_main_info, null, "id");
        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        $prop_info = $public_service->prop_info();
        $box_info = $public_service->box_info();
        return Grid::make(new DrawOrderModel(), function (Grid $grid) use ($draw_main_info, $picture_info, $prop_info, $box_info) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                $user_info = (new UserModel())
                    ->query()
                    ->where("user_id", "=", $val)
                    ->first();
                return $user_info['mobile'] . "(" . $val . ")";
            });
            $grid->column("draw_main_id", "奖品信息")->display(function ($val) use ($draw_main_info, $picture_info, $prop_info, $box_info) {
                $type = $draw_main_info[$val]['type'];
                $other_id = $draw_main_info[$val]['other_id'];

                if ($type == DrawModel::OTHER_TYPE_PICTURE) {  //数字藏品
                    return $picture_info[$other_id]['text'] . "*" . $draw_main_info[$val]['number'];
                } elseif ($type == DrawModel::OTHER_TYPE_PROP) { //道具
                    return $prop_info[$other_id]['text'] . "*" . $draw_main_info[$val]['number'];
                } elseif ($type == DrawModel::OTHER_TYPE_BOX) {   //盲盒
                    return $box_info[$other_id]['text'] . "*" . $draw_main_info[$val]['number'];
                } else {
                    return "-";
                }
            });
            $grid->column('order_no', '订单号');
            $grid->column('money', '订单金额');
            $grid->column('status', '状态')->display(function ($val) {
                return DrawOrderModel::$statusMap[$val];
            });
            $grid->column('pay_time', '支付时间');

            $grid->column("type", "类型")->display(function ($val) {
                return DrawOrderModel::$typeMap[$val];
            });
            $grid->column("merchant_fee", "手续费");
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->where("mobile",function($query){
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone","=",$mobile)
                        ->value("user_id");
                    $query->where('user_id', '=', $user_id);
                },'用户手机号');
                $filter->like("order_no", "订单号");
                $filter->equal("status", "状态")->select(DrawOrderModel::$statusMap);
                $filter->equal("type", "类型")->select(DrawOrderModel::$typeMap);
                $filter->equal("draw_main_id","抽签配置信息")->select("draw_main_lst/all_info");
            });
        });
    }


}
