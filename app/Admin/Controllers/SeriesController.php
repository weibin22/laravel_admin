<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\SeriesRefreshTemplate;
use App\Models\SeriesModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class SeriesController extends BaseController
{
    protected $title = "系列";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $shop_info = $public_service->shop_info();
        return Grid::make(new SeriesModel(), function (Grid $grid) use ($shop_info,$public_service) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val)use ($public_service) {
                    return $public_service->get_user_info($val);
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_info) {
                if(!empty($val)){
                    return $shop_info[$val]['text'];
                }
                  return $val;
            });

            $grid->column('name', '系列名字');
            $grid->column('image', '系列图片')->image("", 100, 100);
            $grid->column('status', '状态')->display(function ($val) {
                return SeriesModel::$statusMap[$val];
            });
            $grid->column('sort', '排序')->editable();
            $grid->column('iden_type', '身份')->display(function ($val) {
                return SeriesModel::$idenTypeMap[$val];
            });

            $grid->column("created_at", "创建时间");
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(10);

            $grid->actions(function (Grid\Displayers\Actions $actions) {
                if($this->iden_type != SeriesModel::IDEN_TYPE_OFFICIAL){
                    $actions->disableEdit();
                }
                $actions->disableDelete();
                $actions->disableQuickEdit();
                $actions->disableView();
            });


            //禁止行选择器
            $grid->disableRowSelector();


            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "系列名字");
                $filter->equal("status", "状态")->select(SeriesModel::$statusMap);
                $filter->equal("iden_type", "身份类型")->select(SeriesModel::$idenTypeMap);
                $filter->equal("shop_id", "店铺")->select("shop_lst/all_info");
            });

            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(SeriesRefreshTemplate::make()->setKey('test_question'));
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
        return Form::make(new SeriesModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                if ($form->isCreating()) {
                    //插入数据
                    (new SeriesModel())
                        ->query()
                        ->insert([
                            "user_id" => 0,
                            "shop_id" => 0,
                            "name" => $form->name,
                           // "desc" => $form->desc,
                          //  "image" => $form->image,
                            "status" => $form->status,
                            "sort" => $form->sort,
                            "iden_type" => SeriesModel::IDEN_TYPE_OFFICIAL,
                            "created_at" => time()
                        ]);
                    return $form->response()->success("操作成功")->redirect(admin_url("series_lst"));

                }
            });
            $form->text('name', "名字")->required();
           // $form->textarea('desc', "描述")->required();
            //$form->image('image', "主图")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(1500)->required();
            $form->radio('status', "状态")->options(SeriesModel::$statusMap)->default(SeriesModel::STATUS_CLOSE)->required();
            $form->number('sort', "排序")->default(0)->required();
            (new PublicController())->public_form($form);
        });
    }


    /**
     * @Notes:显示的类型
     * @Interface synthesisType
     * @return array
     * @author: yxn
     * @Time: 2024/2/28   16:31
     */
    public function all_info()
    {
        $model = new SeriesModel();
        return $model->query()
            ->get(["id", "name as text"])
            ->toArray();
    }

    public function official_info()
    {
        $model = new SeriesModel();
        return $model->query()
            ->where("iden_type","=",SeriesModel::IDEN_TYPE_OFFICIAL)
            ->get(["id", "name as text"])
            ->toArray();
    }

}
