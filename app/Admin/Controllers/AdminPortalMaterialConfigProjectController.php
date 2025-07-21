<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\PortalProjectRefreshTemplate;
use App\Admin\Actions\ProjectRefreshTemplate;
use App\Models\AdminPortalMaterialConfigModel;
use App\Models\ShopProjectModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class AdminPortalMaterialConfigProjectController extends BaseController
{
    protected $title = "热门项目";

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
            $grid->column('key', 'key值')->display(function ($val) {
                return $val;
            });
            $grid->column('sell_type', '市场类型')->display(function ($val) {
                return AdminPortalMaterialConfigModel::$sellTypeMap[$val];
            });

            $grid->column('weight', '排序')->editable();

            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->where("key", "=", AdminPortalMaterialConfigModel::TOP_PROJECT)->paginate(10);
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
                $tools->append(PortalProjectRefreshTemplate::make()->setKey('test_question'));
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

            $form->select('other_id', "项目ID")->options("portal_project_lst/project_info")->required();
            $form->radio('is_enabled', "是否启动")->options(AdminPortalMaterialConfigModel::$isEnableMap)->default(AdminPortalMaterialConfigModel::IS_ENABLE_NO)->required();
            $form->number('weight', "排序")->default(0)->required();


            $form->hidden('sell_type', "市场类型")->default(AdminPortalMaterialConfigModel::SELL_TYPE_OFFICIAL)->required();
            $form->hidden('other_type', "类型")->default(AdminPortalMaterialConfigModel::OTHER_TYPE_PROJECT)->required();
            $form->hidden('key', "key值")->default(AdminPortalMaterialConfigModel::TOP_PROJECT)->required();
            $form->hidden('created_at', "创建时间")->default(time())->required();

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
    public function project_info()
    {
        $config_info = (new AdminPortalMaterialConfigModel())
            ->where("key", "=", AdminPortalMaterialConfigModel::TOP_PROJECT)
            ->get()
            ->toArray();
        $ids = [];
        if (!empty($config_info)) {
            $ids = array_keys(array_column($config_info, null, "other_id"));
        }

        return (new ShopProjectModel())
            ->query()
            ->whereNotIn("id", $ids)
            ->get([
                "id",
                "name as text"
            ])
            ->toArray();
    }

}
