<?php

namespace App\Admin\Controllers;

use App\Models\AdminTransferModel;
use App\Models\BoxModel;
use App\Models\BoxUserLogModel;
use App\Models\BoxUserModel;
use App\Models\PictureModel;
use App\Models\PictureUserLogModel;
use App\Models\PictureUserModel;
use App\Models\PropModel;
use App\Models\PropUserLogModel;
use App\Models\PropUserModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Support\Facades\DB;

class AdminTransferController extends BaseController
{
    protected $title = "转移";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new AdminTransferModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('source_user_id', '来源用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('source_account', '来源账号/手机号');
            $grid->column('source_type', '来源类型')->display(function ($val) {
                return AdminTransferModel::$sourceTypeMap[$val];
            });
            $grid->column('number', '转移数量');
            $grid->column('accept_user_id', '接收用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('accept_account', '接收账号/手机号');
            $grid->column('accept_type', '接收类型')->display(function ($val) {
                return AdminTransferModel::$acceptTypeMap[$val];
            });

            $grid->column('other_type', '转移类型')->display(function ($val) {    // 自定义显示列内容
                return AdminTransferModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '转移ID');
            $grid->column('other_name', '转移名字');
            $grid->column('other_json', '转移主表ID');
            $grid->column("created_at", "转移时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("source_account", "来源手机号/账号");
                $filter->equal("accept_account", "接收手机号/账号");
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
        return Form::make(new AdminTransferModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                //查询来源用户信息
                if ($form->source_type == AdminTransferModel::SOURCE_TYPE_ONE) {
                    $source_user_info = (new UserModel())
                        ->query()
                        ->where("account", "=", $form->source_account)
                        ->first();
                } else {
                    $source_user_info = (new UserModel())
                        ->query()
                        ->where("phone", "=", $form->source_account)
                        ->first();
                }
                if (empty($source_user_info) || $source_user_info['status'] != UserModel::STATUS_ONE || $source_user_info['card_status'] != UserModel::CARD_STATUS_TWO) {
                    return $form->response()->error("来源用户账号有误。");
                }

                //查询接收用户信息
                if ($form->accept_type == AdminTransferModel::ACCEPT_TYPE_ONE) {
                    $accept_user_info = (new UserModel())
                        ->query()
                        ->where("account", "=", $form->accept_account)
                        ->first();
                } else {
                    $accept_user_info = (new UserModel())
                        ->query()
                        ->where("phone", "=", $form->accept_account)
                        ->first();
                }
                if (empty($accept_user_info) || $accept_user_info['status'] != UserModel::STATUS_ONE || $accept_user_info['card_status'] != UserModel::CARD_STATUS_TWO) {
                    return $form->response()->error("接收用户账号有误。");
                }


                if ($form->other_type == AdminTransferModel::OTHER_TYPE_PICTURE) {

                    //获取用户数字藏品信息
                    $picture_user_info = (new PictureUserModel())
                        ->query()
                        ->where("user_id", "=", $source_user_info['user_id'])
                        ->where("status", "=", PictureUserModel::STATUS_SUCCESS)
                        ->where("picture_id", "=", $form->other_id)
                        ->inRandomOrder()
                        ->limit($form->number)
                        ->get()
                        ->toArray();

                    if (empty($picture_user_info)) {
                        return $form->response()->error("转移用户没有藏品。");
                    }
                    //判断数量是否足够
                    if (count($picture_user_info) < $form->number) {
                        return $form->response()->error("来源用户藏品不足，目标数量:" . $form->number . "，实际数量:" . count($picture_user_info) . "。");
                    }

                    $remark = "管理员转移用户藏品，时间:" . date("Y-m-d H:i:s");
                    $time = time();

                    $picture_user_log = [];
                    $picture_user_ids = [];
                    $picture_id = "";
                    //循环数字藏品信息
                    foreach ($picture_user_info as $val) {
                        $picture_user_log[] = [
                            "user_id" => $val['user_id'],
                            "picture_id" => $val['picture_id'],
                            "ids" => $val['ids'],
                            "picture_user_id" => $val['id'],
                            "source" => AdminTransferModel::SOURCE_TYPE_OFFICIAL_TRANSFER,
                            "remark" => $remark,
                            "type" => PictureUserLogModel::TYPE_DEL,
                            "version" => bcadd($val['version'], 1),
                            "created_at" => $time
                        ];
                        $picture_user_log[] = [
                            "user_id" => $accept_user_info['user_id'],
                            "picture_id" => $val['picture_id'],
                            "ids" => $val['ids'],
                            "picture_user_id" => $val['id'],
                            "source" => AdminTransferModel::SOURCE_TYPE_OFFICIAL_TRANSFER,
                            "remark" => $remark,
                            "type" => PictureUserLogModel::TYPE_ADD,
                            "version" => 0,
                            "created_at" => $time
                        ];
                        $picture_id = $val['picture_id'];
                        $picture_user_ids[] = $val['id'];
                    }

                    $picture_info = (new PictureModel())
                        ->query()
                        ->where("id", "=", $picture_id)
                        ->first();
                    if (empty($picture_info)) {
                        return $form->response()->error("转移藏品不存在。");
                    }

                    DB::beginTransaction();
                    try {
                        (new PictureUserModel())
                            ->query()
                            ->whereIn("id", $picture_user_ids)
                            ->update([
                                "user_id" => $accept_user_info['user_id'],
                                'remark' => $remark
                            ]);
                        (new PictureUserLogModel())
                            ->query()
                            ->insert($picture_user_log);
                        //添加记录表
                        (new AdminTransferModel())
                            ->query()
                            ->insert([
                                "source_user_id" => $source_user_info['user_id'],
                                "source_account" => $form->source_account,
                                "source_type" => $form->source_type,
                                "accept_user_id" => $accept_user_info['user_id'],
                                "accept_account" => $form->accept_account,
                                "accept_type" => $form->accept_type,
                                "number" => $form->number,
                                "other_type" => $form->other_type,
                                "other_id" => $form->other_id,
                                "other_name" => $picture_info['name'],
                                "created_at" => time(),
                                "other_json" => json_encode($picture_user_ids)
                            ]);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }

                } elseif ($form->other_type == AdminTransferModel::OTHER_TYPE_PROP) {
                    //获取转移者道具数量
                    $source_prop_user_info = (new PropUserModel())
                        ->query()
                        ->where("user_id", "=", $source_user_info['user_id'])
                        ->where("prop_id", "=", $form->other_id)
                        ->first();

                    if (empty($source_prop_user_info)) {
                        return $form->response()->error("转移者用户没有道具。");
                    }

                    //判断转移数量是否足够
                    if ($source_prop_user_info['number'] < $form->number) {
                        return $form->response()->error("转移者用户道具不足，目标数量:" . $form->number . "，实际数量:" . $source_prop_user_info['number'] . "。");
                    }

                    $remark = "管理员转移用户道具，时间:" . date("Y-m-d H:i:s");
                    $time = time();
                    $prop_info = (new PropModel())
                        ->query()
                        ->where("id", "=", $form->other_id)
                        ->first();
                    if (empty($prop_info)) {
                        return $form->response()->error("转移道具不存在。");
                    }
                    //判断接收者是否持有该道具
                    $accept_prop_user_info = (new PropUserModel())
                        ->query()
                        ->where("user_id", "=", $accept_user_info['user_id'])
                        ->where("prop_id", "=", $form->other_id)
                        ->first();
                    $prop_user_log_info = [
                        [
                            "type" => PropUserLogModel::TYPE_DEL,
                            "user_id" => $source_user_info['user_id'],
                            "prop_id" => $form->other_id,
                            "number" => $form->number,
                            "remark" => $remark,
                            "created_at" => $time
                        ],
                        [
                            "type" => PropUserLogModel::TYPE_ADD,
                            "user_id" => $accept_user_info['user_id'],
                            "prop_id" => $form->other_id,
                            "number" => $form->number,
                            "remark" => $remark,
                            "created_at" => $time
                        ]
                    ];
                    DB::beginTransaction();
                    try {
                        //删除转移者道具
                        (new PropUserModel())
                            ->query()
                            ->where("id", "=", $source_prop_user_info['id'])
                            ->decrement("number", $form->number);
                        //添加日志
                        (new PropUserLogModel())
                            ->query()
                            ->insert($prop_user_log_info);
                        //添加接收者道具
                        if (!empty($accept_prop_user_info)) {
                            (new PropUserModel())
                                ->query()
                                ->where("id","=",$accept_prop_user_info['id'])
                                ->increment("number", $form->number);
                        } else {
                            (new PropUserModel())
                                ->query()
                                ->insert([
                                    "user_id" => $accept_user_info['user_id'],
                                    "prop_id" => $form->other_id,
                                    "number" => $form->number
                                ]);
                        }
                        //添加记录表
                        (new AdminTransferModel())
                            ->query()
                            ->insert([
                                "source_user_id" => $source_user_info['user_id'],
                                "source_account"=>$form->source_account,
                                "source_type" => $form->source_type,
                                "number" => $form->number,
                                "other_type" => $form->other_type,
                                "other_id" => $form->other_id,
                                "other_name" => $prop_info['name'],
                                "other_json" => json_encode([]),
                                "created_at"=>$time,
                                "accept_user_id" => $accept_user_info['user_id'],
                                "accept_account"=> $form->accept_account,
                                "accept_type" => $form->accept_type
                            ]);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }
                } elseif ($form->other_type == AdminTransferModel::OTHER_TYPE_BOX) {
                    //获取转移者盲盒数量
                    $source_box_user_info = (new BoxUserModel())
                        ->query()
                        ->where("user_id", "=", $source_user_info['user_id'])
                        ->where("box_id", "=", $form->other_id)
                        ->first();

                    if (empty($source_box_user_info)) {
                        return $form->response()->error("转移者用户没有盲盒。");
                    }
                    //判断转移数量是否足够
                    if ($source_box_user_info['number'] < $form->number) {
                        return $form->response()->error("转移者用户盲盒不足，目标数量:" . $form->number . "，实际数量:" . $source_box_user_info['number'] . "。");
                    }

                    $remark = "管理员转移用户盲盒，时间:" . date("Y-m-d H:i:s");
                    $time = time();
                    $box_info = (new BoxModel())
                        ->query()
                        ->where("id", "=", $form->other_id)
                        ->first();
                    if (empty($box_info)) {
                        return $form->response()->error("转移盲盒不存在。");
                    }
                    //判断接收者是否持有该盲盒
                    $accept_box_user_info = (new BoxUserModel())
                        ->query()
                        ->where("user_id", "=", $accept_user_info['user_id'])
                        ->where("box_id", "=", $form->other_id)
                        ->first();
                    $box_user_log_info = [
                        [
                            "type" => BoxUserLogModel::TYPE_DEL,
                            "user_id" => $source_user_info['user_id'],
                            "prop_id" => $form->other_id,
                            "number" => $form->number,
                            "remark" => $remark,
                            "created_at" => $time
                        ],
                        [
                            "type" => BoxUserLogModel::TYPE_ADD,
                            "user_id" => $accept_user_info['user_id'],
                            "prop_id" => $form->other_id,
                            "number" => $form->number,
                            "remark" => $remark,
                            "created_at" => $time
                        ]
                    ];
                    DB::beginTransaction();
                    try {
                        //删除转移者盲盒
                        (new BoxUserModel())
                            ->query()
                            ->where("id", "=", $source_box_user_info['id'])
                            ->decrement("number", $form->number);
                        //添加日志
                        (new BoxUserLogModel())
                            ->query()
                            ->insert($box_user_log_info);
                        //添加接收者盲盒
                        if (!empty($accept_box_user_info)) {
                            (new BoxUserModel())
                                ->query()
                                ->where("id","=",$source_box_user_info['id'])
                                ->increment("number", $form->number);
                        } else {
                            (new BoxUserModel())
                                ->query()
                                ->insert([
                                    "user_id" => $accept_user_info['user_id'],
                                    "box_id" => $form->other_id,
                                    "number" => $form->number
                                ]);
                        }
                        //添加记录表
                        (new AdminTransferModel())
                            ->query()
                            ->insert([
                                "source_user_id" => $source_user_info['user_id'],
                                "source_account"=>$form->source_account,
                                "source_type" => $form->source_type,
                                "number" => $form->number,
                                "other_type" => $form->other_type,
                                "other_id" => $form->other_id,
                                "other_name" => $box_info['name'],
                                "other_json" => json_encode([]),
                                "created_at"=>$time,
                                "accept_user_id" => $accept_user_info['user_id'],
                                "accept_account"=> $form->accept_account,
                                "accept_type" => $form->accept_type
                            ]);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }
                } else {
                    return $form->response()->error("转移类型不存在。");
                }

                return $form->response()->success('转移成功。')->redirect("/admin_transfer_lst");
            });
            $form->select('other_type', "转移类型")->options(AdminTransferModel::$otherTypeMap)->load("other_id", "public_lst/good_other_info")->required();
            $form->select("other_id", "转移信息")->required();
            $form->number('number', "转移数量")->default(0)->required();

            $form->radio('source_type', "来源类型")->options(AdminTransferModel::$sourceTypeMap)->default(AdminTransferModel::SOURCE_TYPE_ONE)->required();
            $form->text('source_account', "来源账户/手机号")->required();
            $form->radio('accept_type', "接收类型")->options(AdminTransferModel::$acceptTypeMap)->default(AdminTransferModel::ACCEPT_TYPE_ONE)->required();
            $form->text('accept_account', "接收账户/手机号")->required();
            (new PublicController())->public_form($form);
        });
    }

}
