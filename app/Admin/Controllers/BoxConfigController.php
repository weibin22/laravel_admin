<?php

namespace App\Admin\Controllers;

use App\Models\BoxConfigModel;
use App\Models\BoxModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use App\Models\ShopProjectModel;
use App\Services\CurlClass;
use App\Services\PublicService;
use App\Services\UrlsClass;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BoxConfigController extends BaseController
{
    protected $title = "盲盒配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $public_service = new PublicService();
        $box_info = $public_service->box_info();
        return Grid::make(new BoxConfigModel(), function (Grid $grid) use ($box_info) {
            $grid->column('v5', "操作")->display(function () {
                if ($this->number > $this->send_number && $this->other_type == BoxConfigModel::OTHER_TYPE_PICTURE && $this->number>0) {
                    //判断盲盒是否事关闭状态
                    $box_info = (new BoxModel())
                        ->query()
                        ->where("id", "=", $this->box_id)
                        ->first();
                    //获取数字藏品状态
                    $picture_info = (new PictureModel())
                        ->query()
                        ->where("id", "=", $this->other_id)
                        ->first();
                    if ($box_info['is_open_status'] == BoxModel::IS_OPEN_STATUS_NO && $picture_info['iden_type'] == BoxConfigModel::IDEN_TYPE_SHOPPING) {
                        return "<button class='btn btn-danger refund' data-id='" . $this->id . "'>退库存</button>&nbsp;";
                    }

                }
            });
            $grid->column('id', 'ID');
            $grid->column('box_id', '盲盒信息')->display(function ($val) use ($box_info) {
                return $box_info[$val]['text'];
            });
            $grid->column('other_id', '奖品ID');
            $grid->column('other_name', '奖品名字');
            $grid->column('other_image', '奖品图片')->image("", 100, 100);

            $grid->column('other_type', '奖品类型')->display(function ($val) {
                return BoxConfigModel::$otherTypeMap[$val];
            });
            $grid->column('other_number', '奖品数量');
            $grid->column('number', '总库存');
            $grid->column('send_number', '已发送数量');

            $this->script = <<<EOT
$('.refund').unbind('click').click(function() {
            var id = $(this).data('id');
            Dcat.swal.fire({
                title: "确定要进行退库存操作吗？",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "确认",
                showLoaderOnConfirm: true,
                cancelButtonText: "取消",
                preConfirm: function() {
                   $.ajax({
                        method: 'post',
                        url: '/admin/box_config_lst/box_picture_refund',
                        data:{id:id},
                        success: function (data) {
                            if(data.code == 200){
                                Dcat.swal.fire('SUCCESS',data.msg,'success');
                                location.href = location.href;
                            }else{
                               Dcat.swal.fire({
                                        title: data.msg,
                                        type: "warning"
                                });
                            }
                        }
                    });
                }
            });
});

EOT;
            Admin::script($this->script);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();

            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("other_name", "奖品名字");
                $filter->equal("other_type", "类型")->select(BoxConfigModel::$otherTypeMap);
                $filter->equal("box_id", "盲盒信息")->select("box_lst/box_info");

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
        return Form::make(new BoxConfigModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                if ($form->isCreating()) {
                    if ($form->other_type == BoxConfigModel::OTHER_TYPE_PICTURE) {
                        $good_model = new PictureModel();
                    } elseif ($form->other_type == BoxConfigModel::OTHER_TYPE_PROP) {
                        $good_model = new PropModel();
                    } elseif ($form->other_type == BoxConfigModel::OTHER_TYPE_BOX) {
                        $good_model = new BoxModel();
                    } else {
                        return $form->response()->error("类型只有（数字藏品、盲盒、道具）");
                    }
                    $good_info = $good_model
                        ->query()
                        ->where("id", $form->other_id)
                        ->first();

                    $flag = 0;
                    $number_total = 99999999999;
                    $project_info = [];
                    //判断数字藏品是不是店铺的
                    if ($form->other_type == BoxConfigModel::OTHER_TYPE_PICTURE && $good_info['iden_type'] == BoxConfigModel::IDEN_TYPE_SHOPPING) {
                        //获取总数量
                        $number_total = bcmul($form->other_number, $form->number, 0);
                        //获取店铺质押数量
                        $project_info = (new ShopProjectModel())
                            ->query()
                            ->where("id", "=", $good_info['shop_project_id'])
                            ->first();
                        if (empty($project_info)) {
                            return $form->response()->error("数字藏品信息有误。");
                        }
                        if ($project_info['official_stock'] < $number_total) {
                            return $form->response()->error("店铺项目的质押数量不足。");
                        }
                        $flag = 1;
                    }

                    DB::beginTransaction();
                    try {
                        (new BoxConfigModel())
                            ->query()
                            ->insert([
                                "box_id" => $form->box_id,
                                "other_type" => $form->other_type,
                                "other_id" => $form->other_id,
                                "other_number" => $form->other_number,
                                "number" => $form->number,
                                "other_name" => $good_info['name'],
                                "other_image" => $good_info['image'],
                            ]);
                        if ($flag) {
                            (new ShopProjectModel())
                                ->query()
                                ->where("id", "=", $project_info['id'])
                                ->update([
                                    "official_stock" => DB::raw("official_stock-$number_total"),
                                    "activity_number" => DB::raw("activity_number+$number_total"),
                                ]);
                        }
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error("添加失败，原因：" . $e->getMessage());
                    }

                    return $form->response()->success("添加成功")->redirect(admin_url("box_config_lst"));
                }
            });
            $form->select('box_id', "盲盒信息")->options("box_lst/box_info")->required();
            $form->select('other_type', "类型")->options(BoxConfigModel::$otherTypeMap)->load("other_id", "public_lst/good_other_info")->required();
            $form->select("other_id", "信息")->required();
            $form->number("other_number", "奖品数量")->required();
            $form->number("number", "库存")->required();

            (new PublicController())->public_form($form);
        });
    }

    public function box_picture_refund(Request $request)
    {
        $id = $request->get("id");

        //查询配置信息
        $box_config_info = (new BoxConfigModel())
            ->query()
            ->where("id", "=", $id)
            ->first();
        if (empty($box_config_info))
            return ['code' => 0, 'msg' => '配置信息有误。'];

        if ($box_config_info['number'] <= 0)
            return ['code' => 0, 'msg' => '库存为0，不能回退库存。'];

        //判断是不是数字藏品，只有数字藏品可以回退
        if ($box_config_info['other_type'] != BoxConfigModel::OTHER_TYPE_PICTURE)
            return ['code' => 0, 'msg' => '只有数字藏品才可以回退库存。'];
        //判断库存
        if ($box_config_info['send_number'] >= $box_config_info['number'])
            return ['code' => 0, 'msg' => '已发送数量大于等于库存，不能回退库存。'];

        //判断数字藏品是不是店铺的
        $picture_info = (new PictureModel())
            ->query()
            ->where("id", "=", $box_config_info['other_id'])
            ->first();
        if (empty($picture_info))
            return ['code' => 0, 'msg' => '数字藏品信息有误。'];

        if ($picture_info['iden_type'] != BoxConfigModel::IDEN_TYPE_SHOPPING)
            return ['code' => 0, 'msg' => '只有店铺的数字藏品才可以回退库存。'];

        //查询盲盒是否已关闭
        $box_info = (new BoxModel())
            ->query()
            ->where("id", "=", $box_config_info['box_id'])
            ->first();
        if (empty($box_info))
            return ['code' => 0, 'msg' => '盲盒信息有误。'];

        if ($box_info['is_open_status'] == BoxModel::IS_OPEN_STATUS_YES)
            return ['code' => 0, 'msg' => '盲盒状态开启中，不能回退库存。'];

        //盲盒奖品剩余数量
        $number = $box_config_info['number'];
        //奖品总数量
        $total_number = bcmul($box_config_info['other_number'],$box_config_info['number'],0);
        DB::beginTransaction();
        try {
            //回退项目库存
            (new ShopProjectModel())
            ->query()
            ->where("id", "=", $picture_info['shop_project_id'])
            ->update([
                "official_stock" => DB::raw("official_stock+$total_number"),
                "activity_number" => DB::raw("activity_number-$total_number"),
            ]);
            //扣除库存
            (new BoxConfigModel())
                ->query()
                ->where("id", "=", $id)
                ->update([
                    "number" => DB::raw("number-$number"),
                ]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return ['code' => 0, 'msg' => '回退失败，原因：' . $e->getMessage()];
        }

        //刷新奖品数量
        return (new CurlClass())->curl(UrlsClass::$admin_refresh_handle, [
            "id" => $box_config_info['box_id'],
            "pwd" => "aCLeDC2i9pXv9p",
            "type" => 'box',
            "tiaoshi" => 'ys9qww8h'
        ]);
    }


}
