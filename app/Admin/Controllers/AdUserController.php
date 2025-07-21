<?php

namespace App\Admin\Controllers;

use App\Models\AdModel;
use App\Models\AdUserModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class AdUserController extends BaseController
{
    protected $title = "公告用户";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $ad_info = (new AdModel())
            ->query()
            ->get(['id','title'])
            ->toArray();
        $ad_info = array_column($ad_info, null, 'id');
        return Grid::make(new AdUserModel(), function (Grid $grid)use ($ad_info) {
            $grid->column('id', 'ID');
            $grid->column('ad_id', '公告信息')->display(function($value)use ($ad_info){
                return $ad_info[$value]['title'];
            });
            $grid->column('user_id', '用户信息')->display(function($value){
                return (new PublicService())->get_user_info($value);
            });
            $grid->column('created_at', '读取时间');
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("ad_id", "公告信息")->select("ad_lst/all_info");
                $this->filter_user($filter);
            });
        });
    }
}
