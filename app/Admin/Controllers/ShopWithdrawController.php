<?php

namespace App\Admin\Controllers;


use App\Models\AdModel;
use App\Models\ShopWithdrawModel;
use App\Services\CurlClass;
use App\Services\PublicService;
use App\Services\UrlsClass;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ShopWithdrawController extends BaseController
{
    protected $title = "店铺提现";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $shop_lst = (new PublicService())->shop_info();

        return Grid::make(new ShopWithdrawModel(), function (Grid $grid) use ($shop_lst) {
            $grid->column('v3123', "操作")->display(function () {
                $string = "";
                if($this->status == ShopWithdrawModel::STATUS_ZERO && $this->is_abnormal_status == 0){
                    $string = "<button class='btn btn-info withdraw' data-id='" . $this->id . "'>打款</button>&nbsp;";
                }
                return $string;
            });
            $grid->column('is_abnormal_status', '订单是否异常')->display(function ($val) {
                if($val == ShopWithdrawModel::IS_ABNORMAL_YES){
                    return "<strong style='color:red'>".ShopWithdrawModel::$isAbnormalMap[$val]."</strong>";
                }
                return "<strong style='color:black'>".ShopWithdrawModel::$isAbnormalMap[$val]."</strong>";
            });
            $grid->column('status', '打款状态')->display(function ($val) {
                if($val == ShopWithdrawModel::STATUS_ZERO){
                    return "<strong style='color:red'>".ShopWithdrawModel::$statusMap[$val]."</strong>";
                }else{
                    return "<strong style='color:black'>".ShopWithdrawModel::$statusMap[$val]."</strong>";
                }

            });
            $grid->column("abnormal_remark", "异常原因");
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val)use ($shop_lst) {
                return $shop_lst[$val]['text'];
            });
            $grid->column('order_no', '提现订单号');
            $grid->column('money', '提现金额');
            $grid->column('real_money', '实际金额');


            $grid->column('pay_time', '打款时间');
            $grid->column('fail_remark', '打款拒绝原因');
            $grid->column('inner_order', '内部分账订单');

            $grid->column("created_at", "提现时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableViewButton();
            $grid->disableDeleteButton();

            $this->script = <<<EOT
//提现
$('.withdraw').unbind('click').click(function() {
          var id = $(this).data('id');
            Dcat.swal.fire({
                title: "提现。",
                input: 'text',
                text: "请输入打款金额。",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "确认",
                showLoaderOnConfirm: true,
                cancelButtonText: "取消",
                preConfirm: function(real_money) {
                   $.ajax({
                        method: 'post',
                        url: '/admin/shop_withdraw_lst/shop_withdraw_handle',
                        data:{id:id,type:'shop_withdraw_money',real_money:real_money},
                        success: function (data) {

                            if(data.code == 200){
                                Dcat.swal.fire('SUCCESS',data.msg,'success');
                                location.href = location.href;
                            }else{
                               Dcat.swal.fire({
                                        title: data.msg,
                                        type: "warning"
                                });
                            }
                        }
                    });
                }
            });
});

EOT;
            Admin::script($this->script);

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("status", "提现状态")->select(ShopWithdrawModel::$statusMap);
                $this->filter_user($filter);
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $filter->like("order_no", "提现订单号");
                $filter->like("inner_order", "打款订单号");
            });
        });
    }

    /**
     * @Notes: 店铺提现操作
     * @Interface shop_withdraw_handle
     * @return mixed
     * @author: yxn
     * @Time: 2025/6/24   18:12
     */
    public function shop_withdraw_handle(){
        $data = request()->all();
        $url = UrlsClass::$admin_refresh_handle;

        return (new CurlClass())->curl($url, [
            "id" => $data['id'],
            "pwd" => "aCLeDC2i9pXv9p",
            "type" => "shop_withdraw_money",
            "tiaoshi" => 'ys9qww8h',
            "other"=>json_encode($data)
        ]);
    }

    protected function form()
    {
        return Form::make(new ShopWithdrawModel(), function (Form $form) {

            $form->radio('is_abnormal_status', "是否异常订单")->options(ShopWithdrawModel::$isAbnormalMap)->default(ShopWithdrawModel::IS_ABNORMAL_YES)->required();
            $form->text('abnormal_remark', "异常原因")->required();

            (new PublicController())->public_form($form);
        });
    }

}
