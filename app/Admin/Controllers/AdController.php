<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\AdRefreshTemplate;
use App\Models\AdModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Support\Facades\DB;

class AdController extends BaseController
{
    protected $title = "公告";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        //公告类型
        $ad_type_lst = (new PublicService())->ad_type_info();

        $shop_lst = (new PublicService())->shop_info();

        return Grid::make(new AdModel(), function (Grid $grid) use ($ad_type_lst, $shop_lst) {
            $grid->column('id', 'ID');
            $grid->column('title', '公告标题');
            $grid->column('is_image_status', '是否关联图片信息')->display(function ($val) {
                return AdModel::$isImageStatusMap[$val];
            });
            $grid->column('status', '公告状态')->radio(AdModel::$statusMap);
            $grid->column('ad_type', '公告类型')->display(function ($val) use ($ad_type_lst) {
                return $ad_type_lst[$val]['title'];
            });

            $grid->column('browse_number', '浏览量')->editable();
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_lst) {    // 自定义显示列内容
                if (!empty($val)) {
                    return $shop_lst[$val]['text'];
                }
                return "";
            });
            $grid->column('iden_type', '身份类型')->display(function ($val) {
                if (empty($val)) {
                    return "";
                }
                return AdModel::$idenTypeMap[$val];
            });
            $grid->column('activity_type', '活动类型')->display(function ($val) {
                return AdModel::$activityTypeMap[$val];
            });
            $grid->column('material_activity_id', '活动ID');
            $grid->column("created_at", "创建时间");

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableDeleteButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("title", "标题");
                $filter->equal("status", "状态")->select(AdModel::$statusMap);
                $filter->equal("is_image_status", "是否关联信息")->select(AdModel::$isImageStatusMap);
                $filter->equal("iden_type", "身份类型")->select(AdModel::$idenTypeMap);
                $filter->equal("ad_type", "类型")->select("ad_type_lst/all_info");
            });
            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(AdRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new AdModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                if ($form->isCreating()) {
                    $material_activity_id = $form->material_activity_id;
                    if (empty($material_activity_id)) {
                        $material_activity_id = 0;
                    }
                    $info = [
                        "title" => $form->title,
                        "is_image_status" => $form->is_image_status,
                        "content" => $form->content,
                        "status" => $form->status,
                        "ad_type" => $form->ad_type,
                        "browse_number" => $form->browse_number,
                        "created_at" => time(),
                        "updated_at" => date('Y-m-d H:i:s'),
                        "iden_type" => AdModel::IDEN_TYPE_OFFICIAL,
                        "material_activity_id" => $material_activity_id,
                        "activity_type" => $form->activity_type,
                    ];

                    DB::beginTransaction();
                    try {
                        (new AdModel())
                            ->query()
                            ->insert($info);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }
                    return $form->response()->success('新增成功。')->redirect("/ad_lst");
                }
            });
            $form->text('title', "标题")->required();
            $form->radio('is_image_status', "是否关联信息")->options(AdModel::$isImageStatusMap)->default(AdModel::IS_IMAGE_STATUS_NO)->required();
            $form->editor('content', "内容")->imageUrl('public_lst/upload_info')->imageDirectory("ad/content")->required();
            $form->radio('status', "状态")->options(AdModel::$statusMap)->default(AdModel::STATUS_YES)->required();
            $form->select('ad_type', "类型")->options("ad_type_lst/all_info")->default(1)->required();
            $form->number('browse_number', "浏览量")->default(0)->required();
            $form->select('activity_type', "活动类型")->options(AdModel::$activityTypeMap)->default(AdModel::ACTIVITY_TYPE_ZERO)->required();
            $form->text('material_activity_id', "活动ID");

            (new PublicController())->public_form($form);
        });
    }

    /**
     * @Notes:全部公告
     * @Interface all_info
     * @return array
     * @author: yxn
     * @Time: 2024/12/20   15:38
     */
    public function all_info()
    {
        $model = new AdModel();
        $data = $model
            ->query()
            ->get([
                "id",
                "title as text"
            ])
            ->toArray();
        return $data;
    }

    public function all_is_image_status_info()
    {
        $model = new AdModel();
        $data = $model
            ->query()
            ->where("is_image_status", "=", AdModel::IS_IMAGE_STATUS_YES)
            ->get([
                "id",
                "title as text"
            ])
            ->toArray();
        return $data;
    }
}
