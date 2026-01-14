<?php

namespace App\Admin\Controllers;

use App\Models\PictureConfigModel;
use App\Models\PictureModel;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class PictureConfigController extends AdminController
{
    protected $title = "藏品权益配置";


    protected function grid()
    {
        return Grid::make(new PictureConfigModel(), function (Grid $grid) {
            $grid->model()->with('picture');
            $grid->column('picture.name', '藏品');

            $grid->column('config_type', '配置类型')->display(function ($type) {
                return match ((int) $type) {
                    1 => '传奇勋章',
                    default => '未知类型',
                };
            });

            $grid->column('config_value', '配置内容')->display(function ($value) {
                if (!$value || !is_array($value)) {
                    return '-';
                }

                switch ($this->config_type) {
                    // case 1:
                    //     return implode(' | ', array_filter([
                    //         $value['text1'] ?? null,
                    //         $value['text2'] ?? null,
                    //         $value['text3'] ?? null,
                    //     ]));

                    case PictureConfigModel::TYPE_LEGENDARY_BADGE:
                        return '商城每月优先购：' . ($value['mall_monthly_limit'] ?? '-') .
                            '，商城折扣：' . ($value['mall_discount'] ?? '-');
                }

                return json_encode($value, JSON_UNESCAPED_UNICODE);
            });

            $grid->column('created_at', '创建时间')
                ->display(fn($v) => $v ? date('Y-m-d H:i:s', $v) : '-')
                ->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->like('picture.name', '藏品名称');
                $filter->equal('config_type', '配置类型')->select(PictureConfigModel::TYPE_MAP);
            });

            $grid->disableBatchDelete();
            $grid->disableViewButton(true);
            $grid->disableRefreshButton(false);
        });
    }





    protected function form()
    {
        $pictures = PictureModel::orderByDesc('id')->pluck('name', 'id')
            ->toArray();
        return Form::make(new PictureConfigModel(), function (Form $form) use ($pictures) {
            $form->select('picture_id', "藏品ID")->options($pictures)->required();
            $form->radio('config_type', '配置类型')
                // ->when(1, function (Form $form) {
                //     // 值为1和4时显示文本框
                //     $form->text('text1');
                //     $form->text('text2');
                //     $form->text('text3');
                // })
                ->when(PictureConfigModel::TYPE_LEGENDARY_BADGE, function (Form $form) {
                    $form->number('config_value.mall_monthly_limit', '每月优先购次数')->required();
                    $form->number('config_value.mall_discount', '商城折扣')->required()->rules('integer|min:1|max:100')->default(100)->help('折扣，百分比，1-100') // 编辑时手动回填默认值
                        ->value(function () use ($form) {
                            // 如果是编辑模式，获取当前模型的 config_value
                            $model = $form->model();

                            // 优先取数据库里的值，如果不存在则用默认 100
                            return $model->config_value['mall_discount'] ?? 100;
                        });
                })
                // ->when(3, function (Form $form) {
                //     $form->table('test', function ($table) {
                //         $table->number('ref', '编号');
                //         $table->number('luck_min', '最低幸运值');
                //         $table->number('luck_max', '最高幸运值');
                //     });
                // })
                ->options(PictureConfigModel::TYPE_MAP)
                ->default(1);
        });
    }
}
