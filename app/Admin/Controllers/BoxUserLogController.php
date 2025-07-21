<?php

namespace App\Admin\Controllers;

use App\Models\BoxUserLogModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class BoxUserLogController extends BaseController
{
    protected $title = "盲盒用户日志";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $box_info = (new PublicService())->box_info();
        return Grid::make(new BoxUserLogModel(), function (Grid $grid)use ($box_info){
            $grid->column('id', 'ID');
            $grid->column('box_id', '盲盒信息')->display(function($val)use ($box_info){
                return $box_info[$val]['text'];
            });
            $grid->column('user_id', '用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column("number","操作数量");
            $grid->column("type","类型")->display(function($val){
                if(BoxUserLogModel::TYPE_ADD == $val){
                    return "<strong style='color: red;'>".BoxUserLogModel::$typeMap[$val]."</strong>";
                }else{
                    return "<strong style='color: blue;'>".BoxUserLogModel::$typeMap[$val]."</strong>";
                }
            });

            $grid->column("remark","描述");
            $grid->column("created_at","创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("type","类型")->select(BoxUserLogModel::$typeMap);
                $filter->equal("box_id","盲盒信息")->select("box_lst/box_info");
                $filter->like("remark","描述");
                $this->filter_user($filter);
            });
        });
    }


}
