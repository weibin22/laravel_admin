<?php

namespace App\Admin\Controllers;

use App\Models\UserWechatModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class UserWechatController extends BaseController
{
    protected $title = "小程序用户授权";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        return Grid::make(new UserWechatModel(), function (Grid $grid)use ($public_service) {
            $grid->column('id', 'ID');
            $grid->column('union_id', '微信开放平台ID');
            $grid->column('phone', '微信绑定手机号');
            $grid->column('user_id', '用户信息')->display(function($val)use ($public_service){
                return $public_service->get_user_info($val);
            });
            $grid->column('status', '状态')->display(function($val){
                return UserWechatModel::$statusMap[$val];
            });
            $grid->column('nickname', '昵称');
            $grid->column('avatar', '头像')->image('', 100, 100);

            $grid->column('created_at', '创建时间');
            $grid->column('updated_at', '更新时间')->display(function($val){
                if(!empty($val)){
                    return date("Y-m-d H:i:s",$val);
                }
                return "-";
            });
            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("union_id", "微信开放平台ID");
                $filter->like("phone", "微信绑定手机号");
                $filter->equal("status", "状态")->select(userWechatModel::$statusMap);
                $this->filter_user($filter);
            });
        });
    }
}
