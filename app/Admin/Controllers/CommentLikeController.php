<?php

namespace App\Admin\Controllers;

use App\Models\CommentLikeModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class CommentLikeController extends BaseController
{
    protected $title = "点赞";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new CommentLikeModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('other_type', '类型')->display(function ($val){
                return CommentLikeModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '关联ID');
            $grid->column('comment_id', '评论ID');
            $grid->column('user_id', '评论用户信息')->display(function($val){
                return (new PublicService)->get_user_info($val);
            });

            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("other_type", "类型")->select(CommentLikeModel::$otherTypeMap);
                $this->filter_user($filter);
            });
        });
    }
}
