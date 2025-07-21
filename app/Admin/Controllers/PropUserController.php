<?php

namespace App\Admin\Controllers;

use App\Models\PropUserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class PropUserController extends BaseController
{
    protected $title = "用户道具";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $prop_info = $public_service->prop_info();
        return Grid::make(new PropUserModel(), function (Grid $grid) use ($prop_info, $public_service) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('prop_id', '道具信息')->display(function ($val) use ($prop_info) {
                return $prop_info[$val]['text'];
            });
            $grid->column('number', '持有数量');
            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->selector(function (Grid\Tools\Selector $selector) {
                $selector->select('number', '数量', ['0-999', '1000-1999', '2000-4999','5000-9999','10000-99999','100000以上'], function ($query, $value) {
                    $between = [
                        [0, 999],
                        [1000, 1999],
                        [2000, 4999],
                        [5000, 9999],
                        [10000, 99999],
                        [100000, 9999999]
                    ];

                    $value = current($value);

                    $query->whereBetween('number', $between[$value]);
                });
            });

            $grid->filter(function (Grid\Filter $filter)use ($prop_info) {
                $filter->panel();
                $filter->equal("prop_id", "道具信息")->select("prop_lst/all_info");
                $this->filter_user($filter);
            });
        });
    }
}
