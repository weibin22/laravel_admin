<?php

namespace App\Admin\Controllers;

use App\Models\MaterialActivityGroupConfigModel;
use App\Models\MaterialActivityLogModel;
use App\Models\MaterialActivityModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class MaterialActivityLogController extends BaseController
{
    protected $title = "参与活动日志";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new MaterialActivityLogModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('activity_id', '活动ID')->display(function ($value){
                $title =  (new MaterialActivityModel())
                    ->query()
                    ->where('id', $value)
                    ->value('name');
                return $title." (ID: $value)";
                return $value;
            });
            $grid->column('user_id', '用户信息')->display(function ($value){
                return (new PublicService())->get_user_info($value);
            });
            $grid->column('group_in_id', '消耗组ID');
            $grid->column('group_out_id', '获得组ID');
            $grid->column('multi', '倍率');

            $grid->column('v1', '消耗详情')->expand(function ($value){
                $data[] = [];
                if(!empty($this->consume_json)){
                    $consume_json = json_decode($this->consume_json, true);
                    foreach ($consume_json as $key => $item){
                        $data[] = [$item['other_id'], $item['other_name'], MaterialActivityLogModel::$otherTypeMap[$item['other_type']], $item['other_number']];
                    }
                }
                return new Table(['ID', '名称', '类型', '数量'], $data);
            });
            $grid->column('v2', '获取详情')->expand(function ($value){
                $data[] = [];
                if(!empty($this->gain_json)){
                    $gain_json = json_decode($this->gain_json, true);
                    foreach ($gain_json as $key => $item){
                        $data[] = [
                            $item['id'],
                            MaterialActivityGroupConfigModel::$typeMap[$item['type']],
                            $item['group_id'],
                            $item['other_id'],
                            $item['other_name'],
                            MaterialActivityLogModel::$otherTypeMap[$item['other_type']],
                            $item['other_number'],
                            $item['activity_id'],
                            $item['created_at']
                            ];
                    }

                }
                return new Table(['ID', '消耗/获取类型', '组ID', '关联ID','关联名字','关联奖品类型','关联奖品数量','活动ID','创建时间'], $data);
            });
            $grid->column('gain_json_md5', '获取md5');
            $grid->column('activity_type', '活动类型')->display(function ($value){
                return MaterialActivityModel::$activityTypeMap[$value];
            });
            $grid->column('created_at', '创建时间');

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal('activity_id', '活动ID');
                $filter->equal('group_in_id', '消耗组ID');
                $filter->equal('group_out_id', '获得组ID');
                $filter->equal('activity_type', '活动类型')->select(MaterialActivityModel::$activityTypeMap);
                $this->filter_user($filter);
            });

        });
    }

}
