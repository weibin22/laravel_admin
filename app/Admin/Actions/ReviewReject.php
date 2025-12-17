<?php

namespace App\Admin\Actions;

use Dcat\Admin\Grid\RowAction;
use Illuminate\Http\Request;
use App\Models\InkShoppingReview;
use App\Models\ShoppingReviewModel;

class ReviewReject extends RowAction
{
    protected $title = ' <i class="fa fa-ban text-danger"></i> 拒绝 ';

    public function handle(Request $request)
    {
        $id = $this->getKey();

        ShoppingReviewModel::where('id', $id)->update([
            'status'     => -1,
            'audit_time' => time(),
        ]);

        return $this->response()->success('已拒绝该评价')->refresh();
    }

    public function confirm()
    {
        return '确认要拒绝该评价吗？';
    }

    public function display($value)
    {
        return $this->row->status == 0 ? $this->title : '';
    }
}
