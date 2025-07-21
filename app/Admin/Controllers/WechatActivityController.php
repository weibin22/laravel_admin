<?php

namespace App\Admin\Controllers;

use App\Models\ShopProjectModel;
use App\Models\WechatActivityModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WechatActivityController extends BaseController
{
    protected $title = "小程序活动配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = (new PublicService());
        $shop_lst = $public_service->shop_info();
        return Grid::make(new WechatActivityModel(), function (Grid $grid) use ($shop_lst) {
            $grid->column('id', 'ID');
            $grid->column('other_type', '奖品类型')->display(function ($val) {
                return WechatActivityModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '奖品ID');
            $grid->column('other_name', '奖品名称');
            $grid->column('other_image', '奖品图片')->image("", 100, 100);
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_lst) {
                if (!empty($shop_lst[$val])) {
                    return $shop_lst[$val]['text'];
                }
                return "-";
            });
            $grid->column('desc', '描述');
            $grid->column('rule_type', '活动类型')->display(function ($val) {
                return WechatActivityModel::$ruleTypeMap[$val];
            });
            $grid->column('rule_data', '规则明细');
            $grid->column('stock', '库存');
            $grid->column('sort', '排序')->editable();
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("other_name", "奖品名称");
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $filter->equal("rule_type", "活动类型")->select(WechatActivityModel::$ruleTypeMap);
                $filter->equal("other_type", "奖品类型")->select(WechatActivityModel::$otherTypeMap);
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
        return Form::make(new WechatActivityModel(), function (Form $form) {
            $form->saving(function (Form $form){

                    //查询项目信息
                    $project_info = (new ShopProjectModel())
                        ->query()
                        ->where("id", "=", $form->other_id)
                        ->first();
                    if(empty($project_info)){
                        return $form->response()->error("项目不存在。");
                    }

                    $stock = intval($form->stock);
                    //判断库存
                    if($project_info['official_stock']<$stock){
                        return $form->response()->error("库存不足。");
                    }

                    //处理规则
                    if($form->rule_type==WechatActivityModel::RULE_TYPE_THREE){
                        $rule_data = [
                          "other_id"=>$form->picture_id
                        ];
                    }ELSEIF($form->rule_type==WechatActivityModel::RULE_TYPE_FOUR){
                        $rule_data = [
                            "start_time"=>$form->start_time,
                            "end_time"=>$form->end_time
                        ];
                    }else{
                        $rule_data = [];
                    }

                    DB::beginTransaction();
                    try{
                        //创建活动
                        (new WechatActivityModel())
                            ->query()
                            ->insert([
                                "other_image"=>$project_info['image'],
                                "other_name"=>$project_info['name'],
                                "shop_id"=>$project_info['shop_id'],
                                "desc"=>$form->desc,
                                "sort"=>$form->sort,
                                "other_type"=>$form->other_type,
                                "other_id"=>$form->other_id,
                                "rule_type"=>$form->rule_type,
                                "rule_data"=>json_encode($rule_data),
                                "stock"=>$stock,
                                "created_at"=>time()
                            ]);
                        //减少库存
                        (new ShopProjectModel())
                            ->query()
                            ->where("id", "=", $form->other_id)
                            ->decrement("official_stock", $stock);
                        DB::commit();
                    }catch (\Exception $e){
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());

                    }
                    return $form->response()->success("创建成功。")->redirect(admin_url("wechat_activity_lst"));
            });
            $form->select('other_type', "奖品类型")->options(WechatActivityModel::$otherTypeMap)->load("other_id", "wechat_activity_lst/good_other_info")->required();
            $form->select('other_id', "关联信息");
            $form->editor('desc', "描述")->imageUrl('public_lst/upload_info')->imageDirectory("wechat_activity/desc")->required();
            $form->text('sort', "排序")->default(0)->required();
            $form->select('rule_type', "活动类型")->options(WechatActivityModel::$ruleTypeMap)->required();
            $form->number('stock', "库存")->default(0)->required();
            $form->select("picture_id", "持有图片")->options("picture_lst/picture_info")->help("活动类型为'持有X领取'选择");
            $form->datetime("start_time", "开始时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->help("活动类型为'邀请好友领取'选择");
            $form->datetime("end_time", "结束时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->help("活动类型为'邀请好友领取'选择");
            (new PublicController())->public_form($form);
        });
    }

    public function good_other_info(Request $request)
    {
        $type = $request->get('q');

        $data = [];
        $public_service = new PublicService();
        if ($type == 1) { //数字藏品
            $data = [];
            //$data = $public_service->picture_info();
        } elseif ($type == 2) { //道具
            //$data = $public_service->prop_info();
        } elseif ($type == 3) {    //盲盒
            //$data = $public_service->box_info();
        } elseif ($type == 4) {  //PFP
            // $data = $public_service->pfp_info();
        } elseif ($type == WechatActivityModel::OTHER_TYPE_PROJECT) {
            $shop_project_info = (new ShopProjectModel())
                ->query()
                ->where("official_stock", ">", 0)
                ->where("status", "=", ShopProjectModel::STATUS_SUCCESS)
                ->get(['id', 'name', 'official_stock'])
                ->toArray();
            $data = [];
            foreach ($shop_project_info as $val) {
                $data[] = [
                    "id" => $val['id'],
                    "text" => "项目名字:" . $val['name'] . ";库存:" . $val['official_stock'] . ";",
                ];
            }
        }
        return $data;
    }

}
