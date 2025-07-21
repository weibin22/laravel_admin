<?php

namespace App\Admin\Controllers;

use App\Models\MailModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class MailController extends BaseController
{
    protected $title = "邮件";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new MailModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column("title", "标题");
            $grid->column("content", "内容");
            $grid->column("is_read", "是否已读")->display(function ($val) {
                return MailModel::$isReadMap[$val];
            });
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("title", "标题");
                $this->filter_user($filter);
            });
        });
    }

    protected function form()
    {
        return Form::make(new MailModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                $account = explode(",", $form->account);

                $new_mobile = (new UserModel())
                    ->query()
                    ->whereIn("account", $account)
                    ->pluck("user_id")
                    ->toArray();
                if(empty($new_mobile)){
                    return $form->response()->error('手机号都不存在。');
                }

                $time = time();
                $mail_info = [];
                foreach ($new_mobile as $val) {
                    $mail_info[] = [
                        "title"=>$form->title,
                        "content"=>$form->content,
                        "user_id"=>$val,
                        "created_at"=>$time
                    ];
                }
                (new MailModel())
                    ->query()
                    ->insert($mail_info);
                return $form->response()->success('发送成功。')->refresh();
            });
            $form->text('title', "标题")->required();
            $form->editor('content', "内容")->imageUrl('public_lst/upload_info')->imageDirectory("mail/content")->required();
            $form->textarea("account", "账号集合")->help("多个账号请用英文逗号隔开")->required();
            (new PublicController())->public_form($form);
        });
    }


}
