<?php

namespace App\Admin\Controllers;

use App\Models\LotteryChanceModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Widgets\Modal;
use Dcat\EasyExcel\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;  // 加日志

class LotteryChanceController extends AdminController
{
    protected $title = '抽奖次数管理';

    protected function grid()
    {
        return Grid::make(LotteryChanceModel::class, function (Grid $grid) {
            $grid->model()->orderByDesc('id');

            $grid->column('id', 'ID')->sortable();
            $grid->column('activity_id', '活动ID')->editable()->width(120);
            $grid->column('phone', '手机号')->width(150);
            $grid->column('num', '抽奖次数')->editable()->width(100);
            $grid->column('created_at', '创建时间');

            $grid->quickSearch('phone', 'activity_id');
            $grid->export()->xlsx();  // 用 DCAT 原生导出，避免自定义冲突

            // 工具栏
            $grid->tools(function (Grid\Tools $tools) {

                // 下载模板按钮
                $tools->append('<a href="' . admin_url('lottery_chances/template') . '" class="btn btn-primary btn-sm mr-2" data-pjax="0" target="_blank">
    <i class="feather icon-download"></i> 下载导入模板
</a>');
            });
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal('activity_id', '活动ID')->width(4);
                $filter->like('phone', '手机号')->width(4);
            });
        });
    }

    protected function detail($id)
    {
        return Show::make($id, LotteryChanceModel::class, function (Show $show) {
            $show->field('id');
            $show->field('activity_id', '活动ID');
            $show->field('phone', '手机号');
            $show->field('num', '抽奖次数');
            $show->field('created_at', '创建时间');
            $show->field('deleted_at', '删除时间');
        });
    }

    protected function form()
    {
        return Form::make(LotteryChanceModel::class, function (Form $form) {
            $form->text('activity_id', '活动ID')->rules('required|integer|min:1');
            $form->text('phone', '手机号')->rules('required|regex:/^1[3-9]\d{9}$/', ['regex' => '手机号格式不正确']);
            $form->number('num', '抽奖次数')->min(1)->default(1);

            $form->saving(function (Form $form) {
                $exists = LotteryChanceModel::where('activity_id', $form->activity_id)
                    ->where('phone', $form->phone)
                    ->when($form->model()->id, fn($q) => $q->where('id', '<>', $form->model()->id))
                    ->exists();

                if ($exists) {
                    return $form->response()->error('该活动下此手机号已存在')->redirect($form->getResourceUrl());
                }
            });
        });
    }

    // 下载模板（按文档）
    public function template()
    {
        try {
            $data = [
                ['活动ID', '手机号', '抽奖次数'],  // 表头
                [1001, '13800138000', 5],
                [1001, '13912345678', 3],
            ];

            return Excel::export($data)
                ->download('抽奖次数导入模板.xlsx');
        } catch (\Exception $e) {
            Log::error('模板下载失败', ['error' => $e->getMessage()]);
            abort(500, '模板生成失败: ' . $e->getMessage());
        }
    }
}
