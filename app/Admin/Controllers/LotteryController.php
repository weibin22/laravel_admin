<?php

namespace App\Admin\Controllers;

use App\Admin\Modals\LotteryConfig;
use App\Models\LotteryModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class LotteryController extends BaseController
{
    protected $title = "抽奖主";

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
        $pfp_info = $public_service->pfp_info();
        $shop_info = $public_service->shop_info();
        return Grid::make(new LotteryModel(), function (Grid $grid) use ($shop_info, $picture_info, $prop_info, $box_info, $pfp_info) {
            $grid->column('v123', '查看配置')->modal(function($modal){
                $modal->title("配置");
                // 自定义图标
                $modal->icon('fa-align-justify');

                // 允许在闭包内返回异步加载类的实例
                return LotteryConfig::make(['title' => $this->title]);
            });
            $grid->column('id', 'ID');
            $grid->column('name', '活动名字');
            $grid->column('is_freeze', '是否强制冻结')->select(LotteryModel::$isFreezeMap);
            $grid->column('status', '状态')->display(function ($val) {
                return LotteryModel::$statusMap[$val];
            });
            /*$grid->column('other_type', '消耗类型')->display(function ($val) {
                return LotteryModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '消耗商品')->display(function ($val) use ($picture_info, $prop_info, $box_info, $pfp_info) {
                if ($val == LotteryModel::OTHER_TYPE_PICTURE) {
                    return $picture_info[$val]['text'];
                } elseif ($val == LotteryModel::OTHER_TYPE_PROP) {
                    return $prop_info[$val]['text'];
                } elseif ($val == LotteryModel::OTHER_TYPE_BOX) {
                    return $box_info[$val]['text'];
                } elseif ($val == LotteryModel::OTHER_TYPE_PFP) {
                    return $pfp_info[$val]['text'];
                } else {
                    return "-";
                }
            });*/

            $grid->column('limit_number', '最多参加次数');
            $grid->column('iden_type', '身份')->display(function ($val) {
                return LotteryModel::$idenTypeMap[$val];
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_info) {    // 自定义显示列内容
                if (!empty($val)) {
                    return $shop_info[$val]['text'];
                }
                return $val;
            });
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('v1', '当超发得时候记录消耗')->expand(function ($val) {
                $data[] = [];

                if (!empty($this->consume_json)) {
                    $consume_json = json_decode($this->consume_json, true);
                    foreach ($consume_json as $val) {
                        $data[] = [$val['key'], $val['name'], $val['image'], $val['value']];
                    }
                }
                return new Table(['key值', '名字', '图片', '数量'], $data);
            });
            $grid->column('shop_project_id', '项目表ID');
            $grid->column('type', '参与类型')->display(function ($val) {
                return LotteryModel::$typeMap[$val];
            });
            $grid->column('white_status', '白名单类型')->display(function ($val) {
                return LotteryModel::$whiteStatusMap[$val];
            });
            $grid->column('snapshot_status', '快照状态')->display(function ($val) {
                return LotteryModel::$snapshotStatusMap[$val];
            });
            $grid->column("snapshot_picture_id", "快照数字藏品ID");
            $grid->column("snapshot_picture_num", "快照数字藏品数量");
            $grid->column("empty_prize_number", "空奖数量");
            $grid->column('v21', '时间')->expand(function ($val) {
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

                return new Table(['开始时间', '结束时间', '白名单开始时间','快照执行时间','创建时间'], $data);
            });
            $grid->column("ad_id", "公告ID");


            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(5);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "活动名字");
                $filter->equal("ad_id", "公告ID");
                $filter->equal("type", "参与类型")->select(LotteryModel::$typeMap);
                $filter->equal("white_status", "白名单类型")->select(LotteryModel::$whiteStatusMap);
                $filter->equal("snapshot_status", "快照状态")->select(LotteryModel::$snapshotStatusMap);
                $filter->equal("status", "状态")->select(LotteryModel::$statusMap);
                $filter->equal("is_freeze", "是否强制冻结")->select(LotteryModel::$isFreezeMap);
                $filter->equal("iden_type", "身份")->select(LotteryModel::$idenTypeMap);
                $filter->equal("shop_project_id", "项目ID");
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $this->filter_user($filter);

            });
        });
    }

}
