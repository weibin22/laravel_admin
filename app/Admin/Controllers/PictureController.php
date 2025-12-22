<?php

namespace App\Admin\Controllers;

use App\Admin\Modals\PictureChiCang;
use App\Models\BoxConfigModel;
use App\Models\LabelModel;
use App\Models\PictureModel;
use App\Models\PictureUserModel;
use App\Models\SeriesModel;
use App\Services\PublicService;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Dcat\EasyExcel\Excel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class PictureController extends BaseController
{
    protected $title = "数字藏品";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        //系列
        $series_info = (new SeriesModel())
            ->query()
            ->get(['id', 'name'])
            ->toArray();
        $series_info = array_column($series_info, null, 'id');
        $shop_info = (new PublicService())->shop_info();

        //标签
        $label_lst = (new LabelModel())
            ->query()
            ->get(['id', 'name'])
            ->toArray();
        $label_lst = array_column($label_lst, null, 'id');
        return Grid::make(new PictureModel(), function (Grid $grid) use ($shop_info, $series_info, $label_lst) {
            $grid->column('v1', "操作")->display(function () {
                $string = "";
                if ($this->iden_type == PictureModel::IDEN_TYPE_OFFICIAL && $this->is_bianhao_status == PictureModel::IS_BIANHAO_STATUS_NO) {
                    $string .= "<button class='btn btn-danger refresh' data-id='" . $this->id . "'>重置编号</button>&nbsp;";
                } elseif ($this->iden_type == PictureModel::IDEN_TYPE_OFFICIAL && $this->is_bianhao_status == PictureModel::IS_BIANHAO_STATUS_YES) {
                    $string .= "<button class='btn btn-primary append' data-id='" . $this->id . "'>追加编号</button>&nbsp;";
                }
                $string .= "<button class='btn btn-info force' data-id='" . $this->id . "'>用户重置上链</button>&nbsp;";

                return $string;
            });
            $grid->column('id', 'ID');
            //$grid->column('shop_sort', '首页推荐排序')->editable();
            $grid->column('name', '藏品名字');
            $grid->column('image', '藏品图片')->image("", 100, 100);
            $grid->column('series_id', '系列')->display(function ($val) use ($series_info) {
                if (!empty($series_info[$val])) {
                    return $series_info[$val]['name'];
                }
                return "";
            });
            $grid
                ->display('查看持仓')
                ->modal('查看持仓', PictureChiCang::make([]));
            $grid->column('is_add_nft', '是否上链')->select(PictureModel::$isAddNftMap);

            $grid->column('v2', '二级信息')->expand(function () {
                $data[] = [
                    PictureModel::$isTradeStatusMap[$this->is_trade_status],
                    $this->money_up,
                    $this->money_down
                ];
                return new Table(['是否开放二级', '最高价', '最低价'], $data);
            });
            $grid->column('v3', '熔炉信息')->expand(function () {
                $data[] = [
                    PictureModel::$isFurnaceStatusMap[$this->is_furnace_status],
                    $this->furnace_number
                ];
                return new Table(['状态', '数量'], $data);
            });
            $grid->column('v4', '转增信息')->expand(function () {
                $data[] = [
                    PictureModel::$isTransferStatusMap[$this->is_transfer_status],
                ];
                return new Table(['状态'], $data);
            });
            $grid->column('v5', '转售信息')->expand(function () {
                $data[] = [
                    PictureModel::$isResellStatusMap[$this->is_resell_status],
                    $this->resell_money_down,
                    $this->resell_money_up
                ];
                return new Table(['状态', '最低价', '最高价'], $data);
            });
            $grid->column('v6', '求购信息')->expand(function () {
                $data[] = [
                    PictureModel::$isWantStatusMap[$this->is_want_status],
                    $this->want_money_down,
                    $this->want_money_up
                ];
                return new Table(['状态', '最低价', '最高价'], $data);
            });
            $grid->column('v16', '委托信息')->expand(function () {
                $data[] = [
                    PictureModel::$isTrustStatusMap[$this->is_trust_status],
                    $this->trust_money_down,
                    $this->trust_money_up
                ];
                return new Table(['状态', '最低价', '最高价'], $data);
            });
            $grid->column('v7', '赋能信息')->expand(function () {
                $status = PictureModel::$isEmpowerTypeMap[$this->is_empower_type] ?? "";
                $data[] = [
                    $status,
                    $this->displace_project_id,
                    $this->displace_project_stock
                ];
                return new Table(['赋能类型', '赋能为置换时置换的项目ID', '赋能为置换时置换总数量'], $data);
            });
            $grid->column('number', '总编号数量');
            $grid->column('fake_market_number', '虚假流通数量');
            $grid->column('label', '标签')->display(function ($val) use ($label_lst) {
                $string = ",";
                if (!empty($val)) {
                    $label_arr = explode(",", $val);
                    foreach ($label_arr as $val) {
                        if (!empty($val)) {
                            $string .= $label_lst[$val]['name'] . "<br/>";
                        }
                    }

                }
                return $string;
            });
            $grid->column('comment_number', '评论数');
            $grid->column('hot_rank', '热度值');
            $grid->column('iden_type', '身份')->display(function ($val) {
                return PictureModel::$idenTypeMap[$val];
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_info) {
                if (!empty($val)) {
                    return $shop_info[$val]['text'];
                }
                return "";
            });
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });
            $grid->column('shop_project_id', '项目ID');
            $grid->column('created_at', '创建时间');

            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(5);

            $this->script = <<<EOT
$('.force').unbind('click').click(function() {
            var id = $(this).data('id');
            Dcat.swal.fire({
                title: "确定要进行用户重置上链吗？",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "确认",
                showLoaderOnConfirm: true,
                cancelButtonText: "取消",
                preConfirm: function() {
                   $.ajax({
                        method: 'post',
                        url: '/admin/picture_lst/picture_ref_force',
                        data:{id:id},
                        success: function (data) {

                           Dcat.swal.fire('SUCCESS',"操作成功。",'success');
                                location.href = location.href;
                        }
                    });
                }
            });
});

$('.append').unbind('click').click(function() {
            var id = $(this).data('id');
          var id = $(this).data('id');
            Dcat.swal.fire({
                title: "编号数量。",
                input: 'text',
                text: "请输入追加编号数量。",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "确认",
                showLoaderOnConfirm: true,
                cancelButtonText: "取消",
                preConfirm: function(number) {
                   $.ajax({
                        method: 'post',
                        url: '/admin/public_lst/admin_url_handle',
                        data:{id:id,type:'picture_append',number:number},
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

$('.refresh').unbind('click').click(function() {
            var id = $(this).data('id');
            Dcat.swal.fire({
                title: "确定要进行重置编号吗？",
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
                        data:{id:id,type:'picture'},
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

            $grid->actions(function (Grid\Displayers\Actions $actions) {
                $iden_type = $actions->row->iden_type;
                $actions->disableDelete();

                // if ($iden_type != PictureModel::IDEN_TYPE_OFFICIAL) {
                //     $actions->disableEdit();
                // }

                $actions->disableQuickEdit();
                $actions->disableView();
            });


            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "名字");
                $filter->equal("is_trade_status", "二级信息")->select(PictureModel::$isTradeStatusMap);
                $filter->equal("is_want_status", "求购信息")->select(PictureModel::$isWantStatusMap);
                $filter->equal("is_bianhao_status", "编号信息")->select(PictureModel::$isBianhaoStatusMap);
                $filter->equal("iden_type", "身份")->select(PictureModel::$idenTypeMap);
                $filter->equal("is_furnace_status", "熔炉信息")->select(PictureModel::$isFurnaceStatusMap);
                $filter->equal("is_transfer_status", "转增信息")->select(PictureModel::$isTransferStatusMap);
                $filter->equal("is_resell_status", "转售信息")->select(PictureModel::$isResellStatusMap);
                $filter->equal("is_trust_status", "委托信息")->select(PictureModel::$isTrustStatusMap);
                $filter->equal("is_empower_type", "赋能信息")->select(PictureModel::$isEmpowerTypeMap);
                $filter->equal("is_add_nft", "是否上链")->select(PictureModel::$isAddNftMap);
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $this->filter_user($filter);
            });
            $grid->tools(function (Grid\Tools $tools) {
                $tools->append('<a href="' . admin_url('picture_lst/rest_export') . '"
                        class="btn btn-primary btn-sm mr-2"
                        onclick="event.preventDefault(); event.stopPropagation(); window.open(this.href, \'_blank\'); return false;">
                        <i class="feather icon-download"></i> 下载剩余可用库存表格
                    </a>');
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
        return Form::make(new PictureModel(), function (Form $form) {
            $form->saving(function (Form $form) {

                if ($form->isCreating()) {    //创建
                    //插入数字藏品表
                    DB::beginTransaction();
                    try {
                        //插入数字藏品表
                        (new PictureModel())
                            ->query()
                            ->insert([
                                "image" => $form->image,
                                "name" => $form->name,
                                "series_id" => $form->series_id,
                                "number" => $form->number,
                                "fake_market_number" => $form->fake_market_number,
                                "story" => $form->story,
                                "created_at" => time(),
                                "iden_type" => PictureModel::IDEN_TYPE_OFFICIAL,
                                "shop_id" => 0,
                                "user_id" => 0,
                                "shop_sort" => $form->shop_sort,
                                "label" => "," . implode(",", $form->label),

                                "is_furnace_status" => $form->is_furnace_status,
                                "furnace_number" => $form->furnace_number,

                                "is_trade_status" => $form->is_trade_status,
                                "money_up" => $form->money_up,
                                "money_down" => $form->money_down,

                                "is_transfer_status" => $form->is_transfer_status,

                                "is_resell_status" => $form->is_resell_status,
                                "resell_money_up" => $form->resell_money_up,
                                "resell_money_down" => $form->resell_money_down,

                                "is_trust_status" => $form->is_trust_status,
                                "trust_money_up" => $form->trust_money_up,
                                "trust_money_down" => $form->trust_money_down,

                                "is_empower_type" => $form->is_empower_type,
                                "displace_project_id" => $form->displace_project_id,
                                "displace_project_stock" => $form->displace_project_stock,

                                "is_want_status" => $form->is_want_status,
                                "want_money_up" => $form->want_money_up,
                                "want_money_down" => $form->want_money_down

                            ]);
                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        return $form->response()->error($e->getMessage());
                    }
                    return $form->response()->success("创建成功")->redirect("picture_lst");
                } elseif ($form->isEditing()) {    //修改
                    $id = $form->getKey();
                    $picture_info = (new PictureModel())
                        ->query()
                        ->where("id", "=", $id)
                        ->first();
                    if (empty($picture_info)) {
                        return $form->response()->error("数据异常");
                    }
                    //判断是不是官方
                    if ($picture_info['iden_type'] != PictureModel::IDEN_TYPE_OFFICIAL) {
                        // return $form->response()->error("非官方身份不能修改");
                    }
                    if(!empty($form->label)){
                        $form->label = "," . implode(",", $form->label);
                    }

                } else {
                    return $form->response()->error("表单操作异常");
                }
            });

            $form->tab('基础信息', function (Form $form) {

                $form->text("name", "数字藏品名字")->required();
                // $form->image("image", "数字藏品图片")->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(15000)->required();
                $form->image("image", "数字藏品图片")->uniqueName()->autoUpload()->url('public_lst/upload_info')->required();
                $form->text("3d_url", "臻品细览链接");
                if (!$form->model()->exists) {
                    $form->select("series_id", "系列")->options("series_lst/official_info")->required();  // 如果是编辑状态，禁用该字段
                }
                $form->select("is_add_nft", "是否上链")->options(PictureModel::$isAddNftMap)->required();
                $form->number('number', "总编号数量")->min(0)->max(9999999)->default(0)->required();
                $form->number('fake_market_number', "虚假流通数量")->min(0)->max(9999999)->default(0)->required();
                $form->number('shop_sort', "商品首页排序")->min(0)->max(9999999)->default(0)->required();
                $form->multipleSelect('label', "标签")
                    ->options("label_lst/all_info")
                    ->saving(function ($value) {
                        // 转化成json字符串保存到数据库
                        $res = ",";
                        foreach ($value as $k => $v) {
                            if (!empty($v)) {
                                $res .= $v . ",";
                            }
                        }
                        return $res;
                    })->required();
                $form->editor('story', "详情")->imageUrl('public_lst/upload_info')->imageDirectory("picture/story")->required();

            })->tab('二级信息', function (Form $form) {

                $form->select('is_trade_status', "状态")->options(PictureModel::$isTradeStatusMap)->default(PictureModel::IS_TRADE_STATUS_NO)->required();
                $form->number('money_up', "金额上限")->min(0)->max(9999999)->default(0)->required();
                $form->number('money_down', "金额下限")->min(0)->max(9999999)->default(0)->required();

            })->tab('熔炉信息', function (Form $form) {

                $form->select('is_furnace_status', "状态")->options(PictureModel::$isFurnaceStatusMap)->default(PictureModel::IS_FURNACE_STATUS_NO)->required();
                $form->number('furnace_number', "数量")->min(0)->max(9999999)->default(0)->required();

            })->tab('转增信息', function (Form $form) {

                $form->select('is_transfer_status', "状态")->options(PictureModel::$isTransferStatusMap)->default(PictureModel::IS_TRANSFER_STATUS_NO)->required();

            })->tab('转售信息', function (Form $form) {

                $form->select('is_resell_status', "状态")->options(PictureModel::$isResellStatusMap)->default(PictureModel::IS_RESELL_STATUS_NO)->required();
                $form->number('resell_money_up', "金额上限")->min(0)->max(9999999)->default(0)->required();
                $form->number('resell_money_down', "金额下限")->min(0)->max(9999999)->default(0)->required();

            })->tab('委托信息', function (Form $form) {

                $form->select('is_trust_status', "状态")->options(PictureModel::$isTrustStatusMap)->default(PictureModel::IS_TRUST_STATUS_NO)->required();
                $form->number('trust_money_up', "金额上限")->min(0)->max(9999999)->default(0)->required();
                $form->number('trust_money_down', "金额下限")->min(0)->max(9999999)->default(0)->required();

            })->tab('赋能信息', function (Form $form) {

                $form->select('is_empower_type', "状态")->options(PictureModel::$isEmpowerTypeMap)->default(PictureModel::IS_EMPOWER_TYPE_ZERO)->required();
                $form->text('displace_project_id', "赋能为置换时置换的项目ID")->default(0)->required();
                $form->number('displace_project_stock', "赋能为置换置换时总数量")->min(0)->max(9999999)->default(0)->required();

            })->tab('求购信息', function (Form $form) {

                $form->select('is_want_status', "状态")->options(PictureModel::$isWantStatusMap)->default(PictureModel::IS_WANT_STATUS_NO)->required();
                $form->number('want_money_up', "金额上限")->min(0)->max(9999999)->default(0)->required();
                $form->number('want_money_down', "金额下限")->min(0)->max(9999999)->default(0)->required();

            });

            (new PublicController())->public_form($form);
        });
    }

    public function picture_info()
    {
        $model = new PictureModel();
        return $model->query()
            ->orderByDesc("id")
            ->get(["id", "name as text"])
            ->toArray();
    }

    /**
     * @Notes:上链上编号
     * @Interface picture_ref_force
     * @author: yxn
     * @Time: 2025/6/23   18:30
     */
    public function picture_ref_force(){
        $data = request()->all();
        $id = $data['id'];

        DB::beginTransaction();
        try{
            (new PictureUserModel())
                ->query()
                ->where("picture_id","=",$id)
                ->where("status","=",10)
                ->update([
                    "nft_status"=>1
                ]);
            (new PictureModel())
                ->query()
                ->where("id","=",$id)
                ->update([
                    "is_add_nft"=>1
                ]);
            DB::commit();
        }catch (\Exception $e){
            DB::rollBack();
        }
    }

    function restExport()
    {
        $pictures = PictureModel::select('id', 'name', 'money_up')->get();

        $boxs = BoxConfigModel::with(['box' => function ($query) {
            $query->select('id', 'name');  // 必须包含外键 id，和需要的字段 name
        }])->where('other_type', 1)->get(); //->keyBy('other_id');  // 以 other_id 字段作为键;
        $used = [];
        foreach ($boxs as $key => $box) {
            if (!key_exists($box->other_id, $used)) {
                $used[$box->other_id] = 0 + $box->number;
            } else {
                $used[$box->other_id] += $box->number;
            }
        }
        $headings = ['藏品ID', '藏品名称', '剩余数量', '寄售价格上限'];
        $data = [];
        foreach ($pictures as $key => $picture) {
            $rest = max(Redis::lLen('picture_ref_' . $picture->id) - ($used[$picture->id] ?? 0), 0);
            $data[] = [$picture->id, $picture->name, $rest, $picture->money_up];
        }
        return Excel::export($data)->headings($headings)->download('藏品剩余可用库存' . date('YmdHis') . '.xlsx');
    }
}
