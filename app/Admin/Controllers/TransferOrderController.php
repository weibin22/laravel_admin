<?php

namespace App\Admin\Controllers;


use App\Models\TransferOrderModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class TransferOrderController extends BaseController
{
    protected $title = "转增记录";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new TransferOrderModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('user_id', '给与者用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('receive_user_id', '接收者用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('order_no', '订单号');
            $grid->column('other_type', '订单类型')->display(function ($val) {
                return TransferOrderModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '商品ID');
            $grid->column('other_name', '商品名字');
            $grid->column('other_image', '商品图片')->image("",100,100);
            $grid->column('number', '商品数量');
            $grid->column("created_at", "转增时间");

            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("order_no", "订单号");
                $filter->like("other_name", "商品名字");
                $filter->equal("other_type", "类型")->select(TransferOrderModel::$otherTypeMap);
                $filter->where("phone", function ($query) {
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone", "=", $mobile)
                        ->value("user_id");
                    $query->where('receive_user_id', '=', $user_id);
                }, '接受用户手机号');
                $filter->where("account", function ($query) {
                    $account = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("account", "=", $account)
                        ->value("user_id");
                    $query->where('receive_user_id', '=', $user_id);
                }, '接受用户账号');

                $this->filter_user($filter);
            });
        });
    }


}
