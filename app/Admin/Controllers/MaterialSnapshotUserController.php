<?php

namespace App\Admin\Controllers;

use App\Models\MaterialSnapshotUserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class MaterialSnapshotUserController extends BaseController
{
    protected $title = "全平台活动快照";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new MaterialSnapshotUserModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function($value){
                return (new PublicService())->get_user_info($value);
            });
            $grid->column('activity_id', '活动ID');
            $grid->column('num', '快照数量');
            $grid->column('nickname', '昵称');
            $grid->column('avatar', '头像')->image("", 100, 100);
            $grid->column('activity_type', '活动类型')->display(function($value){
                return MaterialSnapshotUserModel::$activityTypeMap[$value];
            });
            $grid->column('need_num', '活动数量门槛');
            $grid->column('reward_num', '获得奖品数量');
            $grid->column('created_at', '创建时间');
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("activity_id", "活动ID");
                $filter->like("nickname", "昵称");
                $filter->equal("activity_type", "活动类型")->select(MaterialSnapshotUserModel::$activityTypeMap);
                $this->filter_user($filter);
            });
        });
    }
}
