<?php

namespace App\Admin\Controllers;

use App\Models\MaterialActivityGroupConfigModel;
use App\Models\MaterialActivityGroupConfigPrecutModel;
use App\Models\MaterialActivityGroupPrecutModel;
use App\Models\MaterialActivityModel;
use App\Models\MaterialActivityPrecutModel;
use App\Models\PictureModel;
use App\Models\ShopProjectModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class MaterialActivityGroupConfigPrecutController extends BaseController
{
    protected $title = "预制组配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        //查询全部活动信息
        $material_activity_info = (new MaterialActivityPrecutModel())
            ->query()
            ->get(['id', 'name', 'activity_type'])
            ->toArray();
        $material_activity_info = array_column($material_activity_info, null, "id");
        return Grid::make(new MaterialActivityGroupConfigPrecutModel(), function (Grid $grid) use ($material_activity_info) {
            $grid->column('id', 'ID');
            $grid->column('activity_id', '活动信息')->display(function ($val) use ($material_activity_info) {
                if (!empty($material_activity_info[$val])) {
                    return $material_activity_info[$val]['name'] . "_" . $val . "_" . MaterialActivityModel::$activityTypeMap[$material_activity_info[$val]['activity_type']];
                }
                return "";
            });
            $grid->column('group_id', '组ID');
            $grid->column('other_type', '奖品类型')->display(function ($val) {
                return MaterialActivityGroupConfigPrecutModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '奖品ID');
            $grid->column('other_name', '奖品名字');
            $grid->column('other_image', '奖品图片')->image("", 100, 100);
            $grid->column('other_number', '奖品数量');
            $grid->column('type', '类型')->display(function ($val) {
                return MaterialActivityGroupConfigModel::$typeMap[$val];
            });
            $grid->column('created_at', '创建时间');
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableEditButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("activity_id", "活动ID")->select("activity_precut_lst/all_info");
                $filter->equal("type", "类型")->select(MaterialActivityGroupConfigModel::$typeMap);

            });
        });
    }

    protected function form()
    {
        return Form::make(new MaterialActivityGroupConfigPrecutModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                if($form->isCreating()){
                    if($form->other_type == MaterialActivityGroupConfigPrecutModel::OTHER_TYPE_PICTURE){
                        $other_info = (new PictureModel())
                            ->query()
                            ->where("id", $form->other_id)
                            ->first();
                    }elseif($form->other_type == MaterialActivityGroupConfigPrecutModel::OTHER_TYPE_PROJECT){
                        $other_info = (new ShopProjectModel())
                            ->query()
                            ->where("id", $form->other_id)
                            ->first();
                    }else{
                        $image = "";
                    }
                    $form->other_image = $other_info['image'];
                    $form->other_name = $other_info['name'];

                    $form->type = (new MaterialActivityGroupPrecutModel())
                        ->query()
                        ->where("id", $form->group_id)
                        ->value("type");
                }

            });
            $form->select('activity_id', "活动信息")
                ->options("activity_precut_lst/all_info")
                ->load("group_id", "activity_group_precut_lst/all_info")
                ->help("
<br/>合成：每个消耗方案多个奖品，每个获得方案1个奖品；
<br/>分解：每个消耗方案1个奖品，每个获得方案多个奖品；
<br/>置换：每个消耗方案1个奖品，每个获得方案1个奖品；
<br/>缤纷：每个消耗方案多个奖品，每个获得方案1个奖品。
")
                ->required();
            $form->select('group_id', "组")
                ->required();

            $form->select('other_type', "奖品类型")
                ->options([
                    MaterialActivityGroupConfigPrecutModel::OTHER_TYPE_PICTURE => '数字藏品',
                    MaterialActivityGroupConfigPrecutModel::OTHER_TYPE_PROJECT => '项目'
                ])
                ->load("other_id", "activity_precut_lst/project_picture_info")
                ->required();
            $form->select('other_id', "奖品ID");
            $form->number("other_number", "奖品数量")->default(0)->required();
            $form->hidden("other_image", "奖品图片");
            $form->hidden("other_name", "奖品名字");
            $form->hidden("type", "类型");
            $form->hidden("created_at", "创建时间")->value(time());

            (new PublicController())->public_form($form);
        });
    }
}
