<?php

namespace App\Admin\Controllers;

use App\Models\UserPermissionSettingModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class UserPermissionSettingController extends BaseController
{
    protected $title = "用户隐私";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new UserPermissionSettingModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });

            $grid->column('enabled_trend', '动态开关')->select(UserPermissionSettingModel::$trendStatusMap);
            $grid->column('enabled_picture', '数字藏品开关')->select(UserPermissionSettingModel::$pictureStatusMap);
            $grid->column('enabled_prop', '道具开关')->select(UserPermissionSettingModel::$propStatusMap);
            $grid->column('enabled_box', '盲盒开关')->select(UserPermissionSettingModel::$boxStatusMap);
            $grid->column('enabled_pfp', 'PFP开关')->select(UserPermissionSettingModel::$pfpStatusMap);


            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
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
        return Form::make(new UserPermissionSettingModel(), function (Form $form) {
            $form->select('enabled_trend', "动态");
            $form->select('enabled_picture', "数字藏品");
            $form->select('prop_status', "道具");
            $form->select('box_status', "盲盒");
            $form->select('pfp_status', "PFP");

            (new PublicController())->public_form($form);
        });
    }
}
