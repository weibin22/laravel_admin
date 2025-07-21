<?php

namespace App\Admin\Controllers;

use App\Models\PropUserLogModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class PropUserLogController extends BaseController
{
    protected $title = "用户道具日志";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $prop_info = $public_service->prop_info();
        return Grid::make(new PropUserLogModel(), function (Grid $grid)use ($prop_info){
            $grid->column('id', 'ID');

            $grid->column('user_id', '用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });

            $grid->column("prop_id","道具信息")->display(function($val)use ($prop_info){
                return $prop_info[$val]['text'];
            });
            $grid->column('type', '类型')->display(function($value){
                if($value == PropUserLogModel::TYPE_ADD){
                    return "<strong style='color:red;'>".PropUserLogModel::$typeMap[$value]."</strong>";
                }else{
                    return "<strong style='color:blue;'>".PropUserLogModel::$typeMap[$value]."</strong>";
                }

            });
            $grid->column("number","操作数量");
            $grid->column("remark","描述");
            $grid->column("is_shop","是否是商家")->display(function($value){
                return PropUserLogModel::$isShopMap[$value];
            });

            $grid->column("created_at","创建时间");

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("type","类型")->select(PropUserLogModel::$typeMap);
                $filter->equal("prop_id","道具")->select("prop_lst/all_info");
                $this->filter_user($filter);
            });
        });
    }



}
