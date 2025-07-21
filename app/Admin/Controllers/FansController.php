<?php

namespace App\Admin\Controllers;

use App\Models\FansModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;


class FansController extends BaseController
{
    protected $title = "粉丝";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $shop_lst = $public_service->shop_info();
        return Grid::make(new FansModel(), function (Grid $grid)use ($shop_lst) {
            $grid->column('id', 'ID');
            $grid->column('shop_id', '店铺信息')->display(function ($val)use ($shop_lst) {    // 自定义显示列内容
                if (!empty($val)) {
                    return $shop_lst[$val]['text'];
                }
                return "";
            });
            $grid->column('user_id', '用户信息')->display(function ($val){
                if (!empty($val)) {
                    return (new PublicService())->get_user_info($val);
                }
                return "";
            });
            $grid->column('from_user_id', '来自谁关注用户')->display(function ($val){
                if (!empty($val)) {
                    return (new PublicService())->get_user_info($val);
                }
                return "";
            });
            $grid->column('type', '类型')->display(function ($val) {
                return FansModel::$typeMap[$val];
            });
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("type", "类型")->select(FansModel::$typeMap);
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $this->filter_user($filter);
                $filter->where("form_user_mobile",function($query){
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("phone","=",$mobile)
                        ->value("user_id");
                    $query->where('from_user_id', '=', $user_id);
                },'来自谁关注用户');
            });
        });
    }
}
