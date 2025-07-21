<?php

namespace App\Admin\Controllers;


use App\Models\FakeRankConfigModel;
use App\Models\FollowModel;
use App\Models\PictureModel;
use App\Models\ShopProjectModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class FollowController extends BaseController
{
    protected $title = "关注";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        $prop_info = $public_service->prop_info();
        $box_info = $public_service->box_info();
        $pfp_info = $public_service->pfp_info();
        $project_info = $public_service->project_info();
        return Grid::make(new FollowModel(), function (Grid $grid)use ($public_service,$picture_info, $prop_info, $box_info, $pfp_info, $project_info) {
            $grid->column('id', 'ID');
            $grid->column('other_type', '类型')->display(function ($value)use ($picture_info, $prop_info, $box_info, $pfp_info, $project_info) {
                if($value == FollowModel::OTHER_TYPE_PICTURE){
                    return $picture_info[$value]?$picture_info[$value]['text']:"";
                }elseif($value == FollowModel::OTHER_TYPE_PROP){
                    return $prop_info[$value]?$prop_info[$value]['text']:"";
                }elseif($value == FollowModel::OTHER_TYPE_BOX){
                    return $box_info[$value]?$box_info[$value]['text']:"";
                }elseif($value == FollowModel::OTHER_TYPE_PFP){
                    return $pfp_info[$value]?$pfp_info[$value]['text']:"";
                }elseif($value == FollowModel::OTHER_TYPE_PROJECT){
                    return $project_info[$value]?$project_info[$value]['text']:"";
                }else{
                    return $value;
                }
            });
            $grid->column('other_id', '关联信息');
            $grid->column('user_id', '用户信息')->display(function ($value)use ($public_service) {
                return $public_service->get_user_info($value);
            });
            $grid->column('created_at', '创建时间');

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("other_type", "类型")->select(FollowModel::$otherTypeMap);
                $filter->equal("other_id", "关联ID");
                $this->filter_user($filter);
            });

        });
    }
}
