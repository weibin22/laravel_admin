<?php
// 文件路径: app/Admin/Actions/RedoAirdrop.php

namespace App\Admin\Actions;

use Dcat\Admin\Grid\RowAction;
use Dcat\Admin\Widgets\Dropdown;
use Illuminate\Http\Request;

class RedoAirdrop extends RowAction
{
    // 显示为按钮而不是文字链接
    protected $style = 'btn btn-sm';

    public function __construct()
    {
        parent::__construct();
        $this->title = '<i class="feather icon-refresh-cw"></i> <span class="hidden xs:hidden sm:inline">重新空投</span>';
    }

    /**
     * 按钮标题（支持 HTML）
     */
    public function title()
    {
        // 只有失败状态才显示按钮
        if ($this->row->status != 2) {
            return '';
        }

        return $this->title;
    }

    /**
     * 添加按钮样式和属性
     */
    public function render()
    {
        if ($this->row->status != 2) {
            return '';
        }

        // 美化按钮：蓝色、圆角、带图标、有提示
        $this->setHtmlAttribute([
            'class' => 'btn btn-primary btn-sm rounded-pill shadow-sm',
            'title' => '重新空投',
            'data-toggle' => 'tooltip',
        ]);

        // 可选：鼠标悬停轻微放大效果
        $this->setHtmlAttribute('style', 'transition: all 0.2s;');
        $this->setHtmlAttribute('onmouseover', "this.style.transform='scale(1.05)'");
        $this->setHtmlAttribute('onmouseout', "this.style.transform='scale(1)'");

        return parent::render();
    }

    /**
     * 点击处理逻辑
     */
    public function handle(Request $request)
    {
        $id = $this->getKey();

        $model = \App\Models\AdminAirdropModel::findOrFail($id);

        // 再次校验，只有失败状态才能重试，防止别人手动改 URL
        if ($model->status != 2) {
            return $this->response()
                ->error('该记录不是失败状态，无法重新空投')
                ->refresh();
        }

        $model->status       = 0;  // 待空投
        $model->time         = null;
        $model->fail_remark  = null;
        $model->save();

        return $this->response()
            ->success('已重新加入空投队列')
            ->refresh();
    }

    /**
     * 弹窗确认（推荐加上，防止误点）
     */
    public function confirm()
    {
        return ['确认要重新空投吗？', '此操作会将记录状态重置为“待空投”'];
    }
}
