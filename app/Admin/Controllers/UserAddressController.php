<?php

namespace App\Admin\Controllers;

use App\Models\UserAddressModel;
use Dcat\Admin\Grid;

class UserAddressController extends BaseController
{
    protected $title = "用户收货地址";
    protected function grid()
    {
        return Grid::make(UserAddressModel::with(['user']), function (Grid $grid) {
            $grid->model()->orderByDesc('id');

            // 只读展示字段
            $grid->column('id');
            $grid->column('user.phone', '用户手机号')->copyable();
            $grid->column('receiver_name', '收货人');
            $grid->column('receiver_phone', '手机号')->copyable();
            $grid->column('province');
            $grid->column('city');
            $grid->column('district');
            $grid->column('address_detail', '详细地址')->width('250px');

            // 修复：用 display() 显示默认值
            $grid->column('remark', '备注')
                 ->display(fn($value) => $value ?: '—');

            $grid->column('is_default', '默认地址')
                 ->using([1 => '是', 0 => '否'])
                 ->dot([1 => 'success', 0 => 'danger']);

            $grid->column('created_at', '提交时间')
                 ->display(fn($v) => $v ? date('Y-m-d H:i', $v) : '—');

            // 完全禁用所有操作
            $grid->disableCreateButton();
            $grid->disableActions();
            $grid->disableBatchDelete();
            $grid->disableQuickEditButton();

            // 保留搜索
            $grid->quickSearch(['user.username', 'user.phone', 'receiver_name', 'receiver_phone']);
            $grid->enableDialogCreate(false);
        });
    }
}
