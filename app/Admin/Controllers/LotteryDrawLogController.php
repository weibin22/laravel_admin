<?php

namespace App\Admin\Controllers;

use App\Models\LotteryDrawLogModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class LotteryDrawLogController extends AdminController
{
    protected $title = '抽奖记录';

    protected function grid()
    {
        return Grid::make(LotteryDrawLogModel::with(['activity', 'user']), function (Grid $grid) {

            $grid->model()->orderByDesc('id');

            $grid->column('id', 'ID')->sortable();
            $grid->column('activity.name', '活动名称')->display(function ($title) {
                return $title ?? '<span class="text-muted">活动已删除</span>';
            })->help('关联的抽奖活动');

            $grid->column('user.phone', '用户手机号')->copyable();
            $grid->column('prize_name', '奖品名称')->label();

            $grid->column('is_win', '中奖')->using([
                0 => '未中奖',
                1 => '已中奖',
            ])->dot([
                0 => 'danger',
                1 => 'success',
            ], 'danger');

            $grid->column('reward_detail', '奖励详情')->display(function () {
                return $this->reward_detail['target_name'] . "*" . $this->reward_detail['target_num'];
            }); // 美化 JSON 显示

            $grid->column('created_at', '抽奖时间')->sortable();

            // 快速搜索
            $grid->quickSearch('user_id', 'prize_name');

            // 筛选
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();

                $filter->equal('activity_id', '活动ID')->width(3);
                $filter->equal('user_id', '用户ID')->width(3);
                $filter->equal('is_win', '中奖状态')->select([0 => '未中奖', 1 => '已中奖'])->width(3);
                $filter->between('created_at', '抽奖时间')->datetime()->width(6);
            });

            // 开启导出
            $grid->export()->titles([
                'id' => '记录ID',
                'activity.title' => '活动名称',
                'user_id' => '用户ID',
                'prize_name' => '奖品',
                'is_win' => '是否中奖',
                'created_at' => '抽奖时间',
            ])->rows(function (array $rows) {
                foreach ($rows as &$row) {
                    $row['is_win'] = $row['is_win'] ? '是' : '否';
                }
                return $rows;
            });

            // 禁用新建按钮（抽奖记录由业务产生）
            $grid->disableCreateButton();
            $grid->disableEditButton();

            // 批量删除 + 恢复
        });
    }

    // 可选：详情页
    protected function detail($id)
    {
        return Show::make($id, LotteryDrawLogModel::with(['activity']), function (Show $show) {
            $show->field('id');
            $show->field('activity.title', '活动名称');
            $show->field('user_id');
            $show->field('prize_name');
            $show->field('is_win')->using([0 => '未中奖', 1 => '已中奖'])->label();
            $show->field('reward_detail')->json();
            $show->field('created_at');
            $show->field('deleted_at');
        });
    }
}
