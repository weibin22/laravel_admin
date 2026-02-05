<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\OfficialPictureRefreshTemplate;
use App\Admin\Actions\ShoppingRefreshTemplate;
use App\Models\BaseModel;
use App\Models\BoxModel;
use App\Models\HuyiProductModel;
use App\Models\PassportModel;
use App\Models\PhysicalGoodModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use App\Models\SeriesModel;
use App\Models\ShoppingModel;
use App\Services\PublicService;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShoppingController extends BaseController
{
    protected $title = "商品";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $series_info = (new SeriesModel())
            ->query()
            ->get(['id', 'name'])
            ->toArray();
        $series_info = array_column($series_info, null, 'id');
        return Grid::make(new ShoppingModel(), function (Grid $grid) use ($series_info) {
            $grid->column('v5', "操作")->display(function () {
                return "<button class='btn btn-danger refresh' data-id='" . $this->id . "'>更新详情页面</button>";
            });
            $grid->column('id', 'ID');
            $grid->column("other_type", "类型")->display(function ($val) {
                return ShoppingModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '关联商品ID');
            $grid->column('name', '商品名字');
            $grid->column('image', '商品图片')->image("", 100, 100);
            $grid->column('all_stock', '总库存');
            $grid->column('is_buy_number', '限购数量');
            $grid->column('pay_number', '实际买出数量');
            $grid->column('price', '价格/元');
            $grid->column("sort", "排序")->editable();
            $grid->column("status", "状态")->select(ShoppingModel::$statusMap);
            $grid->column('is_daily_limit', "日限购")->switch();
            $grid->column('start_time', '开始时间')->display(function ($val) {
                return date("Y-m-d H:i:s", $val);
            });
            $grid->column('end_time', '结束时间')->display(function ($val) {
                return date("Y-m-d H:i:s", $val);
            });
            $grid->column("is_white_status", "是否开名单")->display(function ($val) {
                return ShoppingModel::$isWhiteStatusMap[$val];
            });
            $grid->column('white_start_time', '白名单时间')->display(function ($val) {
                if (!empty($val)) {
                    return date("Y-m-d H:i:s", $val);
                }
                return "-";
            });
            $grid->column("is_batch_status", "是否开启批量购买")->display(function ($val) {
                return ShoppingModel::$isBatchStatusMap[$val];
            });
            $grid->column('batch_number', '单次批量购买数量');
           // $grid->column("is_recommend_status", "是否首页推荐")->select(ShoppingModel::$isRecommendMap);
            $grid->column("series_id", "数字藏品系列")->display(function ($val) use ($series_info) {
                if (!empty($val)) {
                    return $series_info[$val]['name'];
                }
                return $val;
            });

            $grid->model()->orderBy("id", "desc")->paginate(5);
            $grid->scrollbarX();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("other_type", "类型")->select(ShoppingModel::$otherTypeMap);
                $filter->equal("status", "状态")->select(ShoppingModel::$statusMap);
                $filter->equal("is_white_status", "是否有白名单")->select(ShoppingModel::$isWhiteStatusMap);
                $filter->equal("is_batch_status", "是否开启批量购买")->select(ShoppingModel::$isBatchStatusMap);
               // $filter->equal("is_recommend_status", "是否首页推荐")->select(ShoppingModel::$isRecommendMap);
            });
            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                //$tools->append(ShoppingRefreshTemplate::make()->setKey('test_question'));
                $tools->append(OfficialPictureRefreshTemplate::make()->setKey('test_que1stion'));
            });
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableDeleteButton();
            $grid->disableViewButton();

            $this->script = <<<EOT
$('.refresh').unbind('click').click(function() {
            var id = $(this).data('id');
            Dcat.swal.fire({
                title: "确定要进行重置信息吗？",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "确认",
                showLoaderOnConfirm: true,
                cancelButtonText: "取消",
                preConfirm: function() {
                   $.ajax({
                        method: 'post',
                        url: '/admin/public_lst/admin_url_handle',
                        data:{id:id,type:'official_detail'},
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

        });
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new ShoppingModel(), function (Form $form) {
            $form->saving(function (Form $form) {
                if($form->isCreating()){
                    if ($form->other_type == ShoppingModel::OTHER_TYPE_PICTURE) {
                        $good_info = (new PictureModel())
                            ->query()
                            ->where("id", "=", $form->other_id)
                            ->first(['name', 'image', 'series_id']);
                    } elseif ($form->other_type == ShoppingModel::OTHER_TYPE_PROP) {
                        $good_info = (new PropModel())
                            ->query()
                            ->where("id", "=", $form->other_id)
                            ->first(['name', 'image']);
                    } elseif ($form->other_type == ShoppingModel::OTHER_TYPE_BOX) {
                        $good_info = (new BoxModel())
                            ->query()
                            ->where("id", "=", $form->other_id)
                            ->first(['name', 'image']);
                    } elseif ($form->other_type == ShoppingModel::OHTER_TYPE_GOODS) {
                        $good_info = (new PhysicalGoodModel())
                            ->query()
                            ->where("id", "=", $form->other_id)
                            ->first(['name',  DB::raw('cover_image as image')]);
                    } elseif ($form->other_type == ShoppingModel::OTHER_TYPE_PASSPORT) {
                        $good_info = (new PassportModel())
                            ->query()
                            ->where("id", "=", $form->other_id)
                            ->first([DB::raw('title as name'),  'image']);
                    } elseif ($form->other_type == ShoppingModel::OTHER_TYPE_VIRTUAL) {
                        $good_info = (new HuyiProductModel())
                            ->query()
                            ->where("id", "=", $form->other_id)
                            ->first(['name',  'image']);
                    } else {
                        return $form->response()->error("类型错误");
                    }

                    if (empty($good_info)) {
                        return $form->response()->error("商品信息不存在。");
                    }

                    if ($form->other_type == ShoppingModel::OTHER_TYPE_PICTURE) {
                        $form->series_id = $good_info['series_id'];
                    }
                    $form->name = $good_info['name'];
                    $form->image = $good_info['image'];

                }
            });

            $form->tab('基本信息', function (Form $form) {

                $form->select('other_type', "来源")->options(ShoppingModel::$otherTypeMap)->load('other_id', 'shopping_lst/good_other_info')->required();
                $form->select('other_id', "关联信息")->required();
                if ($form->isEditing()) {
                    $form->display('all_stock', '总库存');  // 编辑时显示为纯文本，不可改
                } else {
                    $form->number('all_stock', "总库存")->default(0)->min(0)->max(99999999999)->required();
                }

                if ($form->isEditing()) {
                    $form->display('is_buy_number', "限购数量");  // 编辑时显示为纯文本，不可改
                } else {
                    $form->number('is_buy_number', "限购数量")->min(0)->max(99999999999)->required()->help('公售阶段限购数量');
                }

                $form->decimal('price', "价格/元")->default(0)->required();
                $form->radio('status', "状态")->options(ShoppingModel::$statusMap)->default(ShoppingModel::STATUS_NO)->required();
                $form->switch('is_daily_limit', '日限购')->default(0)->help("是否需要进行日限购(会消耗每日兑换次数)");
                $form->switch('is_weekly_limit', '周限购')->default(0)->help("是否需要进行周限购(会消耗每周兑换次数)");
                $form->switch('is_monthly_limit', '月限购')->default(0)->help("是否需要进行月限购(会消耗每月兑换次数)");
                $form->number('sort', "排序")->default(0)->min(0)->max(99999999999)->required();
               // $form->radio('is_recommend_status', "是否首页推荐")->options(ShoppingModel::$isRecommendMap)->default(ShoppingModel::IS_RECOMMEND_STATUS_NO)->required();
                $form->number('batch_number', "单次批量购买数量")->min(0)->max(99999999999)->required();

                $form->datetime("start_time", "开始时间")->saving(function ($v) {
                    return strtotime($v);
                })->customFormat(function ($paths) {
                    return date("Y-m-d H:i:s", $paths);
                })->required();
                $form->datetime("end_time", "结束时间")->saving(function ($v) {
                    return strtotime($v);
                })->customFormat(function ($paths) {
                    return date("Y-m-d H:i:s", $paths);
                })->required();
                $form->editor('story', "详情")->imageUrl('public_lst/upload_info')->imageDirectory("picture/story")->required();
            })->tab('优先购', function (Form $form) {

                $form->radio('is_white_status', "是否开启优先购")->options(ShoppingModel::$isWhiteStatusMap)->default(ShoppingModel::IS_WHITE_STATUS_NO)->required();
                if ($form->isEditing()) {
                    $form->display('priority_limit', '优先购限购数');  // 编辑时显示为纯文本，不可改
                } else {
                    $form->number('priority_limit', '优先购限购数');
                }
                $form->datetime("white_start_time", "优先购开始时间")->help('请设置小于开始时间')->saving(function ($v) {
                    return strtotime($v);
                })->customFormat(function ($paths) {
                    return date("Y-m-d H:i:s", $paths);
                });

            })->tab('批量', function (Form $form) {

                $form->select('is_batch_status', "是否开启批量购买")->options(ShoppingModel::$isBatchStatusMap)->default(ShoppingModel::IS_BATCH_STATUS_NO)->required();

            })->tab('是否消耗', function (Form $form) {

                $form->radio('is_consume_status', "是否有消耗")->options(ShoppingModel::$isConsumeStatusMap)->default(ShoppingModel::IS_CONSUME_STATUS_NO)->required();
                $form->select('consume_type', "消耗类型")->options(ShoppingModel::$consumeTypeMap)->load('consume_id', 'shopping_lst/good_other_info2');
                $form->select('consume_id', "消耗信息");
                $form->number('consume_number', "消耗数量")->default(0)->min(0)->max(99999999999)->help('消耗类型为通行证，此项配置为需要达到的通行证等级');
            })->tab('是否可积分支付', function (Form $form) {
                $form->radio('points_useable', "是否可积分支付")->options(ShoppingModel::$isPointsUseableMap)->default(ShoppingModel::IS_POINTS_USEABLE_NO)->required();
                $form->number('points_amount', "积分支付价格")->default(0)->min(0)->max(99999999999);
                $form->number('points_percent', "积分支付最大比例")->default(0)->min(0)->max(100)->help("百分比，0-100");
            });;

            $form->hidden("name");
            $form->hidden("image");
            $form->hidden("series_id");

            (new PublicController())->public_form($form);
        });
    }

    public function good_other_info(Request $request)
    {
        $type = $request->get('q');

        $public_service = new PublicService();
        if ($type == 1) { //数字藏品
            $data = (new PictureModel())
                ->query()
                ->where("iden_type", "=", PictureModel::IDEN_TYPE_OFFICIAL)
                ->get(['id', 'name as text'])
                ->toArray();
            $data = array_column($data, null, "id");
        } elseif ($type == 2) { //道具
            $data = $public_service->prop_info();
        } elseif ($type == 3) {    //盲盒
            $data = $public_service->box_info();
        } elseif ($type == 4) {  //PFP
            $data = $public_service->pfp_info();
        } elseif ($type == BaseModel::OHTER_TYPE_GOODS) { //实物
            $data = $public_service->goods_info();
        } elseif ($type == BaseModel::OTHER_TYPE_PASSPORT) {
            $data = $public_service->passport_info();
        } elseif ($type == BaseModel::OTHER_TYPE_VIRTUAL) {
            $data = $public_service->virtual_info();
        } else {
            $data = [];
        }

        return $data;
    }
    /**
     * @Notes: 区别于商品，消耗可以选择俱乐部的藏品
     * @Interface
     * @param Request $request
     * @return void
     * @author cwb <weibin22@126.com>
     * @DateTime 2026-02-02
     */
    public function good_other_info2(Request $request)
    {
        $type = $request->get('q');

        $public_service = new PublicService();
        if ($type == 1) { //数字藏品
            $data = (new PictureModel())
                ->query()
                // ->where("iden_type", "=", PictureModel::IDEN_TYPE_OFFICIAL)
                ->get(['id', 'name as text'])
                ->toArray();
            $data = array_column($data, null, "id");
        } elseif ($type == 2) { //道具
            $data = $public_service->prop_info();
        } elseif ($type == 3) {    //盲盒
            $data = $public_service->box_info();
        } elseif ($type == 4) {  //PFP
            $data = $public_service->pfp_info();
        } elseif ($type == BaseModel::OHTER_TYPE_GOODS) { //实物
            $data = $public_service->goods_info();
        } elseif ($type == BaseModel::OTHER_TYPE_PASSPORT) {
            $data = $public_service->passport_info();
        } elseif ($type == BaseModel::OTHER_TYPE_VIRTUAL) {
            $data = $public_service->virtual_info();
        } else {
            $data = [];
        }

        return $data;
    }

    public function all_info()
    {
        $model = new ShoppingModel();
        $data = $model
            ->query()
            ->orderByDesc("id")
            ->get([
                "id",
                "name",
            ])
            ->toArray();

        $return = [];
        foreach ($data as $val) {
            $text = $val['name'] . "(" . $val['id'] . ")";

            $return[] = [
                "id" => $val['id'],
                "text" => $text
            ];
        }
        return $return;
    }

}
