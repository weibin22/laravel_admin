<?php

namespace App\Admin\Controllers;

use App\Models\MaterialActivityGroupModel;
use App\Models\MaterialActivityGroupPrecutModel;
use App\Models\MaterialActivityModel;
use App\Models\MaterialActivityPrecutModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class MaterialActivityGroupPrecutController extends BaseController
{
    protected $title = "预制组";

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
            ->get(['id','name','activity_type'])
            ->toArray();
        $material_activity_info = array_column($material_activity_info, null, "id");
        return Grid::make(new MaterialActivityGroupPrecutModel(), function (Grid $grid) use ($material_activity_info) {
            $grid->column('id', 'ID');
            $grid->column('activity_id', '活动信息')->display(function ($val) use ($material_activity_info) {
                if(!empty($material_activity_info[$val])){
                    return $material_activity_info[$val]['name']."_".$val."_".MaterialActivityModel::$activityTypeMap[$material_activity_info[$val]['activity_type']];
                }
                return "";
            });
            $grid->column('number_total', '奖品总数量');
            $grid->column('type', '奖品类型')->display(function($val){
                return MaterialActivityGroupModel::$typeMap[$val];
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
                $filter->equal("type", "类型")->select(MaterialActivityGroupModel::$typeMap);

            });
        });
    }

    protected function form()
    {
        return Form::make(new MaterialActivityGroupPrecutModel(), function (Form $form) {

            $form->select('activity_id', "活动信息")->options("activity_precut_lst/all_info")->required();
            $form->radio('type', "类型")
                ->options(MaterialActivityGroupModel::$typeMap)
                ->default(MaterialActivityGroupModel::TYPE_DEL)
                ->help("
<br/>合成：1个获得，N个消耗；
<br/>分解：N个获得，1个消耗；
<br/>置换：1个消耗，1个获得；
<br/>缤纷：N个消耗，N个获得。")
                ->required();
            $form->number('number_total', "总数量")->default(0)->required()->help("删除类型奖品总数量为0，新增类型奖品总数量必须大于0");
            $form->hidden("created_at","创建时间")->value(time());

            (new PublicController())->public_form($form);
        });
    }

    public function all_info(Request $request)
    {
        $activity_id = $request->get('q');

        $info = (new MaterialActivityGroupPrecutModel())
            ->query()
            ->where("activity_id", "=", $activity_id)
            ->get([
                "id",
                "type"
            ]);

        $return = [];
        foreach($info as $val){
            $return[] = [
                "id"=>$val['id'],
                "text"=>MaterialActivityGroupModel::$typeMap[$val['type']]."(".$val['id'].")"
            ];
        }
        return $return;
    }
}
