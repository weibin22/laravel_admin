<?php

namespace App\Admin\Controllers;

use App\Models\BoxModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use App\Models\RedeemVoucherItemModel;
use App\Models\RedeemVoucherModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Layout\Content;
use Dcat\EasyExcel\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RedeemVoucherController extends BaseController
{
    protected $title = '兑换券管理';

    protected function grid()
    {
        return Grid::make(RedeemVoucherModel::with(['items']), function (Grid $grid) {
            $grid->column('id', 'ID')->sortable();
            $grid->column('batch_no', '批量编号')->copyable();
            $grid->column('code', '兑换码')->copyable();
            $grid->column('title', '名称');
            $grid->column('items', '奖励')->display(function ($items) {
                if (empty($items)) {
                    return '';
                }
                return collect($items)->map(function ($item) {
                    $type = RedeemVoucherItemModel::$rewardTypeMap[$item['reward_type'] ?? 0] ?? '未知';
                    return $type . '：' . ($item['reward_name'] ?? '') . ' × ' . ($item['reward_number'] ?? 1);
                })->implode('<br>');
            });
            $grid->column('status', '状态')->using(RedeemVoucherModel::$statusMap)->label([
                RedeemVoucherModel::STATUS_DISABLED => 'default',
                RedeemVoucherModel::STATUS_UNUSED => 'success',
                RedeemVoucherModel::STATUS_CLAIMED => 'primary',
                RedeemVoucherModel::STATUS_CANCELLED => 'danger',
            ]);
            $grid->column('user_id', '领取用户ID');
            $grid->column('claimed_at', '领取时间');
            $grid->column('end_at', '过期时间')->display(function ($value) {
                return $value ?: '永不过期';
            });
            $grid->column('created_at', '创建时间');

            $grid->model()->orderByDesc('id')->paginate(20);
            $grid->scrollbarX();
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableDeleteButton();
            $grid->tools(function (Grid\Tools $tools) {
                $tools->append('<a class="btn btn-primary" href="redeem_voucher_lst/batch-create">批量创建</a>');
                $tools->append('<a class="btn btn-success" href="redeem_voucher_lst/export" target="_blank">导出当前兑换券</a>');
            });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like('code', '兑换码');
                $filter->like('batch_no', '批量编号');
                $filter->like('title', '名称');
                $filter->equal('status', '状态')->select(RedeemVoucherModel::$statusMap);
                $this->filter_user($filter);
            });
        });
    }

    protected function form()
    {
        $self = $this;

        return Form::make(RedeemVoucherModel::with('items'), function (Form $form) use ($self) {
            $form->display('id', 'ID');
            $form->text('code', '兑换码')
                ->help('留空自动生成随机兑换码；保存后不建议修改')
                ->saving(function ($value) {
                    return RedeemVoucherController::normalizeCode(RedeemVoucherController::scalarValue($value)) ?: RedeemVoucherController::generateUniqueCode();
                })
                ->rules('nullable|max:32');
            $form->text('title', '名称')->saving(fn($value) => RedeemVoucherController::scalarValue($value))->required();
            $form->radio('status', '状态')->options(RedeemVoucherModel::$statusMap)->default(RedeemVoucherModel::STATUS_UNUSED)->saving(fn($value) => (int)RedeemVoucherController::scalarValue($value))->required();
            $form->datetime('end_at', '过期时间')
                ->help('留空表示永不过期')
                ->saving(fn($value) => RedeemVoucherController::scalarValue($value) ?: null);
            $form->textarea('remark', '备注')->saving(fn($value) => RedeemVoucherController::scalarValue($value));

            // 官方 hasMany 用法：主模型 with('items')，子模型配置 fillable，由 Dcat 保存关联。
            $form->hasMany('items', '奖励明细', function (Form\NestedForm $form) {
                $form->select('reward_type', '奖励类型')
                    ->options(RedeemVoucherItemModel::$rewardTypeMap)
                    ->attribute('data-voucher-type-select', '1')
                    ->saving(fn($value) => (int)RedeemVoucherController::scalarValue($value))
                    ->required();
                $form->select('reward_id', '具体奖励')
                    ->attribute('data-voucher-target-select', '1')
                    ->saving(fn($value) => (int)RedeemVoucherController::scalarValue($value))
                    ->required();
                $form->number('reward_number', '数量')
                    ->default(1)
                    ->min(1)
                    ->saving(fn($value) => max(1, (int)RedeemVoucherController::scalarValue($value)))
                    ->required();
            })->useTable();

            $form->hidden('batch_no')->default('')->saving(fn($value) => RedeemVoucherController::scalarValue($value));
            $form->hidden('user_id')->default(0)->saving(fn($value) => (int)RedeemVoucherController::scalarValue($value));
            $form->hidden('claimed_at');
            $form->hidden('start_at')->saving(fn() => null);

            $form->saving(function (Form $form) {
                if ($form->isEditing()) {
                    $voucher = RedeemVoucherModel::find($form->getKey());
                    if ($voucher && (int)$voucher->status === RedeemVoucherModel::STATUS_CLAIMED) {
                        return $form->response()->error('已领取兑换券不允许编辑');
                    }
                }

                $code = RedeemVoucherController::normalizeCode(RedeemVoucherController::scalarValue(request()->input('code')));
                if ($code) {
                    $exists = RedeemVoucherModel::query()
                        ->where('code', $code)
                        ->when($form->isEditing(), fn($q) => $q->where('id', '<>', $form->getKey()))
                        ->exists();
                    if ($exists) {
                        return $form->response()->error('兑换码已存在');
                    }
                }

                $items = collect(request()->input('items', []))
                    ->map(fn($item) => RedeemVoucherController::arrayValue($item))
                    ->filter(fn($item) => !empty($item) && empty($item['_remove_'] ?? null))
                    ->values();
                if ($items->isEmpty()) {
                    return $form->response()->error('请至少配置一个奖励');
                }

                foreach ($items as $item) {
                    $type = (int)RedeemVoucherController::scalarValue($item['reward_type'] ?? 0);
                    $rewardId = (int)RedeemVoucherController::scalarValue($item['reward_id'] ?? 0);
                    if (!RedeemVoucherController::rewardInfo($type, $rewardId)) {
                        return $form->response()->error('奖励不存在或类型错误');
                    }
                }
            });



            $form->saved(function (Form $form) {
                $voucher = RedeemVoucherModel::with('items')->find($form->getKey());
                if (!$voucher) {
                    return;
                }

                foreach ($voucher->items as $item) {
                    $info = RedeemVoucherController::rewardInfo((int)$item->reward_type, (int)$item->reward_id);
                    if (!$info) {
                        continue;
                    }
                    $item->reward_name = $info['name'];
                    $item->reward_image = $info['image'];
                    $item->reward_number = max(1, (int)$item->reward_number);
                    $item->save();
                }
            });

            $self->appendRewardSelectScript($form);
            (new PublicController())->public_form($form);
        });
    }

    public function batchCreate(Content $content)
    {
        return $content->title($this->title)->description('批量创建')->body($this->batchForm());
    }

    protected function batchForm()
    {
        $self = $this;

        return Form::make(new RedeemVoucherModel(), function (Form $form) use ($self) {
            $form->text('title', '名称')->required();
            $form->number('create_count', '生成数量')->default(1)->min(1)->max(10000)->required();
            $form->datetime('end_at', '过期时间')->help('留空表示永不过期');
            $form->radio('status', '状态')->options([
                RedeemVoucherModel::STATUS_UNUSED => '未领取',
                RedeemVoucherModel::STATUS_DISABLED => '禁用',
            ])->default(RedeemVoucherModel::STATUS_UNUSED)->required();
            $form->textarea('remark', '备注')->saving(fn($value) => RedeemVoucherController::scalarValue($value));
            $form->hidden('batch_no')->default('RV' . strtoupper(bin2hex(random_bytes(8))))->saving(fn($value) => RedeemVoucherController::scalarValue($value) ?: ('RV' . strtoupper(bin2hex(random_bytes(8)))));
            $form->hidden('code')->default(RedeemVoucherController::generateUniqueCode())->saving(function ($value) {
                $code = RedeemVoucherController::normalizeCode(RedeemVoucherController::scalarValue($value));
                return ($code && !RedeemVoucherModel::query()->where('code', $code)->exists()) ? $code : RedeemVoucherController::generateUniqueCode();
            });
            $form->hidden('user_id')->default(0)->saving(fn($value) => (int)RedeemVoucherController::scalarValue($value));
            $form->hidden('claimed_at')->saving(fn() => null);
            $form->hidden('start_at')->saving(fn() => null);
            // 页面仍使用 hasMany 渲染明细；提交保存时忽略 items，避免 Dcat 将 Fluent 明细对象写入 SQL。
            $form->hasMany('items', '奖励明细', function (Form\NestedForm $form) {
                $form->select('reward_type', '奖励类型')
                    ->options(RedeemVoucherItemModel::$rewardTypeMap)
                    ->attribute('data-voucher-type-select', '1')
                    ->required();
                $form->select('reward_id', '具体奖励')
                    ->attribute('data-voucher-target-select', '1')
                    ->required();
                $form->number('reward_number', '数量')->default(1)->min(1)->required();
            })->useTable();
            // 批量创建由下面事务手动入库，不让 Dcat 自动保存临时字段。
            $form->ignore(['items', 'create_count']);

            $form->submitted(function (Form $form) {
                $form->input([
                    '_batch_create_count' => RedeemVoucherController::scalarValue($form->input('create_count')),
                    '_batch_items' => $form->input('items') ?: [],
                    'batch_no' => RedeemVoucherController::scalarValue($form->input('batch_no')) ?: ('RV' . strtoupper(bin2hex(random_bytes(8)))),
                    'code' => RedeemVoucherController::generateUniqueCode(),
                    'user_id' => 0,
                    'claimed_at' => null,
                    'start_at' => null,
                ]);
            });

            $form->saving(function (Form $form) {
                $inputs = $form->input();
                $count = (int)RedeemVoucherController::scalarValue($inputs['_batch_create_count'] ?? 0);
                if ($count < 1 || $count > 10000) {
                    return $form->response()->error('生成数量必须在 1~10000 之间');
                }

                $items = RedeemVoucherController::cleanRewardItems($inputs['_batch_items'] ?? []);
                if (empty($items)) {
                    return $form->response()->error('请至少配置一个奖励');
                }

                $batchNo = RedeemVoucherController::scalarValue($inputs['batch_no'] ?? '') ?: ('RV' . strtoupper(bin2hex(random_bytes(8))));
                $endAt = RedeemVoucherController::scalarValue($inputs['end_at'] ?? '') ?: null;
                $title = RedeemVoucherController::scalarValue($inputs['title'] ?? '');
                $status = (int)RedeemVoucherController::scalarValue($inputs['status'] ?? RedeemVoucherModel::STATUS_UNUSED);
                $remark = RedeemVoucherController::scalarValue($inputs['remark'] ?? '');

                DB::transaction(function () use ($count, $items, $batchNo, $endAt, $title, $status, $remark) {
                    for ($i = 0; $i < $count; $i++) {
                        $voucher = RedeemVoucherModel::create([
                            'batch_no' => $batchNo,
                            'code' => RedeemVoucherController::generateUniqueCode(),
                            'title' => $title,
                            'status' => $status,
                            'user_id' => 0,
                            'claimed_at' => null,
                            'start_at' => null,
                            'end_at' => $endAt,
                            'remark' => $remark,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        RedeemVoucherController::createRewardItems($voucher->id, $items);
                    }
                });

                return $form->response()->success('批量创建成功，生成数量：' . $count . '，批量编号：' . $batchNo)->redirect('redeem_voucher_lst?batch_no=' . $batchNo);
            });

            $self->appendRewardSelectScript($form);
            (new PublicController())->public_form($form);
        });
    }

    public function export(Request $request)
    {
        $query = RedeemVoucherModel::with(['items'])->orderByDesc('id');
        if ($request->filled('batch_no')) {
            $query->where('batch_no', 'like', '%' . $request->get('batch_no') . '%');
        }
        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . $request->get('code') . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', (int)$request->get('status'));
        }

        $rows = $query->get()->map(function (RedeemVoucherModel $voucher) {
            $items = $voucher->items->map(function ($item) {
                $type = RedeemVoucherItemModel::$rewardTypeMap[$item->reward_type] ?? '未知';
                return $type . '：' . $item->reward_name . ' × ' . $item->reward_number;
            })->implode("\n");
            return [
                $voucher->id,
                $voucher->batch_no,
                $voucher->code,
                $voucher->title,
                RedeemVoucherModel::$statusMap[$voucher->status] ?? $voucher->status,
                $items,
                $voucher->user_id,
                $voucher->claimed_at,
                $voucher->end_at ?: '永不过期',
                $voucher->remark,
            ];
        })->toArray();

        return Excel::export($rows)->headings(['ID', '批量编号', '兑换码', '名称', '状态', '奖励', '领取用户ID', '领取时间', '过期时间', '备注'])->download('兑换券_' . date('YmdHis') . '.xlsx');
    }

    public function options(Request $request)
    {
        $type = (int)$request->get('q');
        $data = match ($type) {
            RedeemVoucherItemModel::TYPE_PICTURE => PictureModel::orderByDesc('id')->get(['id', 'name as text'])->toArray(),
            RedeemVoucherItemModel::TYPE_PROP => PropModel::orderByDesc('id')->get(['id', 'name as text'])->toArray(),
            RedeemVoucherItemModel::TYPE_BOX => BoxModel::orderByDesc('id')->get(['id', 'name as text'])->toArray(),
            RedeemVoucherItemModel::TYPE_POINTS => [['id' => 1, 'text' => '积分']],
            default => [],
        };
        return response()->json($data);
    }


    public static function cleanRewardItems($items): array
    {
        return collect($items)
            ->map(fn($item) => RedeemVoucherController::arrayValue($item))
            ->filter(fn($item) => !empty($item) && empty($item['_remove_'] ?? null))
            ->map(function ($item) {
                $type = (int)RedeemVoucherController::scalarValue($item['reward_type'] ?? 0);
                $rewardId = (int)RedeemVoucherController::scalarValue($item['reward_id'] ?? 0);
                $number = max(1, (int)RedeemVoucherController::scalarValue($item['reward_number'] ?? 1));
                $info = RedeemVoucherController::rewardInfo($type, $rewardId);
                if (!$info) {
                    throw new \InvalidArgumentException('奖励不存在或类型错误');
                }
                return [
                    'reward_type' => $type,
                    'reward_id' => $rewardId,
                    'reward_name' => $info['name'],
                    'reward_image' => $info['image'],
                    'reward_number' => $number,
                ];
            })
            ->values()
            ->toArray();
    }

    public static function createRewardItems(int $voucherId, array $items): void
    {
        foreach ($items as $item) {
            $item['voucher_id'] = $voucherId;
            $item['created_at'] = now();
            $item['updated_at'] = now();
            RedeemVoucherItemModel::create($item);
        }
    }

    public static function scalarValue($value): string
    {
        if ($value instanceof \Illuminate\Support\Fluent) {
            $value = $value->getAttributes();
        }

        if (is_array($value)) {
            foreach (['value', 'text', 'id', 0] as $key) {
                if (array_key_exists($key, $value)) {
                    return RedeemVoucherController::scalarValue($value[$key]);
                }
            }
            $first = reset($value);
            return $first === false ? '' : RedeemVoucherController::scalarValue($first);
        }

        if (is_object($value)) {
            return '';
        }

        return trim((string)$value);
    }

    public static function arrayValue($value): array
    {
        if ($value instanceof \Illuminate\Support\Fluent) {
            return $value->getAttributes();
        }

        return is_array($value) ? $value : [];
    }

    public static function rewardInfo(int $type, int $id): ?array
    {
        if ($type === RedeemVoucherItemModel::TYPE_POINTS) {
            return ['name' => '积分', 'image' => ''];
        }

        $model = match ($type) {
            RedeemVoucherItemModel::TYPE_PICTURE => PictureModel::find($id, ['id', 'name', 'image']),
            RedeemVoucherItemModel::TYPE_PROP => PropModel::find($id, ['id', 'name', 'image']),
            RedeemVoucherItemModel::TYPE_BOX => BoxModel::find($id, ['id', 'name', 'image']),
            default => null,
        };

        if (!$model) {
            return null;
        }
        return ['name' => $model->name, 'image' => $model->image ?? ''];
    }

    public static function generateUniqueCode(): string
    {
        for ($i = 0; $i < 20; $i++) {
            $code = 'GM' . RedeemVoucherController::randomString(14);
            if (!RedeemVoucherModel::query()->where('code', $code)->exists()) {
                return $code;
            }
        }
        throw new \RuntimeException('生成兑换码失败，请重试');
    }

    public static function randomString(int $length): string
    {
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, $max)];
        }
        return $code;
    }

    public static function normalizeCode(string $code): string
    {
        return strtoupper(str_replace([' ', '-'], '', trim($code)));
    }

    protected function appendRewardSelectScript(Form $form): void
    {
        $form->html(<<<'HTML'
<script>
(function() {
    function loadOptions($typeSelect) {
        if (!$typeSelect || !$typeSelect.length) return;
        const $group = $typeSelect.closest('tr').length ? $typeSelect.closest('tr') : $typeSelect.parents('.fields-group');
        const $target = $group.find('[data-voucher-target-select]');
        if (!$target.length) return;
        const type = $typeSelect.val();
        $target.empty().prop('disabled', true).append('<option value="">加载中...</option>');
        fetch('/admin/redeem_voucher_lst/options?q=' + type, { credentials: 'same-origin' })
            .then(r => r.json())
            .then(data => {
                $target.empty().append('<option value="">请选择</option>');
                if (data && data.length) {
                    data.forEach(item => $target.append(`<option value="${item.id}">${item.text}</option>`));
                } else {
                    $target.append('<option value="">无数据</option>');
                }
            })
            .catch(() => $target.empty().append('<option value="">加载失败</option>'))
            .finally(() => $target.prop('disabled', false));
    }

    function bindVoucherRewardSelect() {
        $(document).off('change.voucherReward').on('change.voucherReward', '[data-voucher-type-select]', function() {
            loadOptions($(this));
        });
        $(document).off('click.voucherRewardAdd').on('click.voucherRewardAdd', '.has-many-items .add, .has-many-add', function() {
            setTimeout(() => $('[data-voucher-type-select]').each(function() {
                if (this.value && !$(this).data('voucherLoaded')) {
                    $(this).data('voucherLoaded', 1);
                    loadOptions($(this));
                }
            }), 300);
        });
    }
    $(function() { bindVoucherRewardSelect(); $(document).on('pjax:complete', bindVoucherRewardSelect); });
})();
</script>
HTML);
    }
}
