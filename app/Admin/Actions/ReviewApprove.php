<?php

namespace App\Admin\Actions;

use App\Admin\Forms\ReviewApproveReward;
use Dcat\Admin\Grid\RowAction;
use Illuminate\Http\Request;
use App\Models\InkShoppingReview;  // 确保引入你的模型
use App\Models\ShoppingReviewModel;
use Dcat\Admin\Widgets\Modal;

class ReviewApprove extends RowAction
{
    /* protected $title = '<i class="feather icon-check-circle"></i> <span class="hidden xs:hidden sm:inline">通过</span>';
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
        return '确认要通过该评价吗？ ';
    }



    public function render()
    {
        if ($this->row->status != 0) {
            return '';
        }

        // 美化按钮：蓝色、圆角、带图标、有提示
        $this->setHtmlAttribute([
            'class' => 'btn btn-primary btn-sm rounded-pill shadow-sm',
            'title' => '通过',
            'data-toggle' => 'tooltip',
        ]);

        // 可选：鼠标悬停轻微放大效果
        $this->setHtmlAttribute('style', 'transition: all 0.2s;');
        $this->setHtmlAttribute('onmouseover', "this.style.transform='scale(1.05)'");
        $this->setHtmlAttribute('onmouseout', "this.style.transform='scale(1)'");

        return parent::render();
    } */
    public function render()
    {
        // 只在待审核状态显示
        if ($this->row->status != 0) {
            return '';
        }

        // 自定义按钮 HTML（带图标和文字）
        $button = '<i class="feather icon-check-circle"></i> <span class="hidden xs:hidden sm:inline">拒绝</span>';

        // 美化按钮
        $button = '<a href="javascript:void(0)"
                       title="拒绝"
                       data-toggle="tooltip"
                       style="transition: all 0.2s;"
                       onmouseover="this.style.transform=\'scale(1.05)\'"
                       onmouseout="this.style.transform=\'scale(1)\'">'
            . $button .
            '</a>';
        // 美化按钮：蓝色、圆角、带图标、有提示
        // $this->setHtmlAttribute([
        //     'class' => 'btn btn-primary btn-sm rounded-pill shadow-sm',
        //     'title' => '拒绝',
        //     'data-toggle' => 'tooltip',
        // ]);

        // // 可选：鼠标悬停轻微放大效果
        // $this->setHtmlAttribute('style', 'transition: all 0.2s;');
        // $this->setHtmlAttribute('onmouseover', "this.style.transform='scale(1.05)'");
        // $this->setHtmlAttribute('onmouseout', "this.style.transform='scale(1)'");

        // 创建工具表单，传入当前行 ID
        $form = ReviewApproveReward::make()->payload(['id' => $this->getKey()]);

        // 返回 Modal，按钮触发模态框
        return Modal::make()
            ->lg()
            ->title('评价奖励')
            ->body($form)
            ->button($button);  // 关键：这里传入自定义按钮 HTML
    }
}
