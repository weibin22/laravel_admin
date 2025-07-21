<?php

namespace App\Admin\Controllers;

use App\Models\LotteryUserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class LotteryUserController extends BaseController
{
    protected $title = "日志记录";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();

        $shop_info = $public_service->shop_info();
        $picture_info = $public_service->picture_info();
        $prop_info = $public_service->prop_info();
        $box_info = $public_service->box_info();
        $pfp_info = $public_service->pfp_info();
        return Grid::make(new LotteryUserModel(), function (Grid $grid) use ($shop_info, $picture_info, $prop_info, $box_info, $pfp_info) {
            $grid->column('id', 'ID');
            /*$grid->column('other_type', '类型')->display(function ($val) {
                return LotteryUserModel::$otherTypeMap[$val];
            });

            $grid->column('other_id', '商品信息')->display(function ($val) use ($picture_info, $prop_info, $box_info, $pfp_info) {
                if ($this->other_type == LotteryUserModel::OTHER_TYPE_PICTURE) {
                    return $picture_info[$val]['text'];
                } elseif ($this->other_type == LotteryUserModel::OTHER_TYPE_PROP) {
                    return $prop_info[$val]['text'];
                } elseif ($this->other_type == LotteryUserModel::OTHER_TYPE_BOX) {
                    return $box_info[$val]['text'];
                } elseif ($this->other_type == LotteryUserModel::OTHER_TYPE_PFP) {
                    return $pfp_info[$val]['text'];
                } else {
                    return "-";
                }
            });
            $grid->column("other_number", "奖品数量");
            $grid->column("name", "奖品名字");
            $grid->column("image", "奖品图片")->image("", 100, 100);*/


            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column("lottery_id", "抽奖表ID");
            $grid->column("shop_id", "店铺信息")->display(function ($val) use ($shop_info) {
                if (!empty($val)) {
                    return $shop_info[$val] ? $shop_info[$val]['text'] : "";
                }
                return "";
            });
            $grid->column("consume_json", "消耗json");
            $grid->column("consume_json_md", "消耗md5");
            $grid->column("gain_json", "获取json");
            $grid->column("gain_json_md5", "获取md5");
            $grid->column('created_at', '创建时间');
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(10);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("lottery_id", "抽奖表ID");
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $this->filter_user($filter);
            });
        });
    }


}
