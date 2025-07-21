<?php

namespace App\Admin\Controllers;

use App\Models\BaseModel;
use App\Models\CommentModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class CommentController extends BaseController
{
    protected $title = "评论";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new CommentModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('apply_status', '审核状态')->help("审核拒绝不展示")->select(BaseModel::$statusMap);

            $grid->column('user_id', '评论用户信息')->display(function ($val) {
                return (new PublicService)->get_user_info($val);
            });
            $grid->column('other_type', '类型')->display(function ($val) {
                return CommentModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '关联ID');
            $grid->column('reply_user_id', '回复评论的用户信息')->display(function ($val) {
                if (!empty($val)) {
                    return (new PublicService)->get_user_info($val);
                } else {
                    return "";
                }
            });
            $grid->column('parent_comment_id', '回复评论的ID');
            $grid->column('top_comment_id', '顶级评论ID');
            $grid->column('content', '评论内容');
            $grid->column('like_number', '点赞数');
            $grid->column('comment_number', '评论数');

            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("apply_status", "状态")->select(BaseModel::$statusMap);
                $filter->equal("other_type", "类型")->select(CommentModel::$otherTypeMap);
                $this->filter_user($filter);
            });
        });
    }

    protected function form()
    {
        return Form::make(new CommentModel(), function (Form $form) {
            $form->select('apply_status', '审核状态')->options(CommentModel::$statusMap);
        });
    }
}
