<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\PortalLstRefreshTemplate;
use App\Models\AdminPortalMaterialConfigModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Http\Request;

class AdminPortalMaterialConfigGoodController extends BaseController
{
    protected $title = "商品配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new AdminPortalMaterialConfigModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('other_type', '商品类型')->display(function ($val) {
                return AdminPortalMaterialConfigModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '奖品信息');

            $grid->column('is_enabled', '启动状态')->radio(AdminPortalMaterialConfigModel::$isEnableMap);
            $grid->column('key', 'key值');
            $grid->column('sell_type', '市场类型')->display(function ($val) {
                return AdminPortalMaterialConfigModel::$sellTypeMap[$val];
            });

            $grid->column('weight', '排序')->editable();

            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->where("key", "=", AdminPortalMaterialConfigModel::MIN_MATERIAL)->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("other_type", "类型")->select(AdminPortalMaterialConfigModel::$otherTypeMap);
                $filter->equal("is_enabled", "是否启用")->select(AdminPortalMaterialConfigModel::$isEnableMap);
                $filter->equal("key", "key值")->select(AdminPortalMaterialConfigModel::$categoryMap);
                $filter->equal("sell_type", "市场类型")->select(AdminPortalMaterialConfigModel::$sellTypeMap);
            });
            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(PortalLstRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new AdminPortalMaterialConfigModel(), function (Form $form) {

            $form->select('sell_type', "市场类型")
                ->options(AdminPortalMaterialConfigModel::$sellTypeMap)
                ->load("other_type","portal_good_lst/good_other_type")
                ->required();
            $form->select('other_type', "商品类型")
                ->load("other_id","public_lst/good_other_info")
                ->required();
            $form->select('other_id', "商品ID")->required();

            $form->radio('is_enabled', "是否启动")->options(AdminPortalMaterialConfigModel::$isEnableMap)->default(AdminPortalMaterialConfigModel::IS_ENABLE_NO)->required();
            $form->number('weight', "排序")->default(0)->required();


            $form->hidden('key', "key值")->default(AdminPortalMaterialConfigModel::MIN_MATERIAL)->required();
            //$form->hidden('created_at', "创建时间")->default(time())->required();

            (new PublicController())->public_form($form);
        });
    }

    /**
     * @Notes:项目详情
     * @Interface project_info
     * @return mixed
     * @author: yxn
     * @Time: 2025/5/7   16:23
     */
    public function good_other_type(Request $request)
    {
        $id = $request->get('q');

        if($id == AdminPortalMaterialConfigModel::SELL_TYPE_OFFICIAL){
            $info = [
              [
                  "id"=>6,
                  'text'=>'官方商城'
              ]
            ];
        }ELSE{
            $info = [
                [
                    "id"=>1,
                    'text'=>'数字藏品'
                ],
                [
                    "id"=>2,
                    'text'=>'道具'
                ],
                [
                    "id"=>3,
                    'text'=>'盲盒'
                ],
                [
                    "id"=>4,
                    'text'=>'PFP'
                ],
                [
                    "id"=>5,
                    'text'=>'项目'
                ],
                [
                    "id"=>6,
                    'text'=>'官方商城'
                ]
            ];
        }
        return $info;
    }

}
