<?php

namespace App\Admin\Controllers;

use App\Models\MaterialActivityModel;
use App\Services\PublicService;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class MaterialActivityController extends BaseController
{
    protected $title = "合分置缤配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        $shop_info = $public_service->shop_info();
        return Grid::make(new MaterialActivityModel(), function (Grid $grid) use ($picture_info,$shop_info) {
            $grid->column('v5', "查看配置")->display(function () {
                return "<button class='btn btn-danger view-config' data-id='" . $this->id . "'>查看</button>&nbsp;";
            });
            $grid->column('id', 'ID');
            $grid->column("user_id","创建者")->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('is_freeze', '是否冻结')->select(MaterialActivityModel::$isFreezeMap);
            $grid->column('name', '活动名字');
            $grid->column('description', '活动描述');
            $grid->column('image', '展示图片')->help("获得的第一张图")->image("", 100, 100);
            $grid->column('number_limit', '每人单次可参与次数');
            $grid->column('number_total', '由获得方案相加');
            $grid->column('number_consume', '参与次数');
            $grid->column('activity_type', '活动类型')->display(function ($value) {
                return MaterialActivityModel::$activityTypeMap[$value];
            });
            $grid->column('sort', '排序')->editable();
            $grid->column('v1', '时间组')->expand(function () {
                $start_time = $this->start_time;
                if (!empty($start_time)) {
                    $start_time = date('Y-m-d H:i:s', $start_time);
                }
                $end_time = $this->end_time;
                if (!empty($end_time)) {
                    $end_time = date('Y-m-d H:i:s', $end_time);
                }
                $white_start_time = $this->white_start_time;
                if (!empty($white_start_time)) {
                    $white_start_time = date('Y-m-d H:i:s', $white_start_time);
                }
                $snapshot_exec_time = $this->snapshot_exec_time;
                if (!empty($snapshot_exec_time)) {
                    $snapshot_exec_time = date('Y-m-d H:i:s', $snapshot_exec_time);
                }
                $created_at = $this->created_at;

                $data[] = [$start_time, $end_time, $white_start_time, $snapshot_exec_time, $created_at];
                return new Table(['全民开始时间', '全民截至时间', '快照优先开始时间', '快照执行时间', '创建时间'], $data);
            });
            $grid->column('snapshot_status', '快照状态')->display(function ($value) {
                return MaterialActivityModel::$snapshotStatusMap[$value];
            });
            $grid->column("snapshot_picture_id", "快照藏品")->display(function ($val) use ($picture_info) {
                if (!empty($val)) {
                    return $picture_info[$val] ? $picture_info[$val]['text'] : $val;
                }
                return $val;
            });
            $grid->column('snapshot_picture_num', '快照数量');
            $grid->column('ad_id', '公告ID');
            $grid->column('status', '活动状态')->display(function ($value) {
                return MaterialActivityModel::$statusMap[$value];
            });
            $grid->column('iden_type', '身份')->display(function ($value) {
                return MaterialActivityModel::$idenTypeMap[$value];
            });
            $grid->column('is_batch_status', '是否开启批量')->display(function ($value) {
                return MaterialActivityModel::$isBatchStatusMap[$value];
            });
            $grid->column('shop_id', '店铺信息')->display(function ($value)use ($shop_info) {
               if(!empty($value)){
                   return $shop_info[$value]?$shop_info[$value]['text']:"";
               }
               return $value;
            });

            $grid->column('white_status', '白名单类型')->display(function ($value) {
                return MaterialActivityModel::$whiteStatusMap[$value];
            });
            $grid->column('v2', '当超发得时候记录消耗')->expand(function($val){
                $data[] = [];
                if(!empty($this->consume_json)){
                    $consume_json = json_decode($this->consume_json, true);
                    foreach($consume_json as $val){
                        $data[] = [$val['key'], $val['name'], $val['image'], $val['value']];
                    }
                }
                return new Table(['key值', '名字', '图片','数量'], $data);
            });

            $grid->model()->orderByDesc("sort")->paginate(10);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $this->script = <<<EOT
$('.view-config').unbind('click').click(function() {
            var id = $(this).data('id');
            window.location.href = "/admin/material_activity_group_lst?activity_id="+id;
});

EOT;
            Admin::script($this->script);

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "活动名称");
                $filter->equal("snapshot_picture_id", "快照持有藏品ID");
                $filter->equal("ad_id", "公告ID");
                $filter->equal("snapshot_status", "快照状态")->select(MaterialActivityModel::$snapshotStatusMap);
                $filter->equal("status", "状态")->select(MaterialActivityModel::$statusMap);
                $filter->equal("iden_type", "身份")->select(MaterialActivityModel::$idenTypeMap);
                $filter->equal("is_freeze", "是否强制冻结")->select(MaterialActivityModel::$isFreezeMap);
                $filter->equal("white_status", "白名单类型")->select(MaterialActivityModel::$whiteStatusMap);
                $filter->equal("activity_type", "活动类型")->select(MaterialActivityModel::$activityTypeMap);
                $this->filter_user($filter);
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
        return Form::make(new MaterialActivityModel(), function (Form $form) {
            $form->select('is_freeze', "是否强制冻结")->options(MaterialActivityModel::$isFreezeMap)->required();

            $form->number('sort', "排序")->min(0)->max(99999)->default(0)->required();
            (new PublicController())->public_form($form);


        });
    }
}
