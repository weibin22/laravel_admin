<?php

namespace App\Admin\Actions\Grid;

use Dcat\Admin\Grid\RowAction;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class Restore extends RowAction
{

    protected $model;

    public function __construct(?string $model = null)
    {
        $this->title = '<i class="feather icon-refresh-cw"></i> <span class="hidden xs:hidden sm:inline">恢复</span>';
        $this->model = $model;
    }
    protected $style = 'btn btn-sm';

    /**
     * 添加按钮样式和属性
     */
    public function render()
    {
        // 美化按钮：蓝色、圆角、带图标、有提示
        $this->setHtmlAttribute([
            'class' => 'btn btn-primary btn-sm rounded-pill shadow-sm',
            'title' => '恢复',
            'data-toggle' => 'tooltip',
        ]);

        // 可选：鼠标悬停轻微放大效果
        $this->setHtmlAttribute('style', 'transition: all 0.2s;');
        $this->setHtmlAttribute('onmouseover', "this.style.transform='scale(1.05)'");
        $this->setHtmlAttribute('onmouseout', "this.style.transform='scale(1)'");

        return parent::render();
    }

    public function handle(Request $request)
    {
        $key = $this->getKey();
        $modelClass = $request->get('model');
        $modelClass::withTrashed()->findOrFail($key)->restore();

        return $this->response()->success('恢复成功')->refresh();
    }

    public function confirm()
    {
        return ['确定恢复这条记录吗？'];
    }

    public function parameters()
    {
        return ['model' => $this->model];
    }
}
