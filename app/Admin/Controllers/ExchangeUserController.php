<?php

namespace App\Admin\Controllers;

use App\Models\ExchangeModel;
use App\Models\ExchangeUserModel;
use Dcat\Admin\Grid;

class ExchangeUserController extends BaseController
{
    protected $title = "兑换日志";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $exchange_info = (new ExchangeModel())
            ->query()
            ->get()
            ->toArray();
        $exchange_info = array_column($exchange_info, null, "id");
        return Grid::make(new ExchangeUserModel(), function (Grid $grid) use ($exchange_info) {
            $grid->column('id', 'ID');
            $grid->column('v1', '活动类型')->display(function($val)use ($exchange_info){
                return ExchangeModel::$typeMap[$exchange_info[$this->exchange_id]['type']];
            });
            $grid->column("exchange_id", "兑换信息")->display(function($val)use ($exchange_info){
                return
                    "<strong>获得类型:</strong>".ExchangeUserModel::$otherTypeMap[$exchange_info[$val]['other_type']]."<br/>".
                    "<strong>获得名字:</strong>".$exchange_info[$val]['other_name']."<br/>".
                    "<strong>获得数量:</strong>".$exchange_info[$val]['other_number']."<br/>".
                    "<strong>消耗类型:</strong>".ExchangeUserModel::$otherTypeMap[$exchange_info[$val]['consume_type']]."<br/>".
                    "<strong>消耗名字:</strong>".$exchange_info[$val]['consume_name']."<br/>".
                    "<strong>消耗数量:</strong>".$exchange_info[$val]['consume_number']."<br/>";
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
                $filter->equal("exchange_id", "活动ID");
                $this->filter_user($filter);
            });

        });
    }


}
