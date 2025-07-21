<?php

namespace App\Admin\Controllers;

use App\Models\AirdropModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
class AirdropController extends BaseController
{
    protected $title = "空投主";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $shop_lst = $public_service->shop_info();
        $project_lst = $public_service->project_info();

        return Grid::make(new AirdropModel(), function (Grid $grid) use ($shop_lst, $project_lst,$public_service) {
            $grid->column('id', 'ID');
            $grid->column('start_at', '开始时间')->display(function ($val) {
                return date("Y-m-d H:i:s", $val);
            });
            $grid->column('status', '状态')->display(function ($val){
                return AirdropModel::$statusMap[$val];
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_lst) {
                if(!empty($val)){
                    return $shop_lst[$val]['text'];
                }
                return $val;
            });
            $grid->column('user_id', '店铺主信息')->display(function ($val) use ($public_service) {
                return $public_service->get_user_info($val);
            });

            $grid->column('v1', '当超发得时候记录消耗')->expand(function($val){
                $data[] = [];

     /*           [{"key": "project_id__36", "name": "项目Y", "image": "/index/header/20250501/3c54f816b061e754163673878ae0a9cf_endeavour_os_simple_wallpaper_light.png", "value": 10}]
[{"key": "conform_gas", "name": "GAS", "image": "/admin/67d27b9d06f16.jpg", "value": 11}]*/
                if(!empty($this->consume_json)){
                    $consume_json = json_decode($this->consume_json, true);
                    foreach($consume_json as $val){
                        $data[] = [$val['key'], $val['name'], $val['image'], $val['value']];
                    }
                }
                return new Table(['key值', '名字', '图片','数量'], $data);
            });
            $grid->column('is_freeze', '是否强制冻结')->radio(AirdropModel::$isFreezeMap);

            $grid->column('shop_project_id', '项目信息')->display(function ($val)use ($project_lst){
                if(!empty($val)){
                    return $project_lst[$val]['text']."(".$val.")";
                }else{
                    return $val;
                }
            });
            $grid->column('name', '活动名字');
            $grid->column('snapshot_status', '快照状态')->display(function($val){
                return AirdropModel::$snapshotStatusMap[$val];
            });
            $grid->column('snapshot_exec_time', '快照执行时间')->display(function($val){
                return date("Y-m-d H:i:s", $val);
            });
            $grid->column('snapshot_picture_id', '快照藏品ID');
            $grid->column('snapshot_picture_num', '快照藏品数量');
            $grid->column('ad_id', '公告ID');
            $grid->column('image', '图片')->image("",100,100);
            $grid->column('need_gas_number', '消耗GAS数量');
            $grid->column('deduct_gas_status', '扣除GAS状态')->display(function ($val){
                return AirdropModel::$deductGaseStatusMap[$val];
            });
            $grid->column('pledge_number', '质押项目数量');
            $grid->column('created_at', '创建时间');


            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("status", "状态")->select(AirdropModel::$statusMap);
                $filter->equal("shop_id", "店铺信息")->select('shopping_lst/all_info');
                $filter->where("phone", function ($query) {
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone", "=", $mobile)
                        ->value("user_id");
                    $query->where('user_id', '=', $user_id);
                }, '店铺主手机号');
                $filter->where("account", function ($query) {
                    $account = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("account", "like", "%$account%")
                        ->value("user_id");
                    $query->where('user_id', '=', $user_id);
                }, '店铺主账号');
                $filter->equal("is_freeze", "是否强制冻结")->select(AirdropModel::$isFreezeMap);
                $filter->equal("snapshot_status", "快照状态")->select(AirdropModel::$snapshotStatusMap);
                $filter->equal("deduct_gas_status", "扣除gas状态")->select(AirdropModel::$deductGaseStatusMap);
                $filter->equal("ad_id", "公告信息")->select("ad_lst/all_info");
            });

        });
    }
}
