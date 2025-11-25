<?php

namespace App\Admin\Actions\Grid;

use Dcat\Admin\Grid\BatchAction;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class BatchRestore extends BatchAction
{
    protected $title = '批量恢复';

    protected $model;

    public function __construct(?string $model = null)
    {
        $this->model = $model;
    }

    public function handle(Request $request)
    {
        $keys = $this->getKey();
        if (empty($keys)) {
            return $this->response()->error('未选择记录');
        }

        $modelClass = $request->get('model');
        foreach ((array) $keys as $key) {
            $modelClass::withTrashed()->findOrFail($key)->restore();
        }

        return $this->response()->success('批量恢复成功')->refresh();
    }

    public function confirm()
    {
        return ['确定恢复选中的记录吗？'];
    }

    public function parameters()
    {
        return ['model' => $this->model];
    }
}
