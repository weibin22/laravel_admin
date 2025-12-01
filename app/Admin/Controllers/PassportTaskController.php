<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\Grid\BatchRestore;
use App\Admin\Actions\Grid\Restore;
use App\Models\PassportTaskModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Redis;

class PassportTaskController extends AdminController
{
    protected $title = '通行证任务';
    // 任务周期选项
    protected $periodOptions = [
        0 => '长期',
        1 => '日常',
        2 => '周常',
        3 => '月常',
    ];

    // 玩法分类
    protected $categoryOptions = [
        1 => '登录',
        2 => '二级市场交易',
        5 => '邀请的用户开通普通通行证',
        6 => '邀请的用户开通高级通行证'
    ];

    // 任务类型
    protected $typeOptions = [
        0 => '共用',
        1 => '先锋通行证',
        2 => '典藏通行证',
    ];

    // 状态
    protected $statusOptions = [
        1 => '启用',
        0 => '禁用',
    ];

    protected function grid()
    {
        return Grid::make(new PassportTaskModel(), function (Grid $grid) {
            $grid->setActionClass(Grid\Displayers\Actions::class);
            $grid->model()->orderBy('id', 'desc');
            if (request('_scope_') === 'trashed') {
                $grid->model()->onlyTrashed();
                $grid->disableDeleteButton();
            }

            $grid->column('id')->sortable();
            $grid->column('task_period', '任务周期')->using($this->periodOptions)->badge();
            $grid->column('task_category', '任务类型')->using($this->categoryOptions)->badge();
            $grid->column('type', '通行证')->help('这个任务是哪个通行证的')->using($this->typeOptions)->label();
            $grid->column('title', '任务标题');
            $grid->column('target', '任务目标')->help('任务达成需要的数量，次数等');
            $grid->column('exp_reward', '经验奖励');

            $grid->column('status', '状态')
                ->switch()
                ->help('启用任务方可生效');

            // $grid->column('created_at')->display(fn($v) => date('Y-m-d H:i:s', $v));
            $grid->column('updated_at', '更新时间')->display(fn($v) => date('Y-m-d H:i:s', $v));
            $grid->actions(function (Grid\Displayers\Actions $actions) {
                $actions->disableView();
                if ($actions->row->trashed()) {
                    $actions->append(new Restore(PassportTaskModel::class));
                }
            });
            $grid->batchActions(function (Grid\Tools\BatchActions $batch) {
                if (request('_scope_') === 'trashed') {
                    $batch->add(new BatchRestore(PassportTaskModel::class));
                }
            });

            // 过滤器
            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('task_period')->select($this->periodOptions);
                $filter->equal('task_category')->select($this->categoryOptions);
                $filter->equal('type')->select($this->typeOptions);
                $filter->equal('status')->select($this->statusOptions);
                $filter->like('title')->placeholder('请输入任务标题');
                $filter->scope('trashed', '回收站')->onlyTrashed();
            });
        });
    }

    protected function form()
    {
        return Form::make(new PassportTaskModel(), function (Form $form) {
            $form->display('id');
            $form->select('task_period', '任务周期')->options($this->periodOptions)->required();
            $form->select('task_category', '任务类型')->options($this->categoryOptions)->required();
            $form->text('title', '任务标题')->required();
            $form->text('description', '描述');

            $form->number('target', '任务目标')->min(1)->default(1)->required();
            $form->number('exp_reward', '奖励经验')->min(1)->required();
            $form->select('type', '通行证')->options($this->typeOptions)->default(0);
            $form->switch('status', '状态')->default(1);
            // 防止软删除的记录重复创建
            $form->saving(function (Form $form) {
                if ($form->deleted_at) {
                    $form->deleted_at = null;
                }
            });
            $form->saved(function (Form $form) {
                $redis = Redis::connection()->client(); // phpredis 原生实例
                $pattern = 'task_list:*';
                $iterator = null;           // 必须是 null 起步
                $deletedCount = 0;

                do {
                    // phpredis 正确写法：$iterator 是引用参数
                    $keys = $redis->scan($iterator, $pattern, 1000);

                    // 结束条件：$keys === false（而不是 $iterator === 0）
                    if ($keys === false) {
                        break;
                    }

                    if (empty($keys)) {
                        continue; // 这一页没数据，继续下一页
                    }

                    // 批量删除，效率最高
                    $deleted = $redis->del($keys);
                    $deletedCount += is_int($deleted) ? $deleted : count($keys);
                } while ($iterator !== 0);   // 只有当 iterator 变为 0 时才真正结束

                return $form->response()
                    ->success("保存成功，已清除 {$deletedCount} 条 task_list 缓存")
                    ->refresh();
            });
        });
    }

    protected function detail($id)
    {
        return Show::make($id, new PassportTaskModel(), function (Show $show) {
            $show->field('id');
            $show->field('task_period', '任务周期')->as(fn($v) => $this->periodOptions[$v] ?? $v);
            $show->field('task_category', '任务类型')->as(fn($v) => $this->categoryOptions[$v] ?? $v);
            $show->field('type', '通行证')->as(fn($v) => $this->typeOptions[$v] ?? $v);

            $show->field('title', '任务标题');
            $show->field('description', '描述');
            $show->field('target', '任务目标');
            $show->field('exp_reward', '奖励经验');
            $show->field('status', '状态')->as(fn($v) => $this->statusOptions[$v] ?? $v);

            $show->field('created_at', '创建时间')->as(fn($v) => date('Y-m-d H:i:s', $v));
            $show->field('updated_at', '更新时间')->as(fn($v) => date('Y-m-d H:i:s', $v));
        });
    }
}
