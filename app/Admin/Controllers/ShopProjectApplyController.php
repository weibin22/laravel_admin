<?php

namespace App\Admin\Controllers;

use App\Models\BoxModel;
use App\Models\MailModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use App\Models\PropUserLogModel;
use App\Models\PropUserModel;
use App\Models\SeriesModel;
use App\Models\ShopModel;
use App\Models\ShopProjectApplyModel;
use App\Models\ShopProjectModel;
use App\Services\CurlClass;
use App\Services\PublicService;
use App\Services\UrlsClass;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ShopProjectApplyController extends BaseController
{
    protected $title = "项目审核";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        //查询全部系列
        $series_info = (new SeriesModel())
            ->query()
            ->get(['id', 'name'])
            ->toArray();
        $series_info = array_column($series_info, null, 'id');
        $public_service = new PublicService();
        $shop_info = $public_service->shop_info();
        return Grid::make(new ShopProjectApplyModel(), function (Grid $grid) use ($shop_info, $series_info, $public_service) {
            $grid->column('id', 'ID');
            $grid->column("user_id", "用户信息")->display(function ($val) use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_info) {
                if (!empty($shop_info[$val])) {
                    return $shop_info[$val]['text'];
                }
                return "-";
            });
            $grid->column('name', '项目名称');
            $grid->column('image', '项目图片')->image("", 100, 100);
            $grid->column('number', '铸造数量');
            $grid->column('series_id', '系列')->display(function ($val) use ($series_info) {
                if (!empty($series_info[$val])) {
                    return $series_info[$val]['name'];
                }
                return "-";
            });
            $grid->column('activity_status', '是否活动专属图')->display(function ($val) {
                if ($val == ShopProjectApplyModel::ACTIVITY_STATUS_YES) {
                    return "<strong style='color:red'>" . ShopProjectApplyModel::$activityStatusMap[$val] . "</strong>";
                }
                return ShopProjectApplyModel::$activityStatusMap[$val];
            });
            $grid->column('apply_status', '审核状态')->display(function ($val) {
                if ($this->apply_status == ShopProjectApplyModel::STATUS_UNAUDITED) {
                    return "<strong style='color:red'>" . ShopProjectApplyModel::$statusMap[$val] . "</strong>";
                } elseif ($this->apply_status == ShopProjectApplyModel::STATUS_FAIL) {
                    return "<strong style='color:blue'>" . ShopProjectApplyModel::$statusMap[$val] . "</strong>";
                } else {
                    return ShopProjectApplyModel::$statusMap[$val];
                }
            });
            $grid->column('apply_time', '审核时间')->display(function ($val) {
                if (!empty($val)) {
                    return date("Y-m-d H:i:s", $val);
                }
                return $val;
            });
            $grid->column('apply_desc', '审核拒绝原因');

            $grid->column('v1', '消耗信息')->expand(function ($val) {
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
            $grid->column('created_at', '申请时间');
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(5);

            $grid->actions(function (Grid\Displayers\Actions $actions) {
                if ($this->apply_status != ShopProjectApplyModel::STATUS_UNAUDITED) {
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
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $filter->like("name", "项目名称");
                $filter->equal("apply_status", "状态")->select(ShopProjectApplyModel::$statusMap);
                $filter->equal("activity_status", "是否活动专属图")->select(ShopProjectApplyModel::$activityStatusMap);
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
        return Form::make(new ShopProjectApplyModel(), function (Form $form) {

            $form->saving(function (Form $form) {
                $shop_project_apply_id = $form->getKey();
                //判断审核状态是否是待审核
                $shop_project_apply_info = (new ShopProjectApplyModel())
                    ->query()
                    ->where("id", "=", $shop_project_apply_id)
                    ->first();
                if (empty($shop_project_apply_info)) {
                    return $form->response()->error("数据不存在!");
                }
                //判断状态
                if ($shop_project_apply_info['apply_status'] != ShopProjectApplyModel::STATUS_UNAUDITED) {
                    return $form->response()->error("审核状态不正确!");
                }

                if ($form->apply_status == ShopProjectApplyModel::STATUS_UNAUDITED) {
                    return $form->response()->error("审核选择审核状态!");
                }
                $consume_json = json_decode($shop_project_apply_info['consume_json'], true);
                $time = time();

                DB::beginTransaction();
                try {
                    //修改审核表
                    (new ShopProjectApplyModel())
                        ->query()
                        ->where("id", "=", $shop_project_apply_id)
                        ->update([
                            "apply_status" => $form->apply_status,
                            "apply_desc" => $form->apply_desc,
                            "apply_time" => $time,
                        ]);

                    //审核通过
                    if ($form->apply_status == ShopProjectApplyModel::STATUS_SUCCESS) {

                        if ($shop_project_apply_info['number'] < $form->official_stock) {
                            return $form->response()->error("质押数量不能大于铸造数量。");
                        }

                        $stock = bcsub($shop_project_apply_info['number'], $form->official_stock, 0);

                        //初始化项目表信息
                        $shop_preject_info = [
                            "shop_id" => $shop_project_apply_info['shop_id'],
                            "user_id" => $shop_project_apply_info['user_id'],
                            "image" => $shop_project_apply_info['image'],
                            "name" => $shop_project_apply_info['name'],
                            "number" => $shop_project_apply_info['number'],
                            "stock" => $stock,
                            "official_stock" => $form->official_stock,
                            "series_id" => $shop_project_apply_info['series_id'],
                            "remark" => $shop_project_apply_info['remark'],
                            "created_at" => $time,
                            "project_apply_id" => $shop_project_apply_info['id'],
                            "activity_status" => $shop_project_apply_info['activity_status'],
                            "box_id" => $form->box_id,
                        ];
                        //判断是否活动专属图，活动专属图则直接审核通过
                        if ($shop_project_apply_info['activity_status'] == ShopProjectApplyModel::ACTIVITY_STATUS_YES) {
                            $shop_preject_info['status'] = ShopProjectModel::STATUS_SUCCESS;
                        } else {
                            $shop_preject_info['status'] = ShopProjectModel::STATUS_UNAUDITED;
                        }
                        //插入店铺项目表
                        $shop_priceject_id = (new ShopProjectModel())
                            ->query()
                            ->insertGetId($shop_preject_info);
                        //判断不是盲盒
                        if (!$form->box_id) {
                            //插入数字藏品表
                            $picture_id = (new PictureModel())
                                ->query()
                                ->insertGetId([
                                    "image" => $shop_project_apply_info['image'],
                                    "name" => $shop_project_apply_info['name'],
                                    "series_id" => $shop_project_apply_info['series_id'],
                                    "number" => $shop_project_apply_info['number'],
                                    "story" => $shop_project_apply_info['remark'],
                                    "created_at" => $time,
                                    "iden_type" => PictureModel::IDEN_TYPE_SHOPPING,
                                    "shop_id" => $shop_project_apply_info['shop_id'],
                                    "user_id" => $shop_project_apply_info['user_id'],
                                    "shop_project_id" => $shop_priceject_id,
                                    "label" => ',3,',
                                    "is_bianhao_status" => PictureModel::IS_BIANHAO_STATUS_YES
                                ]);

                            //给店铺新增商品数据
                            (new ShopModel())
                                ->query()
                                ->where("id", "=", $shop_project_apply_info['shop_id'])
                                ->increment("picture_number");
                        }

                        (new MailModel())
                            ->query()
                            ->insert([
                                "title" => "店铺项目申请审核通知",
                                "content" => "您的店铺项目申请已被管理员审核，审核结果：通过。",
                                "user_id" => $shop_project_apply_info['user_id'],
                                "created_at" => time()
                            ]);
                    }

                    //判断是否有消耗
                    if (!empty($consume_json) && $form->apply_status == ShopProjectApplyModel::STATUS_FAIL) {
                        //记录道具消耗日志
                        $prop_user_log_info = [];
                        //回退gas数量
                        $gas_number = 0;
                        //[{"number": "1000.00", "rebate": "100", "prop_id": 1}]
                        //回退道具
                        foreach ($consume_json as $value) {
                            $number = bcmul($value['number'], bcdiv($value['rebate'], 100, 2), 2);
                            if ($value['prop_id'] == PropModel::GAS_ID) {
                                $gas_number += $number;
                            }
                            (new PropUserModel())
                                ->query()
                                ->where("user_id", "=", $shop_project_apply_info['user_id'])
                                ->where("prop_id", "=", $value['prop_id'])
                                ->increment("number", $number);

                            $prop_user_log_info[] = [
                                "type" => PropUserLogModel::TYPE_ADD,
                                "user_id" => $shop_project_apply_info['user_id'],
                                "prop_id" => $value['prop_id'],
                                "remark" => "店铺项目申请审核拒绝,回退道具",
                                "created_at" => $time,
                                "number" => $number,
                                "is_shop" => PropUserLogModel::IS_SHOP_YES
                            ];
                        }

                        //扣除消耗
                        if ($gas_number > 0) {
                            (new ShopModel())
                                ->query()
                                ->where("id", "=", $shop_project_apply_info['shop_id'])
                                ->decrement("consume_gas_number", $gas_number);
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
                                "title" => "店铺项目申请审核通知",
                                "content" => "您的店铺项目申请已被管理员审核，审核结果：拒绝。拒绝原因：" . $form->apply_desc . "。",
                                "user_id" => $shop_project_apply_info['user_id'],
                                "created_at" => time()
                            ]);
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return $form->response()->error($e->getMessage());
                }

                //重置编号
                if ($form->apply_status == ShopProjectApplyModel::STATUS_SUCCESS) {
                    //不是盲盒就要初始化藏品编号
                    if (!$form->box_id) {
                        $url = UrlsClass::$admin_refresh_handle;
                        (new CurlClass())->curl($url, [
                            "id" => $picture_id,
                            "pwd" => "aCLeDC2i9pXv9p",
                            "type" => 'picture',
                            "tiaoshi" => 'ys9qww8h'
                        ]);
                    }
                    if ($shop_project_apply_info['activity_status'] == ShopProjectApplyModel::ACTIVITY_STATUS_NO) {
                        $url = UrlsClass::$admin_refresh_handle;
                        (new CurlClass())->curl($url, [
                            "id" => $shop_priceject_id,
                            "pwd" => "aCLeDC2i9pXv9p",
                            "type" => 'project_order',
                            "tiaoshi" => 'ys9qww8h'
                        ]);
                    }
                }

                return $form->response()->success("审核成功!")->redirect(admin_url("shop_project_apply_lst"));
            });

            $form->text('shop_id', "店铺ID")->disable();
            $form->text('user_id', "用户ID")->disable();
            $form->text('name', "项目名字")->disable();
            $form->image('image', "项目图片")->disable();
            $form->text('number', "铸造数量")->disable();
            $form->editor('remark', "项目描述")->disable();
            $form->radio('activity_status', "是否活动专属图")->options(ShopProjectApplyModel::$activityStatusMap)->disable();
            $form->radio('apply_status', "审核状态")->options(ShopProjectApplyModel::$statusMap);
            //盲盒选项
            $form->select('box_id', "盲盒")->options(BoxModel::pluck('name', 'id'));
            $form->textarea('apply_desc', "审核拒绝原因")->help("审核不通过时填写");
            $form->text('apply_time', "审核时间")->customFormat(function ($paths) {
                if (!empty($paths)) {
                    return date("Y-m-d H:i:s", $paths);
                }
                return "-";
            })->disable();
            $form->number('official_stock', "官方质押数量")->min(0)->default(0)->required()->help("官方质押数量（官方做活动使用/小程序领取）");

            (new PublicController())->public_form($form);
        });
    }
}
