<?php

namespace App\Admin\Controllers;

use App\Models\BoxModel;
use App\Models\PassportLevelModel;
use App\Models\PassportModel;
use App\Models\PassportRewardModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class PassportController extends BaseController
{
    protected function grid(): Grid
    {
        return Grid::make(new PassportModel(), function (Grid $grid) {
            // 预加载嵌套关系
            $grid->model()->with(['levels.rewards']);

            $grid->column('id', 'ID');
            $grid->column('title', '通行证名称');
            $grid->column('season', '赛季号');
            $grid->column('price', '售价');
            $grid->column('image', '封面图片')->image();
            $grid->column('type', '类型')->display(function ($type) {
                return $type == 1 ? '大众通行证' : '高级通行证';
            });
            $grid->column('status', '状态')->display(function ($status) {
                return $status == 1 ? '启用' : '未启用';
            });
            $grid->column('start_time', '开始时间')->display(function ($value) {
                return Carbon::createFromTimestamp($value)->toDateTimeString();
            });
            $grid->column('end_time', '结束时间')->display(function ($value) {
                return Carbon::createFromTimestamp($value)->toDateTimeString();
            });
            $grid->column('levels', '等级数')->display(function ($levels) {
                return count($levels);
            });
            // $grid->column('rewards', '奖励数')->display(function ($levels) {
            //     $count = 0;
            //     foreach ($levels as $level) {
            //         $count += count($level->rewards);
            //     }
            //     return $count;
            // });
            $grid->column('created_at', '创建时间')->display(function ($val) {
                return $val->format('Y-m-d H:i:s');
            });
            $grid->column('updated_at', '更新时间')->display(function ($value) {
                return $value->format('Y-m-d H:i:s');
            });
        });
    }

    protected function form(): Form
    {
        return Form::make(PassportModel::with('levels.rewards'), function (Form $form) {

            // 通行证基础信息（保留你原来的时间字段逻辑）
            $form->text('title', '通行证名')->required()->rules('string|max:100');
            $form->number('season', '赛季号')->required()->rules('integer|min:1');
            $form->decimal('price', '价格')->required()->rules('numeric|min:0');
            $form->image('image', '图片')->uniqueName()->autoUpload()->url('public_lst/upload_info')->required();
            $form->datetime('start_time', '开始时间')
                ->customFormat(function ($v) {
                    return $v ? date('Y-m-d H:i:s', $v) : '';
                })
                ->saving(function ($v) {
                return strtotime($v);
                })
                ->required()
                ->rules('date');
            $form->datetime('end_time', '结束时间')
                ->customFormat(function ($v) {
                    return $v ? date('Y-m-d H:i:s', $v) : '';
                })
                ->saving(function ($v) {
                return strtotime($v);
                })
                ->required()
                ->rules('date|after:start_time');
            $form->select('type', '类型')->options(PassportModel::TYPE_INFO)->required()->rules('in:1,2');
            $form->hidden('status')->value(1);

            // 等级关联
            $form->hasMany('levels', '等级', function (Form\NestedForm $levelForm) {
                $levelForm->number('level', '等级')->required()->rules('integer|min:1');
                $levelForm->number('exp_required', '需要经验')->required()->rules('integer|min:0');

                // 奖励关联（useTable 保留你原来的 JS 触发逻辑）
                $levelForm->hasMany('rewards', '奖励', function (Form\NestedForm $rewardForm) {
                    $rewardForm->select('reward_category', '类型')
                        ->options(PassportRewardModel::TYPE_INFO)
                        ->attribute('class', 'reward-category')
                        ->required()->rules('in:1,2,3,4,5');
                    $rewardForm->select('reward_ref_id', '奖励')
                        ->options([])
                        ->attribute('class', 'reward-ref')
                        ->required()->rules('integer|min:1');
                    $rewardForm->number('reward_amount', '数量')->default(1)->required()->rules('integer|min:1');
                })->useTable();
                // levelForm saved 钩子，内层 rewards 保存
            });

            // 外层 saved 钩子，手动保存 rewards
            $form->saved(function (Form $form) {
                $passportId = $form->getKey(); // 当前 Passport ID
                $passport = PassportModel::with('levels.rewards')->find($passportId);
                $levels = $passport->levels; // 真实 Eloquent Collection
                $levelIds = array_column($levels->toArray(), 'id', 'level');
                $levelsInput = collect($form->input('levels'))->values();

                foreach ($levelsInput as $levelInput) {
                    if (isset($levelInput['_remove_']) && $levelInput['_remove_'] == 1) continue;

                    if (!empty($levelInput['id'])) {
                        // 编辑已有 level
                        $level = PassportLevelModel::find($levelInput['id']);
                        $level->update([
                            'level' => $levelInput['level'] ?? 1,
                            'exp_required' => $levelInput['exp_required'] ?? 0,
                        ]);
                    } else {
                        if (!isset($levelIds[$levelInput['level']])) continue;
                        $level_id = $levelIds[$levelInput['level']];
                    }

                    // 保存 rewards
                    $rewardsInput = $levelInput['rewards'] ?? [];
                    foreach ($rewardsInput as $rewardData) {
                        Log::info('Processing reward data: ' . json_encode($rewardData));
                        if (isset($rewardData['_remove_']) && $rewardData['_remove_'] == 1) continue;
                        if (!empty($rewardData['id'])) {
                            // 编辑已有 reward
                            PassportRewardModel::find($rewardData['id'])->update([
                                'level_id'        => $level->id,
                                'reward_category' => $rewardData['reward_category'] ?? null,
                                'reward_ref_id'   => $rewardData['reward_ref_id'] ?? null,
                                'reward_amount'   => $rewardData['reward_amount'] ?? 1,
                            ]);
                        } else {
                            Log::info('Creating new reward for level_id: ' . var_export([
                                'passportId'    => $passportId,
                                'level_id'        => $level_id,
                                'reward_category' => $rewardData['reward_category'] ?? null,
                                'reward_ref_id'   => $rewardData['reward_ref_id'] ?? null,
                                'reward_amount'   => $rewardData['reward_amount'] ?? 1,
                            ]));
                            // 新增 reward
                            PassportRewardModel::create([
                                'passport_id'    => $passportId,
                                'level_id'        => $level_id,
                                'reward_category' => $rewardData['reward_category'] ?? null,
                                'reward_ref_id'   => $rewardData['reward_ref_id'] ?? null,
                                'reward_amount'   => $rewardData['reward_amount'] ?? 1,
                            ]);
                        }
                    }
                }
            });

            // 注入自定义 JS（保留你原来的联动逻辑）
            $form->html('
<script>
function debounce(fn, wait) {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => fn.apply(this, args), wait);
    };
}
function bindRewardCategoryChange() {
    console.log("绑定 change 事件");
    $(document).off("change.rewardCategory").on("change.rewardCategory", "select[class*=\'field_reward_category\'], select[class*=\'field-reward_category\']", debounce(function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $row = $(this).closest("tr");
        var category = $(this).val();
        console.log("change事件触发，category=", category);
        var $rewardSelect = $row.find("select[class*=\'field_reward_ref_id\'], select[class*=\'field-reward_ref_id\']");
        $rewardSelect.empty().append("<option value=\'\'>加载中...</option>");
        if (!category) {
            $rewardSelect.empty().append("<option value=\'\'>请选择</option>");
            return;
        }
        fetch("/admin/passport_lst/reward_options?q=" + encodeURIComponent(category), { method: "GET" })
            .then(response => response.json())
            .then(function(data) {
                // $rewardSelect.empty().append("<option value=\'\'>请选择</option>");
                $rewardSelect.empty();
                $.each(data, function(_, item) {
                    $rewardSelect.append($("<option>").val(item.id).text(item.text));
                });
            })
            .catch(error => {
                console.error("加载奖励选项失败:", error);
                $rewardSelect.empty().append("<option value=\'\'>加载失败</option>");
            });
    }, 300));
}
bindRewardCategoryChange();
$(document).on("pjax:complete", bindRewardCategoryChange);
</script>
');
        });
    }








    /*     protected function form(): Form
{
    return Form::make(new PassportModel(), function (Form $form) {
        $form->select('reward_category', '类型')
            ->options([
                1 => '藏品',
                2 => '道具',
                3 => '盲盒',
                4 => '每月优先购次数',
                5 => '手续费折扣',
            ])
            ->load('reward_ref_id', admin_url('passport_lst/reward_options'))
            ->required();

        $form->select('reward_ref_id', '奖励')->options([])->required();
    });
} */
    protected function detail($id): Show
    {
        return Show::make($id, PassportModel::with('levels.rewards'), function (Show $show) {
            $show->field('id');
            $show->field('title');
            $show->field('season');
            $show->field('price');
            $show->field('image')->image();
            $show->field('start_time')->as(fn($v) => date('Y-m-d H:i:s', $v));
            $show->field('end_time')->as(fn($v) => date('Y-m-d H:i:s', $v));

            $show->levels('等级', function ($level) {
                $level->field('level');
                $level->field('exp_required');
                $level->rewards('奖励', function ($reward) {
                    $reward->field('reward_category')->using([1 => '积分', 2 => '道具', 3 => '虚拟产品']);
                    $reward->field('reward_ref_id');
                    $reward->field('reward_amount');
                });
            });
        });
    }
    public function rewardOptions(Request $request)
    {
        $category = $request->get('q'); // reward_category 值

        switch ($category) {
            case 1: // 藏品
                $data = PictureModel::orderByDesc('id')
                    ->get(['id', 'name as text'])
                    ->toArray();
                break;
            case 2: // 道具
                $data = PropModel::get(['id', 'name as text'])->toArray();
                break;
            case 3: // 盲盒
                $data = BoxModel::get(['id', 'name as text'])->toArray();
                break;
            case 4:
                $data = [['id' => 1, 'text' => '每月优先购次数']];
                break;
            case 5:
                $data = [['id' => 1, 'text' => '手续费折扣']];
                break;
            case 6:
                $data = [['id' => 1, 'text' => '每日盲盒额度']];
                break;
            case 7:
                $data = [['id' => 1, 'text' => '积分商城折扣']];
                break;
            default:
                $data = [];
        }
        return $data;
    }
}
