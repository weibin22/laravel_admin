<?php

namespace App\Admin\Controllers;

use App\Models\QrcodeScanLogModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class QrcodeScanLogController extends BaseController
{
    protected $title = "小程序二维码";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        $prop_info = $public_service->prop_info();
        $box_info = $public_service->box_info();

        return Grid::make(new QrcodeScanLogModel(), function (Grid $grid) use ($picture_info,$prop_info,$box_info, $public_service) {
            $grid->column('id', 'ID');
            $grid->column('sign', '签名');
            $grid->column('user_id', '用户信息')->display(function ($val) use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('other_type', '类型')->display(function ($val){
                return QrcodeScanLogModel::$otherTypeMap[$val];
            });
            $grid->column("other_id","用户数字藏品ID");
            $grid->column('status', '状态')->display(function ($val) {
                return QrcodeScanLogModel::$statusMap[$val];
            });
            $grid->column('scan_user_id', '核销用户信息')->display(function ($val) use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('timestamp', '生成链接时间戳')->display(function ($val) use ($public_service) {
                if(!empty($val)){
                    return date("Y-m-d H:i:s",$val);
                }
                return $val;
            });
            $grid->column('scan_time', '核销时间')->display(function ($val) use ($public_service) {
                if(!empty($val)){
                    return date("Y-m-d H:i:s",$val);
                }
                return $val;
            });
            $grid->column('created_at', '创建时间');
            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();


            $grid->filter(function (Grid\Filter $filter)use ($prop_info) {
                $filter->panel();
                $filter->equal("status", "状态")->select(QrcodeScanLogModel::$statusMap);
                $this->filter_user($filter);
                $filter->where("scan_phone", function ($query) {
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone", "=", $mobile)
                        ->value("user_id");
                    $query->where('user_id', '=', $user_id);
                }, '核销用户手机号');
                $filter->where("scan_account", function ($query) {
                    $account = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("account", "=", $account)
                        ->value("user_id");
                    $query->where('user_id', '=', $user_id);
                }, '核销用户账号');
            });
        });
    }
}
