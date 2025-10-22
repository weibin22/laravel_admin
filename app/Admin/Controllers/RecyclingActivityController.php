<?php

namespace App\Admin\Controllers;

use App\Models\PictureModel;
use App\Models\RecyclingActivityModel;
use App\Models\RecyclingActivityItemModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Show;
use Illuminate\Support\Facades\DB;

class RecyclingActivityController extends BaseController
{
    protected $title = "积分熔炼配置";

    protected function grid()
    {
        return Grid::make(new RecyclingActivityModel(), function (Grid $grid) {
            $grid->column('id', 'ID')->sortable();
            $grid->column('name', '活动名称');
            $grid->column('description', '活动描述');
            $grid->column('start_time', '开始时间')->display(function ($start_time) {
                return date('Y-m-d H:i:s', $start_time);
            });
            $grid->column('end_time', '结束时间')->display(function ($end_time) {
                return date('Y-m-d H:i:s', $end_time);
            });
            $grid->column('status', '状态')->display(function ($status) {
                return $status ? '启用' : '禁用';
            });
            $grid->column('created_at', '创建时间')->display(function ($created_at) {
                return date('Y-m-d H:i:s', $created_at);
            });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('id', 'ID');
                $filter->like('name', '活动名称');
                $filter->equal('status', '状态')->select([0 => '禁用', 1 => '启用']);
            });

            $grid->enableDialogCreate();
            // $grid->actions(function (Grid\Displayers\Actions $actions) {
            //     $actions->quickEdit();
            // });
        // $grid->disableEditButton();//：禁用编辑按钮
             // 禁用查看按钮
        $grid->disableViewButton();

        // 禁用删除按钮（如果也想禁用）
        $grid->disableDeleteButton();
        });
    }

    protected function form()
    {
        return Form::make(RecyclingActivityModel::with('items'), function (Form $form) {
            $form->text('name', '活动名称')->required();
            $form->textarea('description', '活动描述')->rows(4);

            // 开始时间
            $form->datetime('start_time', '开始时间')
                ->customFormat(fn($v) => $v ? date('Y-m-d H:i:s', $v) : '')
                ->saving(fn($v) => $v ? strtotime($v) : null)
                ->required()
                ->rules('date');

            // 结束时间
            $form->datetime('end_time', '结束时间')
                ->customFormat(fn($v) => $v ? date('Y-m-d H:i:s', $v) : '')
                ->saving(fn($v) => $v ? strtotime($v) : null)
                ->required()
                ->rules('date|after:start_time');

            $form->switch('status', '状态')->default(1)->help('启用或禁用活动');


            // 嵌套表单：配置活动道具
            $form->hasMany('items', '藏品配置', function (Form\NestedForm $form) {
                $form->select('item_id', '藏品ID')->options($this->picturInfo())->default(0)->readonly();
                $form->number('point_reward', "兑换积分")->default(0)->min(0)->max(99999999999);
                $form->number('total_number', '总兑换数量限制')->required()->min(0)->readonly();
                $form->number('exchanged_number', '已兑换数量')->default(0)->readonly();
            });
            $form->disableViewButton();
            $form->disableDeleteButton();
        });
    }



    private function picturInfo()
    {

        $picture_info = (new PictureModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();

        $data = array_column($picture_info, "text", "id");
        return $data;
    }
}
