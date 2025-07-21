<?php

namespace App\Admin\Controllers;

use App\Models\UserResellCodeModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class UserResellCodeController extends BaseController
{
    protected $title = "用户转售码";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        return Grid::make(new UserResellCodeModel(), function (Grid $grid) use ($public_service) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val)use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('number', '转售码');
            $grid->column('version', '版本号');
            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("number", "转售码");
               $this->filter_user($filter);
            });

        });
    }

}
