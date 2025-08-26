<?php

namespace App\Admin\Controllers;

use App\Models\BoxModel;
use App\Models\PassportModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Illuminate\Http\Request;

class PassportController extends BaseController
{
    protected function grid(): Grid
    {
        return Grid::make(PassportModel::with('levels.rewards'), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('title');
            $grid->column('season');
            $grid->column('price')->display(fn($v) => "¥$v");
            $grid->column('image')->image();
            $grid->column('start_time')->display(fn($v) => date('Y-m-d H:i:s', $v));
            $grid->column('end_time')->display(fn($v) => date('Y-m-d H:i:s', $v));
            $grid->column('levels', '等级')->display(function ($levels) {
                return collect($levels)->pluck('level')->implode(', ');
            });
            $grid->disableViewButton();
        });
    }

    protected function form(): Form
    {
        return Form::make(PassportModel::with('levels.rewards'), function (Form $form) {

            // 通行证基础信息
            $form->text('title', '通行证名')->required();
            $form->number('season', '赛季号')->required();
            $form->decimal('price', '价格')->required();
            $form->image('image', '图片')->uniqueName()->autoUpload()->url('public_lst/upload_info')->required();
            $form->datetime('start_time', '开始时间')->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->required();
            $form->datetime('end_time', '结束时间')->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->required();

            $form->hidden('created_at')->value(time());
            $form->hidden('updated_at')->value(time());

            // 等级关联
            $form->hasMany('levels', '等级', function (Form\NestedForm $levelForm) {
                $levelForm->number('level','等级')->required();
                $levelForm->number('exp_required','需要经验')->required();

                // 奖励关联
                $levelForm->hasMany('rewards', '奖励', function (Form\NestedForm $rewardForm) {
                    $rewardForm->select('reward_category', '类型')
                        ->options([
                            1 => '藏品',
                            2 => '道具',
                            3 => '盲盒',
                            4 => '每月优先购次数',
                            5 => '手续费折扣'
                        ])
                        ->attribute('class', 'reward-category') // 加 class
                        ->required();

                    $rewardForm->select('reward_ref_id', '奖励')
                        ->options([])
                        ->attribute('class', 'reward-ref') // 加 class
                        ->required();

                    $rewardForm->number('reward_amount', '数量')->default(1)->required();
                })->useTable(); // 使用表格样式
            });

            // 注入自定义 JS
            $form->html('
<script>
function bindRewardCategoryChange() {
    $(document).off("change.rewardCategory").on("change.rewardCategory", "select[class*=\'field_reward_category\']", function() {
        var $row = $(this).closest("tr");
        var category = $(this).val();
        console.log("change事件触发，category=", category);
        var $rewardSelect = $row.find("select[class*=\'field_reward_ref_id\']");
        $rewardSelect.empty().append("<option value=\'\'>加载中...</option>");
        if (!category) return;
        fetch("/admin/passport_lst/reward_options?q=" + category)
          .then(response => response.json())
          .then(function(data) {
            $rewardSelect.empty();
            $.each(data, function(_, item) {
              $rewardSelect.append($("<option>").val(item.id).text(item.text));
            });
          });
    });
}
bindRewardCategoryChange();
$(document).on("pjax:complete", bindRewardCategoryChange);
</script>
');
            /*  Admin::script(<<<'JS'
function bindRewardCategoryChange() {
    $(document).off("change.rewardCategory").on("change.rewardCategory", "select.field_reward_category", function() {
        var $row = $(this).closest("tr");
        var category = $(this).val();
        console.log("change事件触发，category=", category);
        var $rewardSelect = $row.find("select.field_reward_ref_id");
        $rewardSelect.empty().append("<option value=''>加载中...</option>");
        // $.get("/admin/passport_lst/reward_options", {q: category}, function(data) {
        //     $rewardSelect.empty();
        //     $.each(data, function(_, item) {
        //         $rewardSelect.append($("<option>").val(item.id).text(item.text));
        //     });
        // });
        console.log("准备发起fetch请求，category=", category);
if (!category) return;
fetch("/admin/passport_lst/reward_options?q=" + category)
  .then(response => response.json())
  .then(data => {
    $rewardSelect.empty();
    $.each(data, function(_, item) {
      $rewardSelect.append($("<option>").val(item.id).text(item.text));
    });
  });
    });
}
bindRewardCategoryChange();
$(document).on('pjax:complete', bindRewardCategoryChange);
JS); */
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
            default:
                $data = [];
        }
        return $data;
    }
}
