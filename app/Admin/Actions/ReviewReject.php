<?php

namespace App\Admin\Actions;

use App\Admin\Forms\ReviewRejectReason;
use Dcat\Admin\Grid\RowAction;
use Illuminate\Http\Request;
use Dcat\Admin\Widgets\Form;
use App\Models\ShoppingReviewModel;
use Dcat\Admin\Widgets\Modal;

class ReviewReject extends RowAction
{

    protected $title = '<i class="feather icon-x-circle"></i> <span class="hidden xs:hidden sm:inline">通过</span>';
    public function handle(Request $request)
    {
        // 唯一可靠的方式：用主键 ID 更新
        $id = $this->getKey();

        ShoppingReviewModel::where('id', $id)->update([
            'status'     => -1,
            'audit_time' => time(),
        ]);

        return $this->response()->success('审核通过成功！')->refresh();
    }

    public function confirm()
    {
        return '确认要拒绝该评价吗？';
    }



    public function render()
    {
        if ($this->row->status != 0) {
            return '';
        }

        // 美化按钮：蓝色、圆角、带图标、有提示
        $this->setHtmlAttribute([
            'class' => 'btn btn-primary btn-sm rounded-pill shadow-sm',
            'title' => '拒绝',
            'data-toggle' => 'tooltip',
        ]);

        // 可选：鼠标悬停轻微放大效果
        $this->setHtmlAttribute('style', 'transition: all 0.2s;');
        $this->setHtmlAttribute('onmouseover', "this.style.transform='scale(1.05)'");
        $this->setHtmlAttribute('onmouseout', "this.style.transform='scale(1)'");

        return parent::render();
    }
}
