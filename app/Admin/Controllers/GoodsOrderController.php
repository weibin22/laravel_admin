<?php

namespace App\Admin\Controllers;

use App\Models\GoodsOrderModel;
use App\Models\OrderModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Form as WidgetForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GoodsOrderController extends BaseController
{
    protected $title = "订单";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new GoodsOrderModel(), function (Grid $grid) {
            $grid->model()->with('user')->with('goods');
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('order_no', '订单号');
            $grid->column('goods_id', '商品ID');
            $grid->column('goods_name', '商品名称');
            $grid->column('cover_image', '商品图片')->image('', 100, 100);
            $grid->column('quantity', '数量');
            // $grid->column('status', '状态')->display(function ($val) {
            //     return GoodsOrderModel::$statusLabels[$val] ?? $val;
            // });
            $grid->column('status', '状态')->select(GoodsOrderModel::$statusLabels);
            $grid->column('express_company', '快递公司')->editable();
            $grid->column('express_no', '快递单号')->editable();
            $grid->column('consignee_name', '收货人姓名');
            $grid->column('consignee_phone', '收货人手机号');
            $grid->column('consignee_address', '收货地址');


            $grid->column('created_at', '创建时间');
            $grid->model()->orderBy('id', 'desc')->paginate(5);
            $grid->scrollbarX();

            // 禁用行选择器、操作按钮和创建按钮
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            // 过滤器
            $grid->filter(function (Grid\Filter $filter) {
                // $filter->panel();
                $filter->equal('user.phone', '用户手机号');
                $filter->like('order_no', '订单号');
                $filter->equal('goods_id', '商品ID');
                $filter->like('goods_name', '商品名称');
                $filter->equal('status', '订单状态')->select(GoodsOrderModel::$statusLabels);
            });
            // 开启导出
            /*   $grid->export()->titles([
                'id' => '导入编号',
                'order_no' => '网店订单号',
                'consignee_name' => '收货人',
                'consignee_phone' => '手机',
                'consignee_address' => '收货地址',
                'heji' => '应收合计',
                'qudao' => '销售渠道名称',
                'goods.barcode' => '条码',
                'goods.goods_code' => '货品编号',
                'quantity' => '数量',
                'danjia' => '单价',
            ])->rows(function ($rows) {
                foreach ($rows as &$row) {
                    $row['heji'] = 1;
                    $row['qudao'] = "光明在望";
                    $row['danjia'] = 1;
                }
                return $rows;
            }); */
            $grid->export()->titles([
                'id' => '记录id',
                'user.phone' => '用户手机号',
                'order_no' => '订单号',
                'goods_name' => '商品名称',
                'consignee_name' => '收货人',
                'consignee_phone' => '收货人手机',
                'consignee_address' => '收货地址',
                'quantity' => '数量',
                'goods.barcode' => '条码',
                'goods.goods_code' => '货品编号',
            ]);
        });
    }


    protected function form()
    {
        return Form::make(new GoodsOrderModel(), function (Form $form) {
            $form->select('status')->options(GoodsOrderModel::$statusLabels)->default(GoodsOrderModel::STATUS_PAID);
            $form->hidden("express_company");
            $form->hidden("express_no");
            $form->saving(function (Form $form) {
                /* $oldStatus = $form->model()->status;   // 这一句就是保存前的值！一定有值！

                 // 使用 request 来临时存储旧值（比 tempData 更可靠，行内编辑绝对不会丢）
                request()->offsetSet('__old_status__', $oldStatus); */
            });
            $form->saved(function (Form $form) {
                $model = $form->model();
                // 从 request 取出刚才存的旧值
                /*      $oldStatus = request()->offsetGet('__old_status__');
                // 清理一下，避免影响下次请求
                request()->offsetUnset('__old_status__'); */
                switch ($model->status) {
                    case GoodsOrderModel::STATUS_PAID:
                        $main_order_status = OrderModel::STATUS_ONE;
                        break;
                    case GoodsOrderModel::STATUS_SHIPPED:
                        $main_order_status = OrderModel::STATUS_SHIPPED;
                        break;
                    case GoodsOrderModel::STATUS_COMPLETED:
                        $main_order_status = OrderModel::STATUS_FINISHED;
                        break;
                    case GoodsOrderModel::STATUS_CANCELED:
                        $main_order_status = OrderModel::STATUS_REFUND;
                        break;
                }
                OrderModel::where('order_no', $model->order_no)->update([
                    'status' => $main_order_status
                ]);
            });
            (new PublicController())->public_form($form);
        });
    }

    /**
     * 更新快递信息和状态
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateExpend(Request $request)
    {
        // 验证请求数据
        $request->validate([
            'express_company' => 'nullable|string|max:255',
            'express_no'      => 'nullable|string|max:255',
            'status'          => 'required|integer|in:' . implode(',', array_keys(GoodsOrderModel::$statusLabels)),
        ]);

        // 查找订单
        $order = GoodsOrderModel::findOrFail($request->id);

        // 更新字段
        $order->express_company = $request->express_company;
        $order->express_no =  $request->express_no;
        $order->status = $request->status;
        $order->save();

        // 返回成功响应
        return response()->json([
            'status'  => true,
            'message' => '更新成功',
        ]);
    }
}
