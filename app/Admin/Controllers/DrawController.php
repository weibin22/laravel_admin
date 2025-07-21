<?php

namespace App\Admin\Controllers;

use App\Models\BoxModel;
use App\Models\DrawModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use App\Models\UserModel;
use App\Services\PublicService;
use App\Services\UrlsClass;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class DrawController extends BaseController
{
    protected $title = "配置";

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
        $shop_info = $public_service->shop_info();
        $project_info = $public_service->project_info();

        return Grid::make(new DrawModel(), function (Grid $grid) use ($picture_info, $prop_info, $box_info,$shop_info,$project_info) {
            $grid->column('id', 'ID');
            $grid->column('name', '活动名称');
            $grid->column('type', '活动类型')->display(function($val){
                return DrawModel::$typeMap[$val];
            });

            $grid->column('shop_id', '店铺信息')->display(function($val)use ($shop_info){
                if(!empty($val)){
                    return $shop_info[$val]['text'];
                }
                return "-";
            });
            $grid->column('user_id', '店铺主信息')->display(function($val){
                (new PublicService())->get_user_info($val);
            });
            $grid->column('is_freeze', '是否强制冻结')->select(DrawModel::$isFreezeMap);

            $grid->column('status', '状态')->display(function ($val) {
                return DrawModel::$statusMap[$val];
            });

            $grid->column('other_type', '类型')->display(function ($val) {
                if(!empty($val)){
                    return DrawModel::$otherTypeMap[$val];
                }
                return "-";
            });
            $grid->column('other_id', '空投商品')->display(function ($val) use ($picture_info, $prop_info, $box_info) {
                if ($this->other_type == DrawModel::OTHER_TYPE_PICTURE) {  //数字藏品
                    return $picture_info[$val]?$picture_info[$val]['text']:"";
                } elseif ($this->other_type == DrawModel::OTHER_TYPE_PROP) { //道具
                    return $prop_info[$val]?prop_info[$val]['text']:"";
                } elseif ($this->other_type == DrawModel::OTHER_TYPE_BOX) {   //盲盒
                    return $box_info[$val]?$box_info[$val]['text']:"";
                } else {
                    return "-";
                }
            });
            $grid->column('other_number', '关联数量');
            $grid->column('limit_number', '最多参加次数');
            $grid->column('iden_type', '身份')->display(function($val){
                return DrawModel::$idenTypeMap[$val];
            });

            //[{"key": "conform_gas", "name": "GAS", "image": "/admin/67d27b9d06f16.jpg", "value": 1}]
            //[{"key": "project_id__32", "name": "测试合成001", "image": "/index/header/20250430/57e8c1dbbe542f511641ed8e8d4b12d5_XX 藏品公告 (5).png", "value": "1"}]
            $grid->column('v1', '当超发得时候记录消耗')->expand(function ($val) {
                $data[] = [];
                 if(!empty($this->consume_json)){
                     $consume_json = json_decode($this->consume_json, 1);
                     foreach ($consume_json as $val) {
                        $data[] = [
                          $val['key'],
                          $val['name'],
                         "<img src='".UrlsClass::BASE_URL_IMAGE."{$val['image']}' width='100px' height='100px'>",
                          $val['value'],
                        ];
                     }
                 }
                return new Table(['key', '名字', '图片','值'], $data);
            });

            $grid->column('shop_project_id', '项目信息')->display(function($val)use ($project_info){
                if(!empty($val)){
                    return $project_info[$val]?$project_info[$val]['text']:"";
                }
            });
            $grid->column('v2', '时间')->expand(function ($val) {
                $start_at = $this->start_at;
                if(!empty($start_at)){
                    $start_at = date("Y-m-d H:i:s", $start_at);
                }
                $end_at = $this->end_at;
                if(!empty($end_at)){
                    $end_at = date("Y-m-d H:i:s", $end_at);
                }
                $snapshot_exec_time = $this->snapshot_exec_time;
                if(!empty($snapshot_exec_time)){
                    $snapshot_exec_time = date("Y-m-d H:i:s", $snapshot_exec_time);
                }
                $white_start_time = $this->white_start_time;
                if(!empty($white_start_time)){
                    $white_start_time = date("Y-m-d H:i:s", $white_start_time);
                }
                $created_at = $this->created_at;


                $data[] = [
                    $start_at,
                    $end_at,
                    $white_start_time,
                    $snapshot_exec_time,
                    $created_at,
                ];

                return new Table(['开始时间', '结束时间', '快照开始时间','快照执行时间','创建时间'], $data);
            });
            $grid->column('white_status', '白名单状态')->display(function($val){
                return DrawModel::$whiteStatusMap[$val];
            });
            $grid->column('snapshot_status', '快照状态')->display(function($val){
                return DrawModel::$snapshotStatusMap[$val];
            });
            $grid->column('snapshot_picture_id', '快照藏品ID');
            $grid->column('snapshot_picture_num', '快照藏品数量');
            $grid->column('empty_prize_number', '空奖数量');
            $grid->column('money', '付费金额');
            $grid->column('ad_id', '公告ID');
            $grid->column('image', '图片')->image("",100,100);
            $grid->column('shop_user_id', '商家用户信息')->display(function($val){
                if(!empty($val)){
                    return (new PublicService())->get_user_info($val);
                }
                return "-";
            });
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(10);



            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("other_type", "抽签奖品类型")->select(DrawModel::$otherTypeMap);
                $filter->equal("status", "状态")->select(DrawModel::$statusMap);


            });
        });
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new DrawModel(), function (Form $form) {
            $form->select('is_freeze', "是否冻结")->options(DisplaceModel::$isFreezeMap);
            $form->text("sort", "排序");
            (new PublicController())->public_form($form);
        });
    }

    /**
     * @Notes:全部的抽枪
     * @Interface all_info
     * @return array
     * @author: yxn
     * @Time: 2025/3/3   16:10
     */
    public function all_info()
    {
        $draw_main_info = (new DrawModel())
            ->query()
            ->get(['id', 'other_type as type', 'other_id', 'other_number as number'])
            ->toArray();
        $return = [];
        if(!empty($draw_main_info)){
            foreach($draw_main_info as $val){
                if($val['type'] == 1){
                    $return[] = [
                        'id'=>$val['id'],
                        "text"=>(new PictureModel())->query()->where("id","=",$val['other_id'])->value("name")."*".$val['number']."(".$val['id'].")"
                    ];
                }elseif($val['type'] == 2){
                    $return[] = [
                        'id'=>$val['id'],
                        "text"=>(new PropModel())->query()->where("id","=",$val['other_id'])->value("name")."*".$val['number']."(".$val['id'].")"
                    ];
                }elseif($val['type'] == 3){
                    $return[] = [
                        'id'=>$val['id'],
                        "text"=>(new BoxModel())->query()->where("id","=",$val['other_id'])->value("name")."*".$val['number']."(".$val['id'].")"
                    ];
                }
            }
        }
        return $return;
    }

}
