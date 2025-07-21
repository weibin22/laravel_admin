<?php

namespace App\Admin\Controllers;

use App\Models\Iden2factorsLogModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class Iden2factorsLogController extends BaseController
{
    protected $title = "二要素认证";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Iden2factorsLogModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('name', '姓名');
            $grid->column('idcard', '身份证号');
            $grid->column('res', '状态')->display(function ($val) {
                return Iden2factorsLogModel::$resMap[$val];
            });
            $grid->column('v1', '信息')->expand(function ($val) {

//{"res": "1", "sex": "男", "name": "杜朋", "idcard": "13042719910817091X", "address": "河北省邯郸市磁县", "birthday": "19910817", "description": "一致"}
                $res = json_decode($this->origin_json, true);
                $data[] = [$res['res'], $res['sex'], $res['name'], $res['idcard'], $res['address'], $res['birthday'], $res['description']];
                return new Table(['是否一致', '性别', '姓名','身份证号','地址','生日','描述'], $data);
            });
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "姓名");
                $filter->like("idcard", "身份证号");
                $filter->equal("res", "状态")->select(Iden2factorsLogModel::$resMap);
               $this->filter_user($filter);
            });
        });
    }
}
