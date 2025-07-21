<?php

namespace App\Admin\Controllers;

use App\Models\BoxUserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class BoxUserController extends BaseController
{
    protected $title = "用户盲盒";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $box_info =(new PublicService())->box_info();
        return Grid::make(new BoxUserModel(), function (Grid $grid)use ($box_info){
            $grid->column('id', 'ID');
            $grid->column('box_id', '盲盒信息')->display(function($val)use ($box_info){
                return $box_info[$val]['text'];
            });
            $grid->column('user_id', '用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column("number","持有数量");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("box_id","盲盒信息")->select("box_lst/box_info");
                $this->filter_user($filter);
            });
        });
    }


}
