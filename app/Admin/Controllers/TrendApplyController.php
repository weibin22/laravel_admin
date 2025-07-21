<?php

namespace App\Admin\Controllers;

use App\Models\TrendModel;
use App\Services\PublicService;
use App\Services\UrlsClass;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TrendApplyController extends BaseController
{
    protected $title = "动态审核";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        //{"trend": "/index/header/20250513/4bf7a729184ddda9a37344a6361bb052_1743924851450.png,/index/header/20250513/caee8d6dc1541fae9c759ce071dfb3b8_ba43ec24-26fe-48ae-877a-b635dd106cd3.png", "picture": "/admin/6822eafa7587b.jpg", "other_info": {"other_id": 2, "other_name": "月之幽梦", "other_image": "/admin/6822eafa7587b.jpg"}}
       $public_service = new PublicService();
       $shop_lst = $public_service->shop_info();
        return Grid::make(new TrendModel(), function (Grid $grid) use ($shop_lst,$public_service) {
            $grid->column('id', 'ID');
            $grid->column('other_type', '类型')->display(function ($val) {
                return TrendModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '关联ID');
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_lst) {
                if (!empty($shop_lst[$val])) {
                    return $shop_lst[$val]['text'];
                }
                return "";
            });
            $grid->column("user_id", "用户信息")->display(function ($val)use ($public_service) {
                return $public_service->get_user_info($val);
            });

            $grid->column("v2", "动态信息")->expand(function () {
                $data[] = [$this->title, $this->content];
                return new Table(['标题','内容'], $data);
            });
            $grid->column("v3", "图片信息")->expand(function () {
                $url_image = UrlsClass::BASE_URL_IMAGE;
                $info = json_decode($this->image_json, true);

                //动态图片
                $trend_image = "";
                if(!empty($info['trend'])){
                    $trend_info = explode(",",$info['trend']);
                    foreach($trend_info as $v){
                        $trend_image .= "<img src='$url_image.".$v."' width='50px' height='50px'>";
                    }
                }

                //数字藏品图片
                $picture_image = "";
                if(!empty($info['picture'])){
                    $picture_image = "<img src='$url_image.".$info['picture']."' width='100px' height='100px'>";
                }
                //项目图片
                $project_image = "";
                if(!empty($info['project'])){
                    $project_image = "<img src='$url_image.".$info['project']."' width='100px' height='100px'>";
                }
                $other_id = "";
                $other_name = "";
                $other_image = "";
                if(!empty($info['other_info'])){
                    if(!empty($info['other_info']['other_id'])){
                        $other_id = $info['other_info']['other_id'];
                    }
                    if(!empty($info['other_info']['other_name'])){
                        $other_name = $info['other_info']['other_name'];
                    }
                    if(!empty($info['other_info']['other_image'])){
                        $other_image = "<img src='$url_image.".$info['other_info']['other_image']."' width='100px' height='100px'>";
                    }
                }

                $data[] = [
                    $trend_image,
                    $picture_image,
                    $project_image,
                    $other_id,
                    $other_name,
                    $other_image,
                ];
                return new Table(['动态图片','数字藏品图片','项目图片','关联ID','关联名字','关联图片'], $data);
            });

            $grid->column('apply_status', '审核状态')->display(function ($val) {
                if($val == TrendModel::STATUS_UNAUDITED){
                    return "<strong style='color:red'>".TrendModel::$statusMap[$val]."</strong>";
                }elseif($val == TrendModel::STATUS_SUCCESS){
                    return "<strong style='color:blue'>".TrendModel::$statusMap[$val]."</strong>";
                }else{
                    return TrendModel::$statusMap[$val];
                }

            });
            $grid->column('fail_remark', '审核失败原因');
            $grid->column('apply_time', '审核时间')->display(function ($val) {
                if(!empty($val)){
                    return date("Y-m-d H:i:s",$val);
                }
                return $val;
            });
            $grid->column('hot_rank', '热度值');

            $grid->column("like_number", "点赞数量");
            $grid->column("comment_number", "评论数量");
            $grid->column("browse_number", "浏览量");
            //$grid->column("is_freeze", "是否强制冻结")->radio(TrendModel::$isFreezeMap);

            $grid->column("created_at", "创建时间");
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->whereIn("apply_status",[TrendModel::STATUS_UNAUDITED])->paginate(5);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableDeleteButton();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("title", "标题");
                $filter->equal("other_type", "类型")->select(TrendModel::$otherTypeMap);
                $filter->equal("shop_id", "店铺信息")->select("shopping_lst/all_info");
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
        return Form::make(new TrendModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                    $trend_id = $form->getKey();
                    //判断审核状态是否是待审核
                    $trend_info = (new TrendModel())
                        ->query()
                        ->where("id", "=", $trend_id)
                        ->first();
                    if (empty($trend_info)) {
                        return $form->response()->error("数据不存在!");
                    }

                    //判断状态
                    if ($trend_info['apply_status'] != TrendModel::STATUS_UNAUDITED) {
                        return $form->response()->error("审核状态不正确!");
                    }

                    if ($form->apply_status == TrendModel::STATUS_UNAUDITED) {
                        return $form->response()->error("审核选择审核状态!");
                    }

                    $time = time();

                    DB::beginTransaction();
                    try {
                        //修改审核表
                        (new TrendModel())
                            ->query()
                            ->where("id", "=", $trend_id)
                            ->update([
                                "apply_status" => $form->apply_status,
                                "fail_remark" => $form->fail_remark,
                                "apply_time" => $time
                            ]);

                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }
                    return $form->response()->success("审核成功!")->redirect(admin_url("trend_apply_lst"));


            });
            $form->text('title', "标题")->disable();
            $form->editor('content', "正文")->disable();

            $form->select('apply_status', "审核状态")->options(TrendModel::$statusMap)->required();
            $form->textarea('fail_remark', "审核拒绝原因")->help("审核不通过时填写");


            (new PublicController())->public_form($form);
        });
    }

}
