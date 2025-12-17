<?php

namespace App\Admin\Actions;

use Dcat\Admin\Grid\RowAction;
use Illuminate\Http\Request;
use App\Models\InkShoppingReview;  // 确保引入你的模型
use App\Models\ShoppingReviewModel;

class ReviewApprove extends RowAction
{
    protected $title = ' <i class="fa fa-check text-success"></i> 通过 ';

    public function handle(Request $request)
    {
        // 唯一可靠的方式：用主键 ID 更新
        $id = $this->getKey();

        ShoppingReviewModel::where('id', $id)->update([
            'status'     => 1,
            'audit_time' => time(),
        ]);

        return $this->response()->success('审核通过成功！')->refresh();
    }

    public function confirm()
    {
        return '确认要通过该评价吗？';
    }

    // 只在待审状态显示按钮
    public function display($value)
    {
        return $this->row->status == 0 ? $this->title : '';
    }
}
