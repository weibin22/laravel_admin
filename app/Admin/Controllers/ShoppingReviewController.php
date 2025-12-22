<?php

namespace App\Admin\Controllers;

use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use App\Admin\Actions\ReviewApprove;
use App\Admin\Actions\ReviewReject;
use App\Models\ShoppingReviewModel;
use Dcat\Admin\Form;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Storage;

class ShoppingReviewController extends AdminController
{
    protected $title = '商品评价审核';

    protected function grid()
    {
        $grid = new Grid(new ShoppingReviewModel());
        $grid->model()->with(['user', 'shopping']);
        $grid->model()->orderByDesc('id');
        $grid->setActionClass(Grid\Displayers\Actions::class);
        $grid->column('id', 'ID');
        $grid->column('shopping_id', '商品ID');
        $grid->column('shopping.name', '商品名称');
        $grid->column('user.phone', '用户手机');
        $grid->column('rating', '评分')->display(function ($rating) {
            return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
        });
        $grid->column('content', '文字评价')->limit(50);
        $grid->column('images', '晒图')->display(function ($images) {
            if (count($images) == 1 && empty(collect($images)[0])) {
                return '';
            }
            return collect($images)->take(3)->map(function ($url) {
                return "<img src='" . Storage::disk('public')->url($url) . "' style='max-width:60px;max-height:60px;margin:2px;' />";
            })->implode('');
        });
        $grid->column('like_count', '点赞数');
        $grid->column('status', '审核状态')->display(function ($status) {
            $map = [
                -1 => '拒绝',
                0  => '待审',
                1  => '通过',
            ];
            return $map[$status] ?? '未知';
        })
            ->badge([
                -1 => 'danger',
                0  => 'warning',
                1  => 'success',
            ]);
        $grid->column('created_at', '创建时间')->display(function ($val) {
            return $val->format('Y-m-d H:i:s');
        });
        $grid->column('toped', '置顶')->switch('', true);

        // 过滤器
        $grid->filter(function ($filter) {
            $filter->equal('status', '审核状态')->select([-1 => '拒绝', 0 => '待审', 1 => '通过']);
            $filter->between('rating', '评分');
            $filter->between('created_at', '创建时间')->datetime();
        });

        // 禁用创建/编辑/删除/快速编辑
        $grid->disableCreateButton();
        $grid->disableEditButton();
        $grid->disableDeleteButton();

        // $grid->disableActions();
        // 行操作
        $grid->actions(function ($actions) {
            $actions->disableDelete();
            $actions->disableEdit();
            $actions->disableView(); // 如果想保留详情，可开启

            if ($actions->row->status == 0) {
                $actions->append(new ReviewApprove());
                $actions->append(new ReviewReject());
            }
        });

        // 可选：批量审核（需额外创建 BatchAction 类，类似 RowAction）

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(ShoppingReviewModel::findOrFail($id));
        $show->field('id', 'ID');
        $show->field('shopping_id', '商品ID');
        $show->field('order_no', '订单号');
        $show->field('user_id', '用户ID');
        $show->field('rating', '评分')->as(function ($rating) {
            return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
        });
        $show->field('content', '文字评价')->unescape();
        $show->field('images', '晒图')->unescape()->as(function ($images) {
            if (!$images) return '无';
            return collect($images)->map(function ($url) {
                return "<img src='$url' style='max-width:300px;max-height:300px;margin:10px;' />";
            })->implode('');
        });
        $show->field('like_count', '点赞数');
        $show->field('status', '审核状态')->using([-1 => '拒绝', 0 => '待审', 1 => '通过']);
        $show->field('audit_time', '审核时间')->as(function ($time) {
            return $time ? date('Y-m-d H:i', $time) : '-';
        });
        $show->field('created_at', '创建时间')->as(function ($time) {
            return date('Y-m-d H:i', $time);
        });

        return $show;
    }

    // 如需表单（一般不需要编辑评价），可留空或返回 Form
    protected function form()
    {
        return new Form(new ShoppingReviewModel(), function (Form $form) {
            $form->switch('toped', '置顶');
        });
    }
}
