<?php

namespace App\Admin\Controllers;

use App\Models\PfpUserModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;

class PfpUserController extends AdminController
{
    protected $title = "用户pfp";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $pfp_info = $public_service->pfp_info();
        return Grid::make(new PfpUserModel(), function (Grid $grid) use ($pfp_info) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('pfp_id', 'pfp信息')->display(function ($val) use ($pfp_info) {
                return $pfp_info[$val]['text'];
            });
            $grid->column('status', '状态')->display(function ($val) {
                return PfpUserModel::$statusMap[$val];
            });
            $grid->column('source_type', '来源')->display(function ($val) {
                return PfpUserModel::$sourceMap[$val];
            });
            $grid->column('contract_address', '合约地址');
            $grid->column('deploy_transaction_hash', '合约部署交易哈希');
            $grid->column('ref', '编号');
            $grid->column('other_id', '来源ID');
            $grid->column('remark', '备注');

            $grid->column('created_at', '创建时间')->display(function ($val) {
                return date("Y-m-d H:i:s", $val);
            });
            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->where("mobile", function ($query) {
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone", "=", $mobile)
                        ->value("user_id");
                    $query->where('user_id', '=', $user_id);
                }, '手机号');
                $filter->equal("status", "状态")->select(PfpUserModel::$statusMap);
                $filter->equal("source_type", "来源")->select(PfpUserModel::$sourceMap);
                $filter->equal("ref", "编号");
            });
        });
    }
}
