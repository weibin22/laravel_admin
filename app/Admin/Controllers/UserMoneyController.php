<?php

namespace App\Admin\Controllers;

use App\Models\UserMoneyModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class UserMoneyController extends BaseController
{
    protected $title = "用户金额";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new UserMoneyModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('official_number', '官方商城购买笔数');
            $grid->column('official_money', '官方商城购买金额');
            $grid->column('trade_number', '二级市场购买笔数');
            $grid->column('trade_money', '二级市场购买金额');
            $grid->column('bidding_number', '竞价笔数');
            $grid->column('bidding_money', '竞价金额');
            $grid->column('trust_number', '委托笔数');
            $grid->column('trust_money', '委托金额');
            $grid->column('want_number', '求购笔数');
            $grid->column('want_money', '求购金额');
            $grid->column('resale_number', '转售笔数');
            $grid->column('resale_money', '转售金额');
            $grid->column('project_number', '项目笔数');
            $grid->column('project_money', '项目金额');
            $grid->column('draw_number', '抽签笔数');
            $grid->column('draw_money', '抽签金额');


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
}
