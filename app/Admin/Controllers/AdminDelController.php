<?php

namespace App\Admin\Controllers;

use App\Models\AdminDelModel;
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

class AdminDelController extends BaseController
{
    protected $title = "删除";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new AdminDelModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('account', '账号/手机号');
            $grid->column('type', '类型')->display(function ($val) {
                return AdminDelModel::$typeMap[$val];
            });

            $grid->column('number', '数量');
            $grid->column('other_type', '删除类型')->display(function ($val) {    // 自定义显示列内容
                return AdminDelModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '删除ID');
            $grid->column('other_name', '删除名字');
            $grid->column('other_json', '删除主表ID');
            $grid->column("created_at", "删除时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("account", "手机号/账号");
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
        return Form::make(new AdminDelModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                if ($form->type == AdminDelModel::TYPE_ONE) {
                    $user_info = (new UserModel())
                        ->query()
                        ->where("account", "=", $form->account)
                        ->first();
                } else {
                    $user_info = (new UserModel())
                        ->query()
                        ->where("phone", "=", $form->account)
                        ->first();
                }
                if (empty($user_info)) {
                    return $form->response()->error("用户不存在。");
                }

                if ($form->other_type == AdminDelModel::OTHER_TYPE_PICTURE) {

                    //获取用户数字藏品信息
                    $picture_user_info = (new PictureUserModel())
                        ->query()
                        ->where("user_id", "=", $user_info['user_id'])
                        ->where("status", "=", PictureUserModel::STATUS_SUCCESS)
                        ->where("picture_id", "=", $form->other_id)
                        ->limit($form->number)
                        ->get()
                        ->toArray();

                    if (empty($picture_user_info)) {
                        return $form->response()->error("用户没有藏品。");
                    }


                    $picture_user_log = [];
                    $remark = "管理员删除用户藏品，时间:" . date("Y-m-d H:i:s");
                    $time = time();
                    $picture_id = 0;
                    foreach ($picture_user_info as $val) {
                        $picture_user_log[] = [
                            "user_id" => $user_info['user_id'],
                            "picture_id" => $val['picture_id'],
                            "ids" => $val['ids'],
                            "picture_user_id" => $val['id'],
                            "source" => 26,
                            "remark" => $remark,
                            "type" => PictureUserLogModel::TYPE_DEL,
                            "version" => bcadd($val['version'], 1),
                            "created_at" => $time
                        ];
                        $picture_id = $val['picture_id'];
                    }

                    $picture_info = (new PictureModel())
                        ->query()
                        ->where("id", "=", $picture_id)
                        ->first();
                    if (empty($picture_info)) {
                        return $form->response()->error("删除藏品不存在。");
                    }
                    $picture_ids = array_keys(array_column($picture_user_info, null, "id"));

                    DB::beginTransaction();
                    try {
                        (new PictureUserModel())
                            ->query()
                            ->whereIn("id", $picture_ids)
                            ->update([
                                "status" => PictureUserModel::STATUS_FAIL,
                                'remark' => $remark
                            ]);
                        (new PictureUserLogModel())->query()->insert($picture_user_log);
                        //添加记录表
                        (new AdminDelModel())
                            ->query()
                            ->insert([
                                "user_id" => $user_info['user_id'],
                                "account" => $form->account,
                                "type" => $form->type,
                                "number" => $form->number,
                                "other_type" => $form->other_type,
                                "other_id" => $form->other_id,
                                "other_name" => $picture_info['name'],
                                "created_at" => time(),
                                "other_json" => json_encode($picture_ids)
                            ]);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }

                } elseif ($form->other_type == AdminDelModel::OTHER_TYPE_PROP) {
                    //获取用户道具数量
                    $prop_user_info = (new PropUserModel())
                        ->query()
                        ->where("user_id", "=", $user_info['user_id'])
                        ->where("prop_id", "=", $form->other_id)
                        ->first();

                    if (empty($prop_user_info)) {
                        return $form->response()->error("用户没有道具。");
                    }

                    //判断删除数量是否足够
                    if ($prop_user_info['number'] < $form->number) {
                        return $form->response()->error("用户道具不足，目标数量:" . $form->number . "，实际数量:" . $prop_user_info['number'] . "。");
                    }


                    $remark = "管理员删除用户道具，时间:" . date("Y-m-d H:i:s");
                    $time = time();

                    $prop_info = (new PropModel())
                        ->query()
                        ->where("id", "=", $form->other_id)
                        ->first();
                    if (empty($prop_info)) {
                        return $form->response()->error("删除道具不存在。");
                    }

                    DB::beginTransaction();
                    try {
                        (new PropUserModel())
                            ->query()
                            ->where("id", "=", $prop_user_info['id'])
                            ->decrement("number", $form->number);
                        (new PropUserLogModel())
                            ->query()
                            ->insert([
                                "type" => PropUserLogModel::TYPE_DEL,
                                "user_id" => $user_info['user_id'],
                                "prop_id" => $form->other_id,
                                "number" => $form->number,
                                "remark" => $remark,
                                "created_at" => $time
                            ]);
                        //添加记录表
                        (new AdminDelModel())
                            ->query()
                            ->insert([
                                "user_id" => $user_info['user_id'],
                                "account" => $form->account,
                                "type" => $form->type,
                                "number" => $form->number,
                                "other_type" => $form->other_type,
                                "other_id" => $form->other_id,
                                "other_name" => $prop_info['name'],
                                "created_at" => time(),
                                "other_json" => json_encode([])
                            ]);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }
                } elseif ($form->other_type == AdminDelModel::OTHER_TYPE_BOX) {
                    //获取用户盲盒数量
                    $box_user_info = (new BoxUserModel())
                        ->query()
                        ->where("user_id", "=", $user_info['user_id'])
                        ->where("box_id", "=", $form->other_id)
                        ->first();

                    if (empty($box_user_info)) {
                        return $form->response()->error("用户没有盲盒。");
                    }

                    //判断删除数量是否足够
                    if ($box_user_info['number'] < $form->number) {
                        return $form->response()->error("用户盲盒不足，目标数量:" . $form->number . "，实际数量:" . $box_user_info['number'] . "。");
                    }


                    $remark = "管理员删除用户盲盒，时间:" . date("Y-m-d H:i:s");
                    $time = time();

                    $box_info = (new BoxModel())
                        ->query()
                        ->where("id", "=", $form->other_id)
                        ->first();
                    if (empty($box_info)) {
                        return $form->response()->error("删除盲盒不存在。");
                    }

                    DB::beginTransaction();
                    try {
                        (new BoxUserModel())
                            ->query()
                            ->where("id", "=", $box_user_info['id'])
                            ->decrement("number", $form->number);
                        (new BoxUserLogModel())
                            ->query()
                            ->insert([
                                "type" => BoxUserLogModel::TYPE_DEL,
                                "user_id" => $user_info['user_id'],
                                "box_id" => $form->other_id,
                                "number" => $form->number,
                                "remark" => $remark,
                                "created_at" => $time
                            ]);
                        //添加记录表
                        (new AdminDelModel())
                            ->query()
                            ->insert([
                                "user_id" => $user_info['user_id'],
                                "account" => $form->account,
                                "type" => $form->type,
                                "number" => $form->number,
                                "other_type" => $form->other_type,
                                "other_id" => $form->other_id,
                                "other_name" => $box_info['name'],
                                "created_at" => time(),
                                "other_json" => json_encode([])
                            ]);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }
                } else {
                    return $form->response()->error("删除类型不存在。");
                }


                return $form->response()->success('删除成功。')->redirect("/admin_del_lst");
            });
            $form->select('other_type', "类型")->options(AdminDelModel::$otherTypeMap)->load("other_id", "public_lst/good_other_info")->required();
            $form->select("other_id", "信息")->required();
            $form->radio('type', "类型")->options(AdminDelModel::$typeMap)->default(AdminDelModel::TYPE_ONE)->required();
            $form->text('account', "删除账户/手机号")->required();
            $form->number('number', "删除数量")->default(0)->required();


            $form->hidden('other_name');
            $form->hidden('created_at');
            $form->hidden('user_id');
            $form->hidden('other_name');

            (new PublicController())->public_form($form);
        });
    }

}
