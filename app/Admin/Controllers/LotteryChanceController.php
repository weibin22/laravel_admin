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
use Illuminate\Support\Facades\Log;

class LotteryChanceController extends AdminController
{
    protected $title = '抽奖次数管理';

    protected function grid()
    {
        return Grid::make(LotteryChanceModel::class, function (Grid $grid) {
            $grid->model()->orderByDesc('id');

            $grid->column('id', 'ID')->sortable();
            $grid->column('activity_id', '活动ID')->editable();
            $grid->column('phone', '手机号');
            $grid->column('num', '抽奖次数')->editable();
            $grid->column('created_at', '创建时间');

            $grid->quickSearch('phone', 'activity_id');
            $grid->export()->xlsx();

            // 工具栏：下载模板 + 批量导入按钮（模态框）
            $grid->tools(function (Grid\Tools $tools) {
                // 下载模板
                // $tools->append('<a href="' . admin_url('lottery_chances/template') . '" class="btn btn-primary btn-sm mr-2">
                //     <i class="feather icon-download"></i> 下载导入模板
                // </a>');
                // 下载模板 - 关键：加 onclick 阻止 pjax + 强制跳转
                $tools->append('<a href="' . admin_url('lottery_chances/template') . '"
        class="btn btn-primary btn-sm mr-2"
        onclick="event.preventDefault(); event.stopPropagation(); window.open(this.href, \'_blank\'); return false;">
        <i class="feather icon-download"></i> 下载导入模板
    </a>');

                // 批量导入按钮 → 弹出模态框
                $tools->append(
                    Modal::make()
                        ->lg()
                        ->title('批量导入抽奖次数')
                        ->body(view('admin.lottery.import-form')) // 我们稍后建这个视图
                        ->onLoad($this->getModalScript())
                        ->button('<button class="btn btn-success btn-sm"><i class="feather icon-upload"></i> 批量导入</button>')
                );
            });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal('activity_id', '活动ID')->width(4);
                $filter->like('phone', '手机号')->width(4);
            });
            $grid->disableActions();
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

    // 下载模板
    public function template()
    {
        $data = [
            ['活动ID', '手机号', '抽奖次数'],
            [1001, '13800138000', 5],
            [1001, '13912345678', 10],
        ];

        return Excel::export($data)->download('抽奖次数导入模板.xlsx');
    }

    // 处理导入（核心） - 替换此方法
    public function import(Request $request)
    {
        $file = $request->file('excel_file');
        if (!$file || !$file->isValid()) {
            return response()->json(['status' => false, 'message' => '请上传有效的 Excel 文件']);
        }

        try {
            $sheets = Excel::import($file)->toArray();

            if (empty($sheets) || !is_array($sheets)) {
                return response()->json(['status' => false, 'message' => '无法读取到表格内容']);
            }

            // 取第一个 sheet（兼容关联键或数值键）
            $firstSheet = array_values($sheets)[0] ?? [];
            if (empty($firstSheet) || !is_array($firstSheet)) {
                return response()->json(['status' => false, 'message' => '表格为空']);
            }

            // 重建行索引，确保行是从 0 开始的数值索引
            $rows = array_values($firstSheet);
            if (empty($rows)) {
                return response()->json(['status' => false, 'message' => '表格没有数据']);
            }

            // 表头为第一行（同样重建单行的索引）
            $header = array_values($rows[0] ?? []);
            $dataRows = array_slice($rows, 1);

            $successCount = 0;
            $failRows     = [];

            DB::beginTransaction();

            foreach ($dataRows as $index => $rawRow) {
                $line = $index + 2; // Excel 行号（从2开始）
                $row = array_values($rawRow); // 保证列为 0..n

                // 映射字段（支持中英文表头）
                $map = $this->mapColumns($header, $row);
                if ($map === false) {
                    $failRows[] = "第 {$line} 行：表头不匹配，需包含 活动ID、手机号、抽奖次数 其中之一";
                    continue;
                }

                $activityId = trim($map['activity_id']);
                $phone      = trim($map['phone']);
                $num        = trim($map['num']);

                // 基础校验
                if (!preg_match('/^\d+$/', $activityId) || $activityId <= 0) {
                    $failRows[] = "第 {$line} 行：活动ID 必须是正整数";
                    continue;
                }
                if (!preg_match('/^1[3-9]\d{9}$/', $phone)) {
                    $failRows[] = "第 {$line} 行：手机号格式不正确 ({$phone})";
                    continue;
                }
                if (!preg_match('/^\d+$/', $num) || $num <= 0) {
                    $failRows[] = "第 {$line} 行：抽奖次数必须是正整数";
                    continue;
                }

                // 查重（唯一索引）
                $exists = LotteryChanceModel::where('activity_id', $activityId)
                    ->where('phone', $phone)
                    ->exists();

                if ($exists) {
                    $failRows[] = "第 {$line} 行：该活动下手机号 {$phone} 已存在";
                    continue;
                }

                // 插入
                LotteryChanceModel::create([
                    'activity_id' => $activityId,
                    'phone'       => $phone,
                    'num'         => $num,
                    'created_at'  => now(),
                ]);

                $successCount++;
            }

            DB::commit();

            $message = "导入完成！成功 {$successCount} 条";
            if ($failRows) {
                $message .= "<br><span style='color:#d44950;'>失败 " . count($failRows) . " 条：</span><ul><li>" .
                    implode('</li><li>', $failRows) . '</li></ul>';
            }

            return response()->json([
                'status'  => true,
                'message' => $message,
                'swal'    => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('抽奖次数批量导入失败', ['error' => $e->getMessage(), 'file' => $file->getClientOriginalName()]);

            return response()->json([
                'status'  => false,
                'message' => '导入失败：' . $e->getMessage()
            ]);
        }
    }

    // 表头字段映射（支持中英文混用）
    private function mapColumns($header, $row)
    {
        $activityIdKey = $phoneKey = $numKey = null;

        foreach ($header as $i => $title) {
            $title = trim($title);
            if (in_array($title, ['活动ID', 'activity_id', 'activityid', '活动id'])) {
                $activityIdKey = $i;
            }
            if (in_array($title, ['手机号', '手机', 'phone', '电话'])) {
                $phoneKey = $i;
            }
            if (in_array($title, ['抽奖次数', '次数', 'num', '数量'])) {
                $numKey = $i;
            }
        }

        if ($activityIdKey === null || $phoneKey === null || $numKey === null) {
            return false;
        }

        return [
            'activity_id' => $row[$activityIdKey] ?? '',
            'phone'       => $row[$phoneKey] ?? '',
            'num'         => $row[$numKey] ?? '',
        ];
    }

    // 模态框内 JS（处理上传）
    protected function getModalScript()
    {
        return <<<JS
        $('#import-form').on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var submitBtn = $(this).find('button[type=submit]');
            submitBtn.prop('disabled', true).html('<i class="feather icon-loader spin"></i> 导入中...');

            $.ajax({
                url: '/admin/lottery_chances/import',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status) {
                        swal({title: '成功', text: res.message, icon: 'success', button: '确定'})
                            .then(() => location.reload());
                    } else {
                        swal({title: '失败', text: res.message, icon: 'error'});
                    }
                },
                error: function() {
                    swal({title: '错误', text: '服务器异常', icon: 'error'});
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html('开始导入');
                }
            });
        });
JS;
    }
}
