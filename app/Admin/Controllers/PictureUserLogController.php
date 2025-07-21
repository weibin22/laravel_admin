<?php

namespace App\Admin\Controllers;

use App\Models\PictureUserLogModel;
use App\Models\PictureUserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class PictureUserLogController extends BaseController
{
    protected $title = "用户数字藏品日志";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        return Grid::make(new PictureUserLogModel(), function (Grid $grid)use ($picture_info){
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column("picture_id","数字藏品信息")->display(function($val)use ($picture_info){
                return $picture_info[$val]['text'];
            });
            $grid->column("picture_user_id","用户数字藏品ID");
            $grid->column("source","来源")->display(function($val){
                return PictureUserLogModel::$sourceTypeMap[$val];
            });
            $grid->column("type","类型")->display(function($val){
                return PictureUserLogModel::$typeMap[$val];
            });
            $grid->column("version","版本号");
            $grid->column("remark","描述");
            $grid->column("created_at","获取时间");
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(5);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("type","类型")->select(PictureUserLogModel::$typeMap);
                $filter->equal("source","来源")->select(PictureUserLogModel::$sourceTypeMap);
                $filter->equal("nft_del_status","销毁状态")->select(PictureUserModel::$nftDelStatusMap);
                $filter->equal("picture_id","数字藏品")->select("picture_lst/picture_info");
                $filter->equal("picture_user_id","用户数字藏品ID");
                $filter->like("remark","描述");
                $this->filter_user($filter);
            });
        });
    }



}
