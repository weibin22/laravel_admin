<?php

namespace App\Admin\Controllers;

use App\Models\MaterialActivityGroupConfigModel;
use App\Models\MaterialActivityGroupConfigPrecutModel;
use App\Models\MaterialActivityGroupModel;
use App\Models\MaterialActivityGroupPrecutModel;
use App\Models\MaterialActivityModel;
use App\Models\MaterialActivityPrecutModel;
use App\Models\PictureModel;
use App\Models\ShopProjectModel;
use App\Services\PublicService;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialActivityPrecutController extends BaseController
{
    protected $title = "官方合分置缤配置";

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
        return Grid::make(new MaterialActivityPrecutModel(), function (Grid $grid) use ($picture_info, $shop_info) {
            $grid->column('v5', "发布")->display(function () {
                return "<button class='btn btn-danger hebing' data-id='" . $this->id . "'>合并</button>&nbsp;";
            });
            $grid->column('id', 'ID');

            $grid->column('name', '活动名字');
            $grid->column('description', '活动描述');
            $grid->column('image', '展示图片')->help("获得的第一张图")->image("", 100, 100);
            $grid->column('number_limit', '每人单次可参与次数');
            $grid->column('number_total', '由获得方案相加');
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

            $grid->column("snapshot_picture_id", "快照藏品")->display(function ($val) use ($picture_info) {
                if (!empty($val)) {
                    return $picture_info[$val] ? $picture_info[$val]['text'] : $val;
                }
                return $val;
            });
            $grid->column('snapshot_picture_num', '快照数量');

            $grid->column('white_status', '白名单类型')->display(function ($value) {
                return MaterialActivityModel::$whiteStatusMap[$value];
            });
            $grid->column('v2', '当超发得时候记录消耗')->expand(function ($val) {
                $data[] = [];
                if (!empty($this->consume_json)) {
                    $consume_json = json_decode($this->consume_json, true);
                    foreach ($consume_json as $val) {
                        $data[] = [$val['key'], $val['name'], $val['image'], $val['value']];
                    }
                }
                return new Table(['key值', '名字', '图片', '数量'], $data);
            });

            $grid->model()->orderByDesc("sort")->paginate(10);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableEditButton();
            $grid->disableViewButton();

            $this->script = <<<EOT
$('.hebing').unbind('click').click(function() {
            var id = $(this).data('id');
            Dcat.swal.fire({
                title: "确定要进行合并操作吗？",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "确认",
                showLoaderOnConfirm: true,
                cancelButtonText: "取消",
                preConfirm: function() {
                   $.ajax({
                        method: 'post',
                        url: '/admin/activity_precut_lst/hebing',
                        data:{id:id},
                        success: function (data) {
                            if(data.code == 200){
                                Dcat.swal.fire('SUCCESS',data.msg,'success');
                                location.href = location.href;
                            }else{
                               Dcat.swal.fire({
                                        title: data.msg,
                                        type: "warning"
                                });
                            }
                        }
                    });
                }
            });
});

EOT;
            Admin::script($this->script);

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "活动名称");
                $filter->equal("snapshot_picture_id", "快照持有藏品ID");
                $filter->equal("snapshot_status", "快照状态")->select(MaterialActivityModel::$snapshotStatusMap);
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
        return Form::make(new MaterialActivityPrecutModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                if ($form->isCreating()) {
                    //当前时间
                    $time = time();
                    //判断开始时间和结束时间
                    $start_time = strtotime($form->start_time);
                    $end_time = strtotime($form->end_time);

                    DB::beginTransaction();
                    try {
                        (new MaterialActivityPrecutModel())
                            ->query()
                            ->insert([
                                "activity_type" => $form->activity_type,
                                "name" => $form->name,
                                "description" => $form->description,
                                "number_limit" => $form->number_limit,
                                "start_time" => $start_time,
                                "end_time" => $end_time,
                                "sort" => $form->sort,
                                "white_status" => $form->white_status,
                                "white_start_time" => bcsub($start_time, 900),
                                "snapshot_exec_time" => bcsub($start_time, 3600),
                                "snapshot_picture_id" => $form->snapshot_picture_id,
                                "snapshot_picture_num" => $form->snapshot_picture_num,
                                "created_at" => $time
                            ]);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $this->response()->error("保存失败,失败原因:" . $e->getMessage());
                    }
                    return $form->response()->success('新增成功。')->redirect("/activity_precut_lst");
                } elseif ($form->isDeleting()) {
                    $id = $form->getKey();
                    print_r($id);
                    die;
                }
                echo 123;
                die;

            });
            $form->tab('基础信息一', function (Form $form) {

                $form->select('activity_type', "活动类型")->options(MaterialActivityModel::$activityTypeMap)->required();
                $form->text('name', "活动名称")->required();
                $form->textarea('description', "活动描述")->required();


            })->tab('基础信息二', function (Form $form) {

                $form->number("number_limit", "每人单次可参与次数")->default(1)->required();
                $form->datetime("start_time", "开始时间")->saving(function ($v) {
                    return strtotime($v);
                })->customFormat(function ($paths) {
                    return date("Y-m-d H:i:s", $paths);
                })->required();
                $form->datetime("end_time", "结束时间")->saving(function ($v) {
                    return strtotime($v);
                })->customFormat(function ($paths) {
                    return date("Y-m-d H:i:s", $paths);
                })->required();
                $form->number("sort", "排序")->default(0)->required();

            })->tab('白名单信息', function (Form $form) {

                $form->select("white_status", "状态")->options(MaterialActivityModel::$whiteStatusMap)->required();
                $form->select("snapshot_picture_id", "快照藏品ID")->options("picture_lst/picture_info");
                $form->number("snapshot_picture_num", "快照藏品数量")->default(0);

            });
            $form->hidden("white_start_time", "快照优先开始时间");
            $form->hidden("snapshot_exec_time", "快照执行时间");
            $form->hidden("created_at", "创建时间");
            (new PublicController())->public_form($form);
        });
    }

    /**
     * @Notes:全部活动类型
     * @Interface all_info
     * @return array
     * @author: yxn
     * @Time: 2025/5/15   11:15
     */
    public function all_info()
    {
        $info = (new MaterialActivityPrecutModel())
            ->query()
            ->get(['id', 'name', 'activity_type'])
            ->toArray();

        $return = [];
        foreach ($info as $val) {
            $return[] = [
                "id" => $val['id'],
                "text" => $val['name'] . "(" . MaterialActivityModel::$activityTypeMap[$val['activity_type']] . ")"
            ];
        }
        return $return;
    }


    /**
     * @Notes:获取活动项目ID
     * @Interface project_picture_info
     * @return array
     * @author: yxn
     * @Time: 2025/5/14   15:49
     */
    public function project_picture_info(Request $request)
    {
        $other_type = $request->get('q');

        if ($other_type == MaterialActivityModel::OTHER_TYPE_PICTURE) {

            return (new PictureModel())
                ->query()
                ->where("iden_type", "=", PictureModel::IDEN_TYPE_OFFICIAL)
                ->get(["id", "name as text"])
                ->toArray();

        } elseif ($other_type == MaterialActivityModel::OTHER_TYPE_PROJECT) {
            $shop_project_info = (new ShopProjectModel())
                ->query()
                ->where("official_stock", ">", 0)
                ->get(["id", 'official_stock', 'name'])
                ->toArray();
            if (empty($shop_project_info)) {
                return [];
            }
            $return_info = [];
            foreach ($shop_project_info as $val) {
                $return_info[] = [
                    "id" => $val['id'],
                    "text" => $val['name'] . "(库存:" . $val['official_stock'] . ")"
                ];
            }
            return $return_info;
        } else {
            return [];
        }
    }

    public function hebing(Request $request)
    {
        //活动ID
        $activity_id = $request->get('id');

        //查询活动信息
        $material_activity_precut_info = (new MaterialActivityPrecutModel())
            ->query()
            ->where("id", "=", $activity_id)
            ->first();
        if (empty($material_activity_precut_info)) {
            return ['code' => 201, 'msg' => '活动不存在'];
        }

        //查询全部的组
        $material_activity_group_precut_info = (new MaterialActivityGroupPrecutModel())
            ->query()
            ->where("activity_id", "=", $activity_id)
            ->get()
            ->toArray();
        if (empty($material_activity_group_precut_info)) {
            return ['code' => 201, 'msg' => '活动组不存在'];
        }
        $number_total = 0;
        foreach ($material_activity_group_precut_info as $val) {
            if ($val['type'] == MaterialActivityGroupModel::TYPE_ADD) {
                $number_total += $val['number_total'];
            }
        }
        if ($number_total <= 0) {
            return ['code' => 201, 'msg' => '活动组数量不正确'];
        }
        $material_activity_group_precut_info = array_column($material_activity_group_precut_info, null, 'id');


        //查询全部的组配置
        $material_activity_group_config_precut_info = (new MaterialActivityGroupConfigPrecutModel())
            ->query()
            ->where("activity_id", "=", $activity_id)
            ->get()
            ->toArray();
        if (empty($material_activity_group_config_precut_info)) {
            return ['code' => 201, 'msg' => '活动组配置不存在'];
        }

        $flag = 1;
        $image = "";

        //项目信息组
        $shop_project_info = [];

        foreach ($material_activity_group_config_precut_info as $val) {

            if ($val['type'] == MaterialActivityGroupConfigModel::TYPE_ADD && $flag == 1) {
                $image = $val['other_image'];
                $flag = 0;
            }

            if ($val['other_type'] == MaterialActivityModel::OTHER_TYPE_PROJECT) {

                if ($material_activity_group_precut_info[$val['group_id']]['type'] == MaterialActivityGroupModel::TYPE_DEL) {
                    return ['code' => 201, 'msg' => '活动组配置错误，消耗只能是数字藏品。'];
                }

                //总数量
                $total_number = bcmul($val['other_number'], $material_activity_group_precut_info[$val['group_id']]['number_total']);

                if (!empty($shop_project_info[$val['other_id']])) {
                    $shop_project_info[$val['other_id']] += $total_number;
                } else {
                    $shop_project_info[$val['other_id']] = $total_number;
                }
            }

            $material_activity_group_precut_info[$val['group_id']]['item'][] = [
                "activity_id" => $activity_id,
                "created_at" => strtotime($val['created_at']),
                "group_id" => $val['group_id'],
                "other_type" => $val['other_type'],
                "other_id" => $val['other_id'],
                "type" => $val['type'],
                "other_number" => $val['other_number'],
                "other_name" => $val['other_name'],
                "other_image" => $val['other_image'],
            ];
        }

        if (empty($image)) {
            return ['code' => 201, 'msg' => '活动组配置图片不存在'];
        }

        $material_activity_info = [
            "name" => $material_activity_precut_info['name'],
            "description" => $material_activity_precut_info['description'],
            "start_time" => $material_activity_precut_info['start_time'],
            "end_time" => $material_activity_precut_info['end_time'],
            "white_start_time" => $material_activity_precut_info['white_start_time'],
            "snapshot_exec_time" => $material_activity_precut_info['snapshot_exec_time'],
            "snapshot_picture_id" => $material_activity_precut_info['snapshot_picture_id'],
            "snapshot_picture_num" => $material_activity_precut_info['snapshot_picture_num'],
            "sort" => $material_activity_precut_info['sort'],
            "iden_type" => MaterialActivityModel::IDEN_TYPE_OFFICIAL,
            "consume_json" => json_encode([]),
            "created_at" => strtotime($material_activity_precut_info['created_at']),
            "number_limit" => $material_activity_precut_info['number_limit'],
            "number_total" => $number_total,
            "white_status" => $material_activity_precut_info['white_status'],
            "activity_type" => $material_activity_precut_info['activity_type'],
            "image" => $image,
        ];

        //判断项目是否足够
        if (!empty($shop_project_info)) {
            foreach ($shop_project_info as $key => $val) {
                $official_stock = (new ShopProjectModel())
                    ->query()
                    ->where("id", "=", $key)
                    ->value("official_stock");
                $official_stock = $official_stock ?? 0;
                if ($official_stock < $val) {
                    return ['code' => 201, 'msg' => '项目质押库存不足。'];
                }
            }
        }


        DB::beginTransaction();
        try {

            //插入活动主表
            $material_activity_id = (new MaterialActivityModel())
                ->query()
                ->insertGetId($material_activity_info);
            //插入活动组和组信息表
            if (!empty($shop_project_info)) {
                foreach ($shop_project_info as $key => $val) {
                    (new ShopProjectModel())
                        ->query()
                        ->where("id", "=", $key)
                        ->decrement("official_stock", $val);
                }
            }

            foreach ($material_activity_group_precut_info as $val) {
                $material_activity_group_id = (new MaterialActivityGroupModel())
                    ->query()
                    ->insertGetId([
                        "activity_id" => $material_activity_id,
                        "created_at" => strtotime($val['created_at']),
                        "number_total" => $val['number_total'],
                        "type" => $val['type']
                    ]);

                $newArray = array_map(function ($item)use ($material_activity_group_id,$material_activity_id) {
                    if (isset($item['group_id'])) {
                        $item['group_id'] = $material_activity_group_id;
                        $item['activity_id'] = $material_activity_id;
                    }
                    return $item;
                }, $val['item']);

                (new MaterialActivityGroupConfigModel())
                    ->query()
                    ->insert($newArray);
            }

            //删除
            (new MaterialActivityPrecutModel())
                ->query()
                ->where("id","=",$activity_id)
                ->delete();
            (new MaterialActivityGroupPrecutModel())
                ->query()
                ->where("activity_id","=",$activity_id)
                ->delete();
            (new MaterialActivityGroupConfigPrecutModel())
                ->query()
                ->where("activity_id","=",$activity_id)
                ->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return ['code' => 201, 'msg' => '合并失败,失败原因:' . $e->getMessage()];
        }
        return ['code' => 200, 'msg' => '合并成功'];
    }
}
