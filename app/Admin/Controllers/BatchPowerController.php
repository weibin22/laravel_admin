<?php

namespace App\Admin\Controllers;

use App\Models\BatchPowerModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class BatchPowerController extends BaseController
{
    protected $title = "用户批量权限";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new BatchPowerModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('end_time', '结束时间')->display(function ($val) {
                return date("Y-m-d H:i:s", $val);
            });
            $grid->column('type', '权限类型')->select(BatchPowerModel::$typeMap);
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->where("phone", function ($query) {
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone", "=", $mobile)
                        ->value("user_id");
                    $query->where('user_id', '=', $user_id);
                }, '用户手机号');
                $filter->equal("user_id", '用户编号');
                $filter->equal("type", '类型')->select(BatchPowerModel::$typeMap);

                $this->filter_user($filter);
            });
        });
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new BatchPowerModel(), function (Form $form) {
            $form->text('user_id', "用户编号")->required();
            $form->datetime('end_time', "结束时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->help("结束时间")->required();
            $form->select('type', "类型")->options(BatchPowerModel::$typeMap)->default(BatchPowerModel::TYPE_ONE)->required();
            (new PublicController())->public_form($form);
        });
    }

}
