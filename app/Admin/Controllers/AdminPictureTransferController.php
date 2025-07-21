<?php

namespace App\Admin\Controllers;

use App\Models\AdminPictureTransferModel;
use App\Models\PictureModel;
use App\Models\PictureUserModel;
use App\Models\UserModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Support\Facades\DB;

class AdminPictureTransferController extends BaseController
{
    protected $title = "虚假用户转移藏品";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new AdminPictureTransferModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('account', '接收账号');
            $grid->column('picture_id', '藏品ID');
            $grid->column('picture_name', '藏品名字');
            $grid->column('picture_image', '藏品图片')->image("", 100, 100);
            $grid->column('need_number', '需要转移数量');
            $grid->column('real_number', '真实转移数量');
            $grid->column('other_json', '详情');
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("picture_name", "数字藏品名字");
                $filter->like("account", "接收账号");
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
        return Form::make(new AdminPictureTransferModel(), function (Form $form) {
            $form->saving(function (Form $form) {

                //获取测试用户信息
                $user_fake_ids = (new UserModel())
                    ->query()
                    ->where("is_fake_status", "=", 1)
                    ->pluck("user_id")
                    ->toArray();

                $picture_user_ids = (new PictureUserModel())
                    ->query()
                    ->whereIn("user_id", $user_fake_ids)
                    ->where("status", "=", 10)
                    ->where("picture_id", "=", $form->picture_id)
                    ->pluck("id")
                    ->toArray();
                if (empty($picture_user_ids)) {
                    return $form->response()->error("没有可转移的藏品。");
                }

                //判断接收账号
                $user_info = (new UserModel())
                    ->query()
                    ->where("account", "=", $form->account)
                    ->first();
                if (empty($user_info)) {
                    return $form->response()->error("接收账号不存在。");
                }
                if ($user_info['status'] != 1) {
                    return $form->response()->error("接收账号状态异常。");
                }
                if ($user_info['card_status'] != 2) {
                    return $form->response()->error("接收账号没有实名。");
                }

                $picture_info = (new PictureModel())
                    ->query()
                    ->where("id", "=", $form->picture_id)
                    ->first();
                if (empty($picture_info)) {
                    return $form->response()->error("数字藏品不存在。");
                }

                DB::beginTransaction();
                try {
                    //修改数字藏品用户ID
                    (new PictureUserModel())
                        ->query()
                        ->where("id", $picture_user_ids)
                        ->update([
                            "user_id" => $user_info['user_id']
                        ]);
                    //添加记录
                    (new AdminPictureTransferModel())
                        ->query()
                        ->insert([
                            "need_number" => $form->need_number,
                            "real_number" => count($picture_user_ids),
                            "picture_id" => $form->picture_id,
                            "picture_name" => $picture_info['name'],
                            "picture_image" => $picture_info['image'],
                            "other_json" => json_encode($picture_user_ids),
                            "account" => $form->account,
                            "created_at" => time()
                        ]);
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    return $form->response()->error($e->getMessage());
                }
                return $form->response()->success('新增成功。')->redirect("/admin_picture_transfer_lst");

            });
            $form->text('account', "接收账号")->required();
            $form->select('picture_id', "数字藏品")->options("picture_lst/picture_info")->required();
            $form->number('need_number', "需要转移数量")->default(1)->required();

            (new PublicController())->public_form($form);
        });
    }

}
