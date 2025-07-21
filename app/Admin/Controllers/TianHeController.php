<?php

namespace App\Admin\Controllers;

use App\Models\TianHeModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class TianHeController extends BaseController
{
    protected $title = "天河链";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        return Grid::make(new TianHeModel(), function (Grid $grid)use ($public_service) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($value)use ($public_service) {
                return $public_service->get_user_info($value);
            });
            $grid->column('qingqiu_remark', '请求json');
            $grid->column('jieshou_remark', '接受json');
            $grid->column('type', '类型')->display(function ($value) {
                return TianHeModel::$typeMap[$value];
            });
            $grid->column('created_at', '创建时间');
            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("type", "类型")->select(TianHeModel::$typeMap);
                $this->filter_user($filter);
            });
        });
    }

}
