<?php

namespace App\Admin\Controllers;

use App\Models\AdModel;
use App\Models\AdOtherModel;
use App\Models\BoxModel;
use App\Models\PfpModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class AdOtherController extends BaseController
{
    protected $title = "公告关联";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $ad_info = (new AdModel())
            ->query()
            ->get(['id', 'title'])
            ->toArray();
        $ad_info = array_column($ad_info, null, 'id');
        return Grid::make(new AdOtherModel(), function (Grid $grid)use ($ad_info) {
            $grid->column('id', 'ID');
            $grid->column('ad_id', '公告信息')->display(function($val)use ($ad_info){
                return $ad_info[$val]['title'];
            });
            $grid->column("other_id", "关联信息");
            $grid->column('other_type', '类型')->display(function ($val) {
                return AdOtherModel::$otherTypeMap[$val];
            });

            $grid->column("other_name","名字");
            $grid->column("other_image","图片")->image("",100,100);
            $grid->column('sort', '排序')->editable();

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("ad_id", "公告信息")->select("ad_lst/all_info");
                $filter->equal("other_type", "类型")
                    ->select(AdOtherModel::$otherTypeMap)
                    ->load("other_id","public_lst/good_other_info");
                $filter->equal("other_id","信息")->select();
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
        return Form::make(new AdOtherModel(), function (Form $form) {
            $form->saving(function(Form $form){

                if($form->other_type == AdOtherModel::OTHER_TYPE_PICTURE){
                    $model = new PictureModel();
                }elseif($form->other_type == AdOtherModel::OTHER_TYPE_PROP){
                    $model = new PropModel();
                }elseif($form->other_type == AdOtherModel::OTHER_TYPE_BOX){
                    $model = new BoxModel();
                }elseif($form->other_type == AdOtherModel::OTHER_TYPE_PFP){
                    $model = new PfpModel();
                }else{
                    $model = "";
                }

                $info = $model
                    ->query()
                    ->where("id","=",$form->other_id)
                    ->first();

                $form->other_image = $info['image'];
                $form->other_name = $info['name'];
            });
            $form->select('ad_id', "公告信息")->options("ad_lst/all_is_image_status_info")->required();
            $form->select('other_type', "类型")->options(AdOtherModel::$otherTypeMap)->load("other_id","public_lst/good_other_info")->required();
            $form->select("other_id","信息")->required();
            $form->hidden("other_image");
            $form->hidden("other_name");
            $form->number('sort', "排序")->min(0)->max(999999999)->default(0)->required();

            (new PublicController())->public_form($form);
        });
    }
}
