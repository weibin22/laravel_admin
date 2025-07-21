<?php

namespace App\Admin\Controllers;

use App\Models\DrawModel;
use App\Models\DrawUserLogModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Database\Eloquent\Model;

class DrawUserLogController extends AdminController
{
    protected $title = "报名日志用户";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $draw_main_info = (new DrawModel())
            ->query()
            ->get(['id', 'other_type as type','other_number as number','other_id'])
            ->toArray();
        $draw_main_info = array_column($draw_main_info, null, "id");
        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        $prop_info = $public_service->prop_info();
        $box_info = $public_service->box_info();
        return Grid::make(new DrawUserLogModel(), function (Grid $grid)use ($draw_main_info,$picture_info,$prop_info,$box_info){
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function($val){
                $user_info = (new UserModel())
                    ->query()
                    ->where("user_id","=",$val)
                    ->first();
                return $user_info['phone']."(".$val.")";
            });
            $grid->column("draw_id","奖品信息")->display(function($val)use ($draw_main_info,$picture_info,$prop_info,$box_info){
               $type = $draw_main_info[$val]['type'];
               $other_id = $draw_main_info[$val]['other_id'];

                if($type == DrawModel::OTHER_TYPE_PICTURE){  //数字藏品
                    return $picture_info[$other_id]['text']."*".$draw_main_info[$val]['number'];
                }elseif($type == DrawModel::OTHER_TYPE_PROP){ //道具
                    return $prop_info[$other_id]['text']."*".$draw_main_info[$val]['number'];
                }elseif($type == DrawModel::OTHER_TYPE_BOX){   //盲盒
                    return $box_info[$other_id]['text']."*".$draw_main_info[$val]['number'];
                }else{
                    return "-";
                }
            });
            $grid->column("status","是否中奖")->display(function($val){
                return DrawUserLogModel::$statusMap[$val];
            });
            $grid->column("is_win_status","是否必中奖")->select(DrawUserLogModel::$isWinStatusMap);
            $grid->column("created_at","创建时间")->display(function($val){
                return date("Y-m-d H:i:s",$val);
            });
            $grid->column("is_pay_status","是否支付");

            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->where("mobile",function($query){
                    $mobile = $this->input;
                    $user_id = (new UserModel())
                        ->query()
                        ->where("mobile","=",$mobile)
                        ->value("user_id");
                    $query->where('user_id', '=', $user_id);
                },'用户手机号');
                $filter->equal("status","是否中奖")->select(DrawUserLogModel::$statusMap);
                $filter->equal("is_win_status","是否必中奖")->select(DrawUserLogModel::$isWinStatusMap);
                $filter->equal("is_pay_status","是否支付")->select(DrawUserLogModel::$isPayStatusMap);
                $filter->equal("draw_id","抽签配置信息")->select("draw_lst/all_info");
            });
        });
    }


}
