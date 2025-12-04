<?php

namespace App\Admin\Controllers;

use App\Models\UserTaskProgressModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class UserTaskProgressController extends AdminController
{
    protected $title = '用户行为记录';

    /**
     * Make a grid builder.
     */
    protected function grid()
    {
        return Grid::make(UserTaskProgressModel::with('user'), function (Grid $grid) {
            $grid->disableActions();
            $grid->model()->orderByDesc('id');

            $grid->column('id')->sortable();
            $grid->column('user.phone', '用户手机号')->copyable();
            $grid->column('task_type', '任务类型')->using(UserTaskProgressModel::getTaskTypeList())->label();
            $grid->column('progress', '当前进度');
            $grid->column('record_key', '周期标识');
            $grid->column('record_period', '周期类型')
                ->using(UserTaskProgressModel::getRecordPeriodList())
                ->dot([
                    0 => 'success',
                    1 => 'primary',
                    2 => 'warning',
                    3 => 'info',
                ], 'primary');
            $grid->column('created_at')->display(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });
            $grid->column('updated_at')->display(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });

            // 快速搜索
            $grid->quickSearch('user.phone', 'record_key')->placeholder('手机号/周期标识');

            // 关闭新建/删除按钮（任务进度一般由业务自动写入，不建议手动增删）
            $grid->disableCreateButton();
            $grid->disableDeleteButton();
            $grid->disableBatchDelete();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('user.phone', '用户手机号');
                $filter->equal('task_type', '任务类型')->select(UserTaskProgressModel::getTaskTypeList());
                $filter->equal('record_period', '周期类型')->select(UserTaskProgressModel::getRecordPeriodList());
                $filter->equal('record_key', '周期标识')->select([date('Ymd') => '今日', date('Ym') . "M" => '本月', date('oW') => '本周', 'permanent' => '总计']);
                $filter->nlt('progress', '进度')->placeholder('进度>=');
            });
        });
    }

    /**
     * Make a show builder.
     */
    protected function detail($id)
    {
        return Show::make($id, UserTaskProgressModel::class, function (Show $show) {
            $show->field('id');
            $show->field('user_id', '用户ID');
            $show->field('task_type', '任务类型')->using(UserTaskProgressModel::getTaskTypeList());
            $show->field('progress', '当前进度');
            $show->field('record_key', '周期标识');
            $show->field('record_period', '周期类型')->using(UserTaskProgressModel::getRecordPeriodList());
            $show->field('created_at')->as(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });
            $show->field('updated_at')->as(function ($v) {
                return $v ? date('Y-m-d H:i:s', $v) : '-';
            });
        });
    }

    /**
     * Make a form builder.
     * （一般不允许手动编辑，只有在特殊运维场景才开放）
     */
    protected function form()
    {
        return Form::make(UserTaskProgressModel::class, function (Form $form) {
            $form->text('user_id')->rules('required');
            $form->select('task_type')->options(UserTaskProgressModel::getTaskTypeList())->rules('required');
            $form->number('progress')->default(0);
            $form->text('record_key')->rules('required');
            $form->select('record_period')
                ->options(UserTaskProgressModel::getRecordPeriodList())
                ->default(1)
                ->rules('required');
            $form->hidden('created_at');
            $form->hidden('updated_at');

            $form->saving(function (Form $form) {
                if ($form->isCreating()) {
                    $form->created_at = time();
                }
                $form->updated_at = time();
            });
        });
    }
}
