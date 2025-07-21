<?php

namespace App\Admin\Controllers;

use App\Models\MaterialWhiteModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class MaterialWhiteController  extends BaseController
{
    protected $title = "活动白名单";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new MaterialWhiteModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('activity_type', '活动类型')->display(function ($val){
                return MaterialWhiteModel::$activityTypeMap[$val];
            });
            $grid->column("activity_id", "活动ID");
            $grid->column("mobile", "手机号");
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("activity_type", "活动类型")->select(MaterialWhiteModel::$activityTypeMap);
                $filter->equal("activity_id", "活动ID");
                $this->filter_user($filter);
            });
        });
    }
}
