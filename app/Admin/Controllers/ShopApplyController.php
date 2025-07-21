<?php

namespace App\Admin\Controllers;

use App\Models\ConfigModel;
use App\Models\MailModel;
use App\Models\PropModel;
use App\Models\PropUserLogModel;
use App\Models\PropUserModel;
use App\Models\SeriesApplyModel;
use App\Models\ShopApplyModel;
use App\Models\ShopModel;
use App\Models\ShopSystemConfigModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ShopApplyController extends BaseController
{
    protected $title = "店铺审核";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $prop_info = $public_service->prop_info();
        return Grid::make(new ShopApplyModel(), function (Grid $grid) use ($prop_info,$public_service) {
            $grid->column('id', 'ID');
            $grid->column("user_id", "用户信息")->display(function ($val)use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('name', '店铺名字');
            $grid->column('logo', '店铺LOGO')->image("", 100, 100);
            $grid->column('username', '店主姓名');
            $grid->column('phone', '店主手机号');

            $grid->column('apply_status', '审核状态')->display(function ($val) {
                if ($this->apply_status == ShopApplyModel::STATUS_UNAUDITED) {
                    return "<strong style='color:red'>" . ShopApplyModel::$statusMap[$val] . "</strong>";
                }elseif($this->apply_status == ShopApplyModel::STATUS_FAIL){
                    return "<strong style='color:blue'>" . ShopApplyModel::$statusMap[$val] . "</strong>";
                }else{
                    return ShopApplyModel::$statusMap[$val];
                }
            });
            $grid->column('audit_desc', '审核拒绝原因');
            $grid->column('apply_time', '审核时间')->display(function ($val) {
                if(!empty($val)){
                    return date("Y-m-d H:i:s",$val);
                }
                return $val;
            });
            $grid->column('v3', '消耗')->expand(function ($val) use ($prop_info) {
                $data[] = [];
                $consume_json = json_decode($this->consume_json, 1);
                if (!empty($consume_json)) {
                    foreach ($consume_json as $value) {
                        $data[] = [$prop_info[$value['prop_id']]['text'], $value['number'], $value['rebate']."%"];
                    }
                }
                return new Table(['名称', '数量', '返回百分比'], $data);
            });
            $grid->column("created_at", "创建时间");
            $grid->scrollbarX()->paginate(5);
            $grid->model()->orderByDesc("id");

            $grid->actions(function (Grid\Displayers\Actions $actions) {
                if($this->apply_status != ShopApplyModel::APPLY_STATUS_DEFAULT){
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
                $filter->like("username", "店主姓名");
                $filter->like("phone", "店主手机号");
                $filter->like("name", "店铺名字");
                $filter->equal("apply_status", "审核状态")->select(ShopApplyModel::$statusMap);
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
        return Form::make(new ShopApplyModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                $shop_apply_id = $form->getKey();
                //判断是否已经审核过
                $shop_apply_info = (new ShopApplyModel())
                    ->query()
                    ->where("id", "=", $shop_apply_id)
                    ->first();
                if (empty($shop_apply_info)) {
                    return $form->response()->error('数据不存在!');
                }
                //判断状态
                if ($shop_apply_info['apply_status'] != ShopApplyModel::STATUS_UNAUDITED) {
                    return $form->response()->error("该申请已审核过，无需多次操作。");
                }

                if ($form->apply_status == ShopApplyModel::STATUS_UNAUDITED) {
                    return $form->response()->error("请选择审核状态。");
                }

                $consume_json = json_decode($shop_apply_info['consume_json'], true);
                $time = time();

                DB::beginTransaction();
                try {
                    //修改审核表信息
                    (new ShopApplyModel())
                        ->query()
                        ->where("id", "=", $shop_apply_id)
                        ->update([
                            "apply_status" => $form->apply_status,
                            "audit_desc" => $form->audit_desc,
                            "apply_time" => $time
                        ]);
                    //审核拒绝回退道具
                    if (!empty($consume_json) && $form->apply_status == ShopApplyModel::STATUS_FAIL) {
                        //记录道具消耗日志
                        $prop_user_log_info = [];
                        //[{"prop_id": 1,"number":10,"rebate":100},{"prop_id": 12,"number":10,"rebate":100}]
                        //回退道具
                        foreach ($consume_json as $value) {
                            $number = bcmul($value['number'], bcdiv($value['rebate'], 100, 2), 2);
                            (new PropUserModel())
                                ->query()
                                ->where("user_id", "=", $shop_apply_info['user_id'])
                                ->where("prop_id", "=", $value['prop_id'])
                                ->increment("number", $number);

                            $prop_user_log_info[] = [
                                "type" => PropUserLogModel::TYPE_ADD,
                                "user_id" => $shop_apply_info['user_id'],
                                "prop_id" => $value['prop_id'],
                                "remark" => "店铺开店申请审核拒绝,回退道具",
                                "created_at" => $time,
                                "number" => $number,
                                "is_shop" => PropUserLogModel::IS_SHOP_YES
                            ];

                        }
                        //插入数据
                        if (!empty($prop_user_log_info)) {
                            (new PropUserLogModel())
                                ->query()
                                ->insert($prop_user_log_info);
                        }
                        (new MailModel())
                            ->query()
                            ->insert([
                                "title"=>"店铺开店申请审核通知",
                                "content"=>"您的店铺开店申请已被管理员审核，审核结果：拒绝；拒绝原因：".$form->audit_desc."。",
                                "user_id"=> $shop_apply_info['user_id'],
                                "created_at"=>time()
                            ]);
                    }
                    //判断审核通过 [{"number": 1, "rebate": 100, "prop_id": 1}]
                    if ($form->apply_status == ShopApplyModel::STATUS_SUCCESS) {

                        $consume_gas_number = 0;
                        foreach ($consume_json as $va) {
                            if ($va['prop_id'] == PropModel::GAS_ID) {
                                $consume_gas_number += $va['number'];
                            }
                        }

                        $config_info = (new ConfigModel())
                            ->query()
                            ->get(['name', 'value'])
                            ->toArray();
                        $config_info = array_column($config_info, null, 'name');

                        //追加道具表
                        $shop_id = (new ShopModel())
                            ->query()
                            ->insertGetId([
                                "user_id" => $shop_apply_info['user_id'],
                                "apply_id" => $shop_apply_id,
                                "status" => ShopModel::STATUS_OPEN,
                                "username" => $shop_apply_info['username'],
                                "name" => $shop_apply_info['name'],
                                "logo" => $shop_apply_info['logo'],
                                "desc" => $shop_apply_info['desc'],
                                "phone" => $shop_apply_info['phone'],
                                "consume_gas_number" => $consume_gas_number,
                                "created_at" => $time,
                            ]);
                        //插入配置表
                        (new ShopSystemConfigModel())
                            ->query()
                            ->insert([
                                "user_id" => $shop_apply_info['user_id'],
                                "shop_id" => $shop_id,
                                "shop_apply_id"=>$shop_apply_id,
                                "resell_free" => $config_info['resell_free']['value'],
                                "trade_free" => $config_info['trade_free']['value'],
                                "official_free" => $config_info['official_free']['value'],
                                "trust_free" => $config_info['trust_free']['value'],
                                "bidding_free" => $config_info['bidding_free']['value'],
                                "want_free" => $config_info['want_free']['value'],
                                "draw_free" => $config_info['draw_free']['value'],
                                "series_number" => $config_info['shop_series_number']['value'],
                            ]);
                        (new UserModel())
                            ->query()
                            ->where("user_id", "=", $shop_apply_info['user_id'])
                            ->update([
                                "iden_type" => UserModel::IDEN_TYPE_SHOPPING,
                            ]);
                        (new MailModel())
                            ->query()
                            ->insert([
                                "title"=>"店铺开店申请审核通知",
                                "content"=>"您的店铺开店申请已被管理员审核，审核结果：通过。",
                                "user_id"=> $shop_apply_info['user_id'],
                                "created_at"=>time()
                            ]);
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return $form->response()->error($e->getMessage());
                }
                return $form->response()->success("审核成功!")->redirect(admin_url("shop_apply_lst"));
            });

            $form->text('user_id', "用户编号")->disable();
            $form->text('name', "店铺名字")->disable();
            $form->image('logo', "logo图")->disable();
            $form->text('username', "店主姓名")->disable();
            $form->text('phone', "店主手机号")->disable();
            $form->textarea('desc', "店铺描述")->disable();
            $form->textarea('apply_desc', "申请描述")->disable();
            $form->text('created_at', "申请时间")->customFormat(function ($paths) {
                return $paths;
            })->disable();
            $form->radio('apply_status', "审核状态")->options(ShopApplyModel::$statusMap)->required();
            $form->textarea('audit_desc', "审核拒绝原因")->help("审核拒绝原因，审核通过后将会清空");
            $form->text('apply_time', "审核时间")->customFormat(function ($paths) {
                if(!empty($paths)){
                    return date("Y-m-d H:i:s", $paths);
                }
                return "-";
            })->disable();
            (new PublicController())->public_form($form);
        });
    }

}
