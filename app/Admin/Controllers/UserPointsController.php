<?php

namespace App\Admin\Controllers;

use App\Models\UserPointModel; // 假设你的模型名为 UserPointModel，请根据实际调整
use Dcat\Admin\Grid;
use Dcat\Admin\Form;

class UserPointsController extends BaseController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = '用户积分信息';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(UserPointModel::query(), function (Grid $grid) {
            $grid->model()->with('user');
            $grid->withBorder();
            $grid->actions(function ($actions) {
                $actions->disableDelete();
                $actions->disableEdit();
                $actions->disableView(); // 如果想保留详情，可开启
            });
            $grid->disableRowSelector();
            $grid->disableBatchActions();
            $grid->column('id', '主键ID')->sortable();

            $grid->column('user.phone', '用户手机')->copyable();
            $grid->column('user_id', '用户ID')->copyable();

            $grid->column('total_points', '总积分')->display(function ($value) {
                return number_format($value, 2);
            });

            $grid->column('current_points', '当前积分')->sortable()->display(function ($value) {
                return number_format($value, 2);
            });

            // $grid->column('created_at', '创建时间')->display(function ($timestamp) {
            //     return $timestamp ? date('Y-m-d H:i:s', $timestamp) : '-';
            // });

            $grid->column('updated_at', '更新时间')->display(function ($timestamp) {
                return $timestamp ? date('Y-m-d H:i:s', $timestamp) : '-';
            });

            // 可选：添加快速搜索（按用户ID搜索）
            $grid->quickSearch(['user.phone']);

            // 可选：添加过滤器
            $grid->filter(function ($filter) {
                $filter->like('user_id', '用户ID');
                $filter->between('created_at', '创建时间')->datetime([
                    'format' => 'YYYY-MM-DD HH:mm:ss',
                ]);
            });

            // 默认按ID降序
            $grid->model()->orderBy('id', 'desc');

            // 禁用一些不必要的操作（如需完整CURD可保留）
            // $grid->disableCreateButton(); // 如果不需要新增
            // $grid->disableBatchDelete();
        });
    }
}
