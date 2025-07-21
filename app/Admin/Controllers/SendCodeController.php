<?php

namespace App\Admin\Controllers;

use App\Models\SendCodeModel;
use App\Models\UserModel;
use Dcat\Admin\Grid;

class SendCodeController extends BaseController
{
    protected $title = "短信发送";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new SendCodeModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('type', '类型');
            $grid->column("mobile","手机号");
            $grid->column("created_at","创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("type","类型");
                $filter->whereBetween("created_at", function ($q) {
                    $start = $this->input['start'] ?? null;
                    $end = $this->input['end'] ?? null;

                    if ($start !== null) {
                        $q->where("created_at", ">=", strtotime($start));
                    }
                    if ($end !== null) {
                        $q->where("created_at", "<=", strtotime($end));
                    }
                },"创建时间")->datetime();
                $filter->like("mobile",  '用户手机号');
                $filter->where("account", function ($query) {
                    $account = $this->input;
                    $phone = (new UserModel())
                        ->query()
                        ->where("account", "=", $account)
                        ->value("phone");
                    $query->where('mobile', '=', $phone);
                }, '支付者用户账号');
            });
        });
    }
}
