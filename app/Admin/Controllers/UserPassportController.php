<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\Grid\Restore;
use App\Admin\Actions\Grid\BatchRestore;
use App\Models\UserPassportModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class UserPassportController extends AdminController
{
    protected $title = '用户通行证';

    protected function grid()
    {
        return Grid::make(new UserPassportModel(), function (Grid $grid) {
            // 关键：提前加载关联（解决 N+1 + 导出空白问题）
            $grid->model()->with(['user', 'passport']);
            $grid->setActionClass(Grid\Displayers\Actions::class);
            // 默认正常数据，回收站自动切换
            $grid->model()->orderByDesc('id');
            $grid->disableEditButton();
            $grid->disableCreateButton();
            // （只在回收站显示删除时间）
            if (request('_scope_') === 'trashed') {
                $grid->model()->onlyTrashed();
                $grid->disableDeleteButton();
            }

            $grid->column('id', 'ID');
            $grid->column('user.phone', '手机号')
                ->copyable();                 // 一键复制手机号
            $grid->column('user.nickname', '昵称');
            // $grid->column('user_id', '用户ID');
            // $grid->column('passport_id', '通行证ID');
            $grid->column('passport.title', '赛季名称')
                ->display(function ($name) {
                    return $name ?? '未知赛季';
                })
                ->label('primary')
                ->sortable();

            // 可选：如果赛季表有 start_time / end_time，也可以显示
            $grid->column('passport.period', '赛季时间')
                ->display(function () {
                    if (!$this->passport) return '—';
                    return date('Y-m-d H:i:s', $this->passport->start_time) . ' 至 ' . date('Y-m-d H:i:s', $this->passport->end_time);
                });
            $grid->column('level', '等级')->label();
            $grid->column('exp', '经验')->sortable();
            $grid->column('service_fee_discount', '手续费')->display(function ($v) {
                return $v . '%';
            });
            $grid->column('mall_discount', '商城折扣')->display(function ($v) {
                return $v == 100 ? '无' : $v . '%';
            });
            $grid->column('priority_monthly_purchase_limit', '每月优先购次数');
            $grid->column('slot_num', '槽位数');
            // $grid->column('serial_no', '序列号');
            $grid->column('created_at')->display(function ($v) {
                return $v ? date('Y-m-d H:i', $v) : '-';
            });
            // $grid->column('updated_at')->display(function ($v) {
            $grid->column('updated_at')->display(function ($v) {
                return $v ? date('Y-m-d H:i', $v) : '-';
            })->sortable();
            // $grid->column('updated_at')->display(function ($v) {
            //     return $v ? date('Y-m-d H:i', $v) : '-';
            // });

            if (request('_scope_') === 'trashed') {
                $grid->column('deleted_at', '删除时间')
                    ->display(fn($v) => $v ? (string)$v : '—')  // 强制转字符串，永不报错
                    ->label('danger')
                    ->sortable()
                    ->width('150px');
            }
            // 单条恢复（只在回收站显示）
            $grid->actions(function (Grid\Displayers\Actions $actions) {
                $actions->disableView();

                if ($actions->row->trashed()) {
                    $actions->append(new Restore(UserPassportModel::class));
                }
            });

            // 批量恢复（只在回收站显示）
            $grid->batchActions(function (Grid\Tools\BatchActions $batch) {
                if (request('_scope_') === 'trashed') {
                    $batch->add(new BatchRestore(UserPassportModel::class));
                }
            });

            $grid->filter(function (Grid\Filter $filter) {
                // 搜索手机号
                $filter->equal('user.phone', '手机号');

                // 搜索赛季名称
                $filter->equal('passport.type', '类型')->select(function () {
                    // return \App\Models\PassportModel::pluck('type', 'id')->toArray();
                    return [1 => '先锋', 2 => '典藏'];
                });
                $filter->equal('user_id', '用户ID');
                $filter->equal('passport_id', '通行证ID');
                $filter->between('created_at', '创建时间')->datetime();
                $filter->scope('trashed', '回收站')->onlyTrashed();
            });

            // 启用导出
            $grid->export()->titles([
                'user.phone'   => '手机号',
                'user.nickname' => '用户昵称',
                'user.account' => '用户账号',
                'user_id' => '用户ID',
                'passport.title' => '通行证名称',
                'level' => '等级',
                'exp' => '经验',
                'updated_at' => '更新时间',
            ]);
        });
    }

    protected function detail($id)
    {
        return Show::make($id, new UserPassportModel(), function (Show $show) {
            $show->field('id');
            $show->field('user_id');
            $show->field('passport_id');
            $show->field('level');
            $show->field('exp');
            $show->field('service_fee_discount');
            $show->field('mall_discount');
            $show->field('priority_monthly_purchase_limit');
            $show->field('mall_daily_purchase_limit');
            $show->field('mall_weekly_purchase_limit');
            $show->field('mall_monthly_purchase_limit');
            $show->field('slot_num');
            $show->field('serial_no');
            $show->field('created_at')->as(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });
            $show->field('updated_at')->as(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });
            $show->field('deleted_at')->as(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });
        });
    }

    protected function form()
    {
        return Form::make(new UserPassportModel(), function (Form $form) {
            $form->display('id');
            $form->text('user_id', '用户ID')->rules('required');
            $form->text('passport_id', '赛季ID')->rules('required|integer');
            $form->number('level', '等级')->default(1);
            $form->number('exp', '经验')->default(0);
            $form->number('service_fee_discount', '手续费折扣（几折）')->min(1)->max(10)->default(7);
            $form->number('mall_discount', '商城折扣百分比')->min(1)->max(100)->default(100)
                ->help('100 表示无折扣，95 表示 9.5 折');
            $form->number('priority_monthly_purchase_limit', '每月优先购次数')->default(0);
            $form->number('mall_daily_purchase_limit', '每日商城额度')->default(0);
            $form->number('mall_weekly_purchase_limit', '每周商城额度')->default(0);
            $form->number('mall_monthly_purchase_limit', '每月商城额度')->default(0);
            $form->number('slot_num', '槽位数量')->default(0);
            $form->number('serial_no', '序列号');

            $form->display('created_at')->with(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });
            $form->display('updated_at')->with(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });
        });
    }
}
