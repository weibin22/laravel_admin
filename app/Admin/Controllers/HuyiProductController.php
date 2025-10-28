<?php

namespace App\Admin\Controllers;

use App\Models\HuyiProductModel;
use Dcat\Admin\Grid;
use Dcat\Admin\Form;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class HuyiProductController extends AdminController
{
    protected $title = "虚拟商品";
    /**
     * 商品列表
     */
    protected function grid()
    {
        return Grid::make(HuyiProductModel::class, function (Grid $grid) {
            // 列表的字段
            $grid->column('id')->sortable();  // 商品ID
            $grid->column('productid','产品id');  // 三方产品ID
            $grid->column('name');  // 商品名称
            $grid->column('value','面值');  // 面值
            $grid->column('price','价格');
            $grid->column('discount','折扣率');
            $grid->column('public_stock','公库库存');
            $grid->column('private_stock','私有库存');
            $grid->column('status','状态')->using([1 => '有效', 0 => '无效']);  // 商品状态
            $grid->column('updated_at');  // 更新时间
            $grid->column('synced_at','上次同步时间');  // 上次同步时间
            // $grid->column('delete_time')->display(function ($delete_time) {
            //     return $delete_time == 0 ? '未删除' : '已删除';  // 软删除时间
            // });

            $grid->disableActions();  // 禁用所有操作
            $grid->disableBatchDelete();  // 禁用批量删除按钮
            // 你可以在这里做更多配置，例如禁用创建、删除按钮等
            // $grid->disableCreateButton();  // 禁用创建按钮
            // $grid->disableDeleteButton();  // 禁用删除按钮
            // $grid->disableViewButton();   // 禁用查看按钮
        });
    }

    /**
     * 商品表单（用于编辑、创建商品）
     */
    protected function form()
    {
        return Form::make(HuyiProductModel::class, function (Form $form) {
            $form->text('productid', '三方产品ID')->rules('required');  // 三方产品ID
            $form->text('name', '名称')->rules('required');  // 商品名称
            $form->decimal('value', '面值')->min(0)->rules('required');  // 面值
            $form->decimal('price', '价格')->min(0)->rules('required');  // 价格
            $form->decimal('discount', '折扣')->min(0)->rules('required');  // 折扣
            $form->number('public_stock', '公开库存')->min(0);  // 公开库存
            $form->number('private_stock', '私有库存')->min(0);  // 私有库存
            $form->radio('status', '状态')->options([1 => '有效', 0 => '无效'])->default(1);  // 商品状态
            $form->datetime('synced_at', '上次同步时间');  // 上次同步时间
            $form->number('delete_time', '软删除时间戳')->default(0);  // 软删除时间
        });
    }

}
