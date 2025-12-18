<?php

namespace App\Admin\Forms;

use Dcat\Admin\Widgets\Form;
use Dcat\Admin\Traits\LazyWidget;  // 支持异步加载（推荐）
use Dcat\Admin\Contracts\LazyRenderable;
use App\Models\ShoppingReviewModel;
use App\Models\UserPointsLogModel;
use App\Models\UserPointsModel;
use Illuminate\Support\Facades\DB;

class ReviewApproveReward extends Form implements LazyRenderable
{
    use LazyWidget;  // 启用异步渲染

    public function handle(array $input)
    {
        $id = $this->payload['id'] ?? null;  // 从 payload 获取当前行 ID
        if (!$id) {
            return $this->response()->error('无效的记录')->refresh();
        }

        $num = trim($input['reword_num'] ?? 0);

        // if (empty($num)) {
        //     return $this->response()->error('请填写奖励星火数量')->refresh();
        // }
        $review = ShoppingReviewModel::where('id', $id)->first();
        try {
            DB::beginTransaction();
            $review->status = 1;
            $review->audit_time = time();
            $review->save();
            $this->pointsInc($num, $review['user_id'], '评价通过奖励星火', UserPointsLogModel::ACTION_TYPE_OTHER, '评价订单：' . $review['order_no']);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->response()->error("审核失败，" . $th->getMessage());
        }
        return $this->response()
            ->success('已通过该评价，奖励星火：' . $num)
            ->refresh();
    }

    public function form()
    {
        $this->number('reword_num', '奖励星火')
            ->min(0)                  // 最小值 1
            ->rules('required|integer|min:0')
            ->help('必填，奖励星火')
            ->required();
    }

    public function pointsInc(int $num, string $user_id, string $usage = '', int $actionType = UserPointsLogModel::ACTION_TYPE_OTHER, string $remark = '')
    {
        DB::beginTransaction();
        try {
            // 1. 获取或创建用户积分记录，并加行锁防止并发
            $userPoints = UserPointsModel::where('user_id', $user_id)
                ->lockForUpdate()  // 关键：事务内行锁，避免并发加积分出错
                ->first();

            if (!$userPoints) {
                // 如果不存在，新建一条记录
                $userPoints = UserPointsModel::create([
                    'user_id'       => $user_id,
                    'current_points' => 0,
                    'total_points'   => 0,
                    'created_at'    => time(),
                    'updated_at'    => time(),
                ]);
                $beforePoints = 0;
            } else {
                $beforePoints = $userPoints->current_points;
            }

            // 2. 更新积分
            // current_points 支持加减（可以扣积分）
            $userPoints->increment('current_points', $num);

            // total_points 一般只记录累计获得积分（不减），根据你的业务调整
            if ($num > 0) {
                $userPoints->increment('total_points', $num);
            }

            // 3. 记录积分变动日志
            UserPointsLogModel::create([
                'user_id'       => $user_id,
                'amount'        => $num,                          // 正数增加，负数扣减
                'type'          => $num >= 0 ? UserPointsLogModel::TYPE_INC : UserPointsLogModel::TYPE_DEC,
                'usage'         => $usage,
                'before_points' => $beforePoints,
                'after_points'  => $userPoints->current_points,   // 变动后积分（已刷新）
                'action_type'   => $actionType,
                'remark'        => $remark,
            ]);

            DB::commit();
            return $userPoints;  // 返回最新的积分记录模型
        } catch (\Exception $e) {
            DB::rollback();
            // 建议记录日志，便于排查
            \Log::error('积分变更失败 user_id:' . $user_id . ' num:' . $num . ' error:' . $e->getMessage());
            throw $e;  // 或根据业务返回 false / 抛自定义异常
        }
    }
}
