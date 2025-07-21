<?php

namespace App\Admin\Controllers;

use App\Models\MailModel;
use App\Models\PropModel;
use App\Models\PropUserLogModel;
use App\Models\PropUserModel;
use App\Models\SeriesApplyModel;
use App\Models\SeriesModel;
use App\Models\ShopModel;
use App\Models\ShopSystemConfigModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SeriesApplyController extends BaseController
{
    protected $title = "系列审核";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $shop_info = $public_service->shop_info();
        return Grid::make(new SeriesApplyModel(), function (Grid $grid) use ($shop_info,$public_service) {
            $grid->column('id', 'ID');
            $grid->column("user_id", "用户信息")->display(function ($val)use ($public_service) {
               return $public_service->get_user_info($val);
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_info) {
                if (!empty($val)) {
                    return $shop_info[$val]['text'];
                }
                return "";
            });
            $grid->column('name', '系列名字');
            $grid->column('image', '系列图片')->image("", 100, 100);
            $grid->column('apply_status', '审核状态')->display(function ($val) {
                if ($this->apply_status == SeriesApplyModel::STATUS_UNAUDITED) {
                    return "<strong style='color:red'>" . SeriesApplyModel::$statusMap[$val] . "</strong>";
                } elseif ($this->apply_status == SeriesApplyModel::STATUS_FAIL) {
                    return "<strong style='color:blue'>" . SeriesApplyModel::$statusMap[$val] . "</strong>";
                } else {
                    return SeriesApplyModel::$statusMap[$val];
                }
            });
            $grid->column('apply_time', '审核时间');
            $grid->column('apply_desc', '审核拒绝原因');
            $grid->column('v2', '消耗信息')->expand(function ($val) {
                $data[] = [];
                $consume_json = json_decode($this->consume_json, true);
                if (!empty($consume_json)) {
                    //查询全部的道具
                    $prop_info = (new PublicService())->prop_info();

                    foreach ($consume_json as $key => $value) {
                        $data[] = [
                            $prop_info[$value['prop_id']]['text'],
                            $value['number'],
                            $value['rebate'] . "%",
                        ];

                    }
                }
                return new Table(['名字', '数量', '失败返回百分比'], $data);
            });
            $grid->column("created_at", "创建时间");
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(5);

            $grid->actions(function (Grid\Displayers\Actions $actions) {
                if($this->apply_status != SeriesApplyModel::STATUS_UNAUDITED){
                    $actions->disableEdit();
                }
                $actions->disableDelete();
                $actions->disableQuickEdit();
                $actions->disableView();
            });


            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "系列名字");
                $filter->equal("apply_status", "状态")->select(SeriesApplyModel::$statusMap);
                $filter->equal("shop_id", "店铺")->select("shop_lst/all_info");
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
        return Form::make(new SeriesApplyModel(), function (Form $form) {

            $form->saving(function (Form $form) {
                $series_apply_id = $form->getKey();
                //判断审核状态是否是待审核
                $series_apply_info = (new SeriesApplyModel())
                    ->query()
                    ->where("id", "=", $series_apply_id)
                    ->first();
                if (empty($series_apply_info)) {
                    return $form->response()->error("数据不存在!");
                }
                //判断状态
                if ($series_apply_info['apply_status'] != SeriesApplyModel::STATUS_UNAUDITED) {
                    return $form->response()->error("审核状态不正确!");
                }
                if ($form->apply_status == SeriesApplyModel::STATUS_UNAUDITED) {
                    return $form->response()->error("审核选择审核状态!");
                }

                $consume_json = json_decode($series_apply_info['consume_json'], true);
                $time = time();

                DB::beginTransaction();
                try {
                    //修改审核表
                    (new SeriesApplyModel())
                        ->query()
                        ->where("id", "=", $series_apply_id)
                        ->update([
                            "apply_status" => $form->apply_status,
                            "apply_desc" => $form->apply_desc,
                            "apply_time" => $time
                        ]);
                    //判断是否有消耗
                    if ($form->apply_status == SeriesApplyModel::STATUS_FAIL) {
                        if(!empty($consume_json)){
                            //记录道具消耗日志
                            $prop_user_log_info = [];
                            //回退gas数量
                            $gas_number = 0;
                            //[{"prop_id": 1,"number":10,"rebate":100},{"prop_id": 12,"number":10,"rebate":100}]
                            //回退道具
                            foreach ($consume_json as $value) {
                                $number = bcmul($value['number'], bcdiv($value['rebate'], 100, 2), 2);
                                if ($value['prop_id'] == PropModel::GAS_ID) {
                                    $gas_number += $number;
                                }
                                (new PropUserModel())
                                    ->query()
                                    ->where("user_id", "=", $series_apply_info['user_id'])
                                    ->where("prop_id", "=", $value['prop_id'])
                                    ->increment("number", $number);

                                $prop_user_log_info[] = [
                                    "type" => PropUserLogModel::TYPE_ADD,
                                    "user_id" => $series_apply_info['user_id'],
                                    "prop_id" => $value['prop_id'],
                                    "remark" => "店铺系列审核拒绝,回退道具",
                                    "created_at" => $time,
                                    "number" => $number,
                                    "is_shop" => PropUserLogModel::IS_SHOP_YES
                                ];
                            }

                            //扣除消耗
                            if ($gas_number > 0) {
                                (new ShopModel())
                                    ->query()
                                    ->where("id", "=", $series_apply_info['shop_id'])
                                    ->decrement("consume_gas_number", $gas_number);
                            }

                            //插入数据
                            if (!empty($prop_user_log_info)) {
                                (new PropUserLogModel())
                                    ->query()
                                    ->insert($prop_user_log_info);
                            }
                        }

                        //回退次数
                        (new ShopSystemConfigModel())
                            ->query()
                            ->where("shop_id","=", $series_apply_info['shop_id'])
                            ->increment("series_number", 1);
                        (new MailModel())
                            ->query()
                            ->insert([
                                "title"=>"店铺系列审核通知",
                                "content"=>"您的店铺系列已被管理员审核，审核结果：拒绝；拒绝原因：".$form->apply_desc."。",
                                "user_id"=> $series_apply_info['user_id'],
                                "created_at"=>time()
                            ]);
                    }
                    //判断审核通过  [{"number": 1, "rebate": 100, "prop_id": 1}]
                    if ($form->apply_status == SeriesApplyModel::STATUS_SUCCESS) {
                        //追加道具表
                        (new SeriesModel())
                            ->query()
                            ->insert([
                                "user_id" => $series_apply_info['user_id'],
                                "shop_id" => $series_apply_info['shop_id'],
                                "name" => $series_apply_info['name'],
                                "desc" => $series_apply_info['desc'],
                                "image" => $series_apply_info['image'],
                                "created_at" => $time,
                                "iden_type" => SeriesModel::IDEN_TYPE_SHOPPING,
                            ]);
                        (new MailModel())
                            ->query()
                            ->insert([
                                "title"=>"店铺系列审核通知",
                                "content"=>"您的店铺系列已被管理员审核，审核结果：通过。",
                                "user_id"=> $series_apply_info['user_id'],
                                "created_at"=>time()
                            ]);
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return $form->response()->error($e->getMessage());
                }
                return $form->response()->success("审核成功!")->redirect(admin_url("series_apply_lst"));
            });

            $form->text('user_id', "用户ID")->disable();
            $form->text('shop_id', "店铺ID")->disable();
            $form->text('name', "系列名字")->disable();
            $form->image('image', "系列图片")->disable();
            $form->textarea('desc', "系列描述")->disable();
            $form->radio('apply_status', "审核状态")->options(SeriesApplyModel::$statusMap)->required();
            $form->textarea('apply_desc', "审核拒绝原因")->help("审核不通过时填写");
            $form->text('apply_time', "审核时间")->customFormat(function ($paths) {
                if (!empty($paths)) {
                    return date("Y-m-d H:i:s", $paths);
                }
                return "-";
            })->disable();
            (new PublicController())->public_form($form);
        });
    }
}
