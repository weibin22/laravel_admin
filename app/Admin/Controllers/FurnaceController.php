<?php

namespace App\Admin\Controllers;

use App\Models\FurnaceModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class FurnaceController extends BaseController
{
    protected $title = "熔炉日志";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $picture_info = (new PublicService())->picture_info();
        return Grid::make(new FurnaceModel(), function (Grid $grid)use ($picture_info) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('consume_id', '消耗藏品信息');
            $grid->column('picture_name', '消耗藏品名字');
            $grid->column('picture_image', '消耗藏品图片')->image("",100,100);
            $grid->column("consume_number", "消耗数量");
            $grid->column("consume_json", "json值");
            $grid->column("give_number", "获取gas数量");
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("consume_id", "藏品信息")->select("picture_lst/picture_info");
                $filter->like("picture_name", "藏品名字");
                $this->filter_user($filter);
            });
        });
    }
}
