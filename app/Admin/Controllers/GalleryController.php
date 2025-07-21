<?php

namespace App\Admin\Controllers;

use App\Models\GalleryModel;
use App\Models\PictureModel;
use App\Models\WechatActivityModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class GalleryController extends BaseController
{
    protected $title = "展馆";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $shop_lst = $public_service->shop_info();

        return Grid::make(new GalleryModel(), function (Grid $grid) use ($shop_lst) {
            $grid->column('id', 'ID');
            $grid->column('other_type', '类型')->display(function ($val) {
                return GalleryModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '关联ID');
            $grid->column('other_name', '名字');
            $grid->column('other_image', '图片')->image("", 100, 100);
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_lst) {    // 自定义显示列内容
                if (!empty($val)) {
                    return $shop_lst[$val]['text'];
                }
                return "";
            });
            $grid->column('sort', '排序')->editable();
            $grid->column('desc', '描述');
            $grid->column("created_at", "创建时间");
            $grid->scrollbarX();
            $grid->model()->orderByDesc("sort")->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->disableEditButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("other_name", "名字");
                $filter->equal("other_type", "类型")->select(GalleryModel::$otherTypeMap);
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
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
        return Form::make(new GalleryModel(), function (Form $form) {

            $form->saving(function (Form $form) {
                if($form->isCreating()){
                    //查询项目信息
                    $picture_info = (new PictureModel())
                        ->query()
                        ->where("id", "=", $form->other_id)
                        ->first();
                    if (empty($picture_info)) {
                        return $this->error("数字藏品不存在。");
                    }

                    (new GalleryModel())
                        ->query()
                        ->insert([
                            "other_image"=>$picture_info['image'],
                            "other_name"=>$picture_info['name'],
                            "shop_id"=>$picture_info['shop_id'],
                            "desc"=>$form->desc,
                            "sort"=>$form->sort,
                            "other_type"=>$form->other_type,
                            "other_id"=>$form->other_id,
                            "created_at"=>time(),
                        ]);
                    return $form->response()->success("创建成功。")->redirect(admin_url("gallery_lst"));
                }

            });

            $form->select('other_type', "奖品类型")->options([
                WechatActivityModel::OTHER_TYPE_PICTURE=>WechatActivityModel::$otherTypeMap[WechatActivityModel::OTHER_TYPE_PICTURE],
            ])->load("other_id", "gallery_lst/good_other_info")->required();
            $form->select('other_id', "关联信息");

            $form->textarea('desc', "简介")->required();
            $form->number('sort', "排序")->default(0)->required();

            (new PublicController())->public_form($form);
        });
    }
    public function good_other_info()
    {
        $data = (new PictureModel())
            ->query()
            ->get(['id', 'name as text'])
            ->toArray();
        $data = array_column($data, null, "id");
        return $data;
    }
}
