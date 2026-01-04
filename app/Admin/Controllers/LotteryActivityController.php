<?php

namespace App\Admin\Controllers;

use App\Models\BoxModel;
use App\Models\LotteryActivityModel;
use App\Models\LotteryPrizeModel;
use App\Models\PhysicalGoodModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\EasyExcel\Excel;
use Illuminate\Http\Request;

class LotteryActivityController extends AdminController
{
    protected $title = "转盘抽奖";
    protected function grid()
    {
        return Grid::make(LotteryActivityModel::with(['prizes']), function (Grid $grid) {
            $grid->model()->orderByDesc('id');
            $grid->disableActions();
            // 下面这三行就是你要的终极禁用！
            $grid->disableViewButton();   // 禁止「查看」
            $grid->disableEditButton();   // 禁止「编辑」
            $grid->disableDeleteButton(); // 禁止「删除」

            // 可选：连快速编辑、批量删除也一起禁
            $grid->disableQuickEditButton();
            $grid->disableBatchDelete();

            $grid->column('id')->sortable();
            $grid->column('name')->editable();
            $grid->column('type', '类型')->display(function ($type) {
                $map = [
                    LotteryActivityModel::TYPE_NAMELIST  => '名单',
                    LotteryActivityModel::TYPE_POINTS     => '积分',
                    LotteryActivityModel::TYPE_ACTIVITY   => '拉新活动',
                ];

                return $map[$type] ?? '未知';
            });
            $grid->column('start_at', '开始时间')->display(fn($v) => $v?->format('Y-m-d H:i'));
            $grid->column('end_at', '结束时间')->display(fn($v) => $v?->format('Y-m-d H:i'));
            $grid->column('max_draws_per_user', '用户总次数限制')->editable();
            $grid->column('max_draws_per_day', '用户每日次数限制')->editable();
            $grid->column('sent_total', '已发放总数量')->display(function () {
                // prizes 已通过 with 预加载
                return $this->prizes->sum(function ($prize) {
                    return $prize->stock - $prize->current_stock;
                });
            });
            $grid->column('status', '状态')->switch();
            $grid->column('查看', '奖品列表')
                ->expand(function () {
                    $prizes = $this->prizes()->orderBy('sort')->get();
                    return view('admin.lottery.prize-inline', compact('prizes'))->render();
                })->style('white-space: normal;');

            $grid->quickSearch(['id', 'name']);
            $grid->enableDialogCreate();
            $grid->column('export', '导出奖品')->display(function () {
                $url = admin_url("lottery_prize/prize_export?id={$this->id}");
                return "<a href='{$url}' class='btn btn-sm btn-primary'" . 'onclick="event.preventDefault(); event.stopPropagation(); window.open(this.href, \'_blank\'); return false;"' . ">导出</a>";
            });

            // $grid->showQuickEditButton();
        });
    }

    public function prizeExport(Request $request)
    {
        $activityId = $request->get('id');

        if (!$activityId) {
            return admin_error('缺少活动 ID');
        }


        $prizes = LotteryPrizeModel::with('activity')->where('activity_id', $activityId)
            ->orderBy('id')
            ->get()->map(function ($prize) {
                return [$prize->activity->name, $prize->name,  $prize->target_name, $prize->target_num, $prize->stock, $prize->stock - $prize->current_stock, $prize->current_stock];
            })
            ->toArray();
        if (!$prizes) {
            return admin_error("活动 {$activityId} 暂无奖品数据");
        }

        $fileName = "活动{$activityId}奖品列表_" . time() . ".xlsx";
        return Excel::export($prizes)->headings(['活动名', '奖项名', '奖励名称', '奖励数量', '奖项库存', '发送奖项数量', '剩余奖项数量'])->download($fileName);
    }

    protected function detail($id)
    {
        return Show::make($id, new LotteryActivityModel(['prizes']), function (Show $show) {
            $show->field('id');
            $show->field('name');
            $show->field('description')->as(fn($v) => $v ?: '-');
            $show->field('start_at');
            $show->field('end_at');
            $show->field('max_draws_per_user');
            $show->field('max_draws_per_day');
            $show->field('status')->using([1 => '启用', 0 => '禁用']);

            $show->prizes('奖品列表', function ($prize) {
                $prize->field('name');
                $prize->field('type_label', '类型');
                $prize->field('target_name');
                $prize->field('target_image')->image('', 60, 60);
                $prize->field('target_num');
                $prize->field('stock');
                $prize->field('sort');
                $prize->field('status')->using([1 => '启用', 0 => '禁用']);
            });
        });
    }

    protected function form()
    {
        return Form::make(LotteryActivityModel::with(['prizes']), function (Form $form) {
            $form->text('name', '活动名称')->required();
            $form->textarea('description', '活动描述');
            $form->datetime('start_at', '开始时间')->required();
            $form->datetime('end_at', '结束时间')->required();
            $form->number('max_draws_per_user', '总抽奖次数上限')
                ->help('0 表示不限制')
                ->default(0);
            $form->number('max_draws_per_day', '每日抽奖次数上限')
                ->help('0 表示不限制')
                ->default(0);
            $form->select('type', "资格判定")->options([1 => "名单", 2 => "星火", 3 => "拉新"])->default(1);
            $form->number('consume', '数量')
                ->help('资格判定方式是为星火时，该项为消耗星火;为拉新时，该项为拉新人数')
                ->default(0);
            $form->switch('status', '状态')->default(1);

            $form->hasMany('prizes', '奖品配置', function (Form\NestedForm $form) {
                $form->text('name', '奖品名称')->required();

                $form->select('type', '奖品类型')
                    ->options(LotteryPrizeModel::TYPE_MAP)
                    ->default(0)
                    ->attribute('data-type-select', '1')
                    ->help('空奖请设为 谢谢参与');

                $form->select('target_id', '具体奖励')
                    ->options([1 => '谢谢参与'])->default(1)
                    ->attribute('data-target-select', '1')
                    ->required();

                $form->number('target_num', '发放数量')->default(1)->min(1);
                $form->number('stock', '库存')->default(0)->min(0);
                // $form->number('current_stock', '当前库存')->disable()
                //     ->saving(function ($value) {
                //         // 永远同步为 stock 的值，防止有人手动改
                //         return $this->stock ?? 0;
                //     });
            })->useTable();

            // 自定义复杂校验
            // saving：把清洗后的数据存 session
            $form->saving(function (Form $form) {
                if (request()->ajax() && request()->input('_inline_edit_') == 1) {
                    // 快速编辑时，只更新数字字段，其他全部忽略
                    $form->only(['max_draws_per_user', 'max_draws_per_day']);
                    return;
                }
                if ($form->isEditing()) {
                    // 编辑时执行
                    return;
                }
                $prizes = collect($form->prizes ?? [])
                    ->filter(fn($p) => !empty($p) && empty($p['_remove_'] ?? null))
                    ->values();

                if ($prizes->isEmpty()) {
                    return $form->response()->error('请至少配置一个奖品');
                }

                $cleaned = $prizes->map(function ($prize, $i) {
                    $type = $prize['type'] ?? 0;
                    if (in_array($type, [0, 5])) {
                        $prize['target_name'] = $type == 0 ? '谢谢参与' : '星火';
                        $prize['target_image'] = null;
                        return $prize;
                    }
                    $info = match ((int)$type) {
                        1 => PictureModel::find($prize['target_id'] ?? 0, ['id', 'name', 'image']),
                        2 => PropModel::find($prize['target_id'] ?? 0, ['id', 'name', 'image']),
                        3 => BoxModel::find($prize['target_id'] ?? 0, ['id', 'name', 'image']),
                        4 => PhysicalGoodModel::find($prize['target_id'] ?? 0, ['id', 'name', 'cover_image as image']),
                        default => null,
                    };

                    $prize['target_name'] = $info?->name ?? null;
                    $prize['target_image'] = $info?->image ?? null;

                    return $prize;
                });

                if ($form->start_at >= $form->end_at) {
                    return $form->response()->error('开始时间必须早于结束时间');
                }

                // 改用 session 传递
                session()->flash('prizes_cleaned_for_lottery', $cleaned->toArray());

                return; // 放行保存
            });


            // saved：从 session 取数据
            $form->saved(function (Form $form, $result) {
                $prizes = collect(session('prizes_cleaned_for_lottery', []));

                // 用完就清除
                session()->forget('prizes_cleaned_for_lottery');

                if ($prizes->isEmpty()) return;

                $activityId = $form->isCreating() ? $result : $form->getKey();
                $activity = LotteryActivityModel::find($activityId);

                if (!$activity) return;

                $activity->prizes()->delete();

                $prizes->map(function ($prize, $i) use ($activity) {
                    $prize['activity_id'] = $activity->id;
                    $prize['current_stock'] = $prize['stock'] ?? 0;
                    // $prize['sort'] = $i + 1;
                    return $prize;
                })->each(fn($p) => LotteryPrizeModel::create($p));

                // $activity->update([
                //     'total_stock' => $prizes->sum('stock'),
                //     'prize_count' => $prizes->count(),
                // ]);
            });


            // 关键：在这里注入 JS！
            $form->html('
<script>
(function() {
    const debug = false;

    function debounce(fn, wait) {
        let timeout;
        return function() {
            const ctx = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => fn.apply(ctx, args), wait);
        };
    }

    function loadOptions($typeSelect) {
        if (!$typeSelect?.length) return;
        const $group = $typeSelect.closest("tr").length ? $typeSelect.closest("tr") : $typeSelect.parents(".fields-group");
        const $target = $group.find("[data-target-select]");
        if (!$target.length) return;

        const type = $typeSelect.val();


        $target.empty().prop("disabled", true).append("<option value=\'\'>加载中...</option>");

        fetch("/admin/lottery_prize/options?q=" + type, { credentials: "same-origin" })
            .then(r => { if (!r.ok) throw r; return r.json(); })
            .then(data => {
                $target.empty().append("<option value=\'\'>请选择</option>");
                if (data && data.length > 0) {
                    data.forEach(item => $target.append(`<option value="${item.id}">${item.text}</option>`));
                } else {
                    $target.append("<option value=\'\'>无数据</option>");
                }
            })
            .catch(() => $target.empty().append("<option value=\'\'>加载失败</option>"))
            .finally(() => $target.prop("disabled", false));
    }

    function bind() {
        $(document).off(".prizeType").off("click.prizeAdd");
        $(document).on("change.prizeType", "[data-type-select]", debounce(function() { loadOptions($(this)); }, 150));
        $(document).on("click.prizeAdd", ".has-many-prizes .add, .has-many-add", function() {
            setTimeout(() => $("[data-type-select]").not(".bound").addClass("bound").filter(function() { return this.value; }).each(function() { loadOptions($(this)); }), 350);
        });

        setTimeout(() => $("[data-type-select]").not(".bound").addClass("bound").filter(function() { return this.value; }).each(function() { loadOptions($(this)); }), 500);
    }

    $(function() { bind(); $(document).on("pjax:complete", bind); });
})();
</script>
');
        });
    }

    public function options(Request $request)
    {
        $type = $request->get('q');
        $data = match ((int)$type) {
            0 => [['id' => 1, 'text' => '谢谢参与']],
            1 => PictureModel::orderByDesc('id')->get(['id', 'name as text'])->toArray(),
            2 => PropModel::get(['id', 'name as text'])->toArray(),
            3 => BoxModel::get(['id', 'name as text'])->toArray(),
            4 => PhysicalGoodModel::get(['id', 'name as text'])->toArray(),
            5 => [['id' => 1, 'text' => '星火']],
            default => []
        };

        return response()->json($data);
    }
}
