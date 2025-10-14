<?php

namespace App\Admin\Controllers;

use App\Admin\Modals\ShopProject;
use App\Models\SeriesModel;
use App\Models\ShopProjectModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ShopProjectController extends BaseController
{
    protected $title = "项目";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $shop_lst = $public_service->shop_info();
        $series_lst = (new SeriesModel())
            ->query()
            ->get(['id', 'name']);
        $series_lst = array_column($series_lst->toArray(), null, "id");
        return Grid::make(new ShopProjectModel(), function (Grid $grid) use ($shop_lst, $series_lst,$public_service) {
            $grid->column('id', 'ID');
            $grid->column('v123', '查看认筹名单')->modal(function($modal){
                $modal->title("名单");
                // 自定义图标
                $modal->icon('fa-align-justify');

                // 允许在闭包内返回异步加载类的实例
                return ShopProject::make(['title' => $this->title]);
            });
            $grid->column("user_id", "用户信息")->display(function ($val)use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('shop_id', '店铺信息')->display(function ($val) use ($shop_lst) {
                if (!empty($shop_lst[$val])) {
                    return $shop_lst[$val]['text'];
                }
                return $val;
            });
            $grid->column('image', '项目图片')->image("", 100, 100);
            $grid->column('name', '项目名字');
            $grid->column('number', '总铸造数量');
            $grid->column('stock', '总铸造库存');
            $grid->column('official_stock', '官方质押数量')->help("官方做活动使用/小程序领取");
            $grid->column('series_id', '系列')->display(function ($val) use ($series_lst) {
                if (!empty($series_lst[$val])) {
                    return $series_lst[$val]['name'];
                }
                return $val;
            });
            $grid->column('remark', '项目描述');
            $grid->column('v1', '认筹信息')->expand(function () {
                $r_chou_start_time = "-";
                $r_chou_end_time = "-";
                if (!empty($this->r_chou_start_time)) {
                    $r_chou_start_time = date("Y-m-d H:i:s", $this->r_chou_start_time);
                }
                if (!empty($this->r_chou_end_time)) {
                    $r_chou_end_time = date("Y-m-d H:i:s", $this->r_chou_end_time);
                }
                $data[] = [
                    $this->r_chou_price,
                    $this->r_chou_number,
                    $r_chou_start_time,
                    $r_chou_end_time,
                ];
                return new Table(['认筹价格', '认筹数量', '认筹开始时间', '认筹结束时间'], $data);

            });
            $grid->column('v2', '众筹信息')->expand(function () {
                $z_chou_start_time = "-";
                $z_chou_end_time = "-";
                if (!empty($this->z_chou_start_time)) {
                    $z_chou_start_time = date("Y-m-d H:i:s", $this->z_chou_start_time);
                }
                if (!empty($this->z_chou_end_time)) {
                    $z_chou_end_time = date("Y-m-d H:i:s", $this->z_chou_end_time);
                }
                $data[] = [
                    $this->z_chou_price,
                    $this->z_chou_number,
                    $z_chou_start_time,
                    $z_chou_end_time,
                ];
                return new Table(['众筹价格', '众筹数量', '众筹开始时间', '众筹结束时间'], $data);

            });
            $grid->column('status', '状态')->display(function ($val) {
                return ShopProjectModel::$statusMap[$val];
            });
            $grid->column('hot_rank', '项目热度值');
            $grid->column('comment_number', '项目评论数');
            $grid->column('project_apply_id', '项目审核表ID');
            $grid->column('activity_status', '是否活动专属图')->display(function ($val) {
                return ShopProjectModel::$activityStatusMap[$val];
            });
            $grid->column('sell_number', '已售数量')->help("众筹/认筹总订单数");
            $grid->column('consume_number', '已销毁数量');
            $grid->column('activity_number', '活动占比数量');
            $grid->column('sort', '排序')->editable();
            $grid->column('r_z_status', '认筹数量为0,直接跳过众筹设置');
            $grid->column('activity_used_number', '活动使用数量');
            $grid->column('is_recommend_status', '是否首页推荐')->select(ShopProjectModel::$isRecommendMap);
            $grid->column('created_at', '创建时间');
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(5);

            //禁止行选择器
            $grid->disableRowSelector();
            // $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("name", "项目名称");
                $filter->equal("series_id", "系列")->select("series_lst/all_info");
                $filter->equal("shop_id", "店铺信息")->select("shop_lst/all_info");
                $filter->equal("status", "状态")->select(ShopProjectModel::$statusMap);
                $filter->equal("activity_status", "是否活动专属图")->select(ShopProjectModel::$activityStatusMap);
                $filter->equal("is_recommend_status", "是否首页推荐")->select(ShopProjectModel::$isRecommendMap);
                $this->filter_user($filter);
            });
        });
    }
    protected function form()
    {
        $public_service = new PublicService();
        $shop_lst = $public_service->shop_info();
        $series_lst = (new SeriesModel())->query()->get(['id', 'name']);
        $series_lst = array_column($series_lst->toArray(), 'name', 'id');

        return Form::make(new ShopProjectModel(), function (Form $form) use ($shop_lst, $series_lst) {
            // 基本信息
            $form->display('id', 'ID');
            $form->select('shop_id', '店铺信息')->options(array_column($shop_lst, 'text', 'id'))->required();
            $form->text('name', '项目名字')->required();
            $form->editor('remark', "项目描述")->imageUrl('public_lst/upload_info')->imageDirectory("picture/story")->required();
            $form->image('image', '项目图片')->autoUpload()->uniqueName()->required();

            // 系列
            $form->select('series_id', '所属系列')->options($series_lst)->required();

            // 数量 & 设置
            $form->number('number', '总铸造数量')->min(0)->required();
            $form->number('stock', '总库存')->min(0);
            $form->number('official_stock', '官方质押数量')->help('官方活动、小程序领取使用');
            $form->number('activity_number', '活动占比数量')->default(0);
            $form->number('sell_number', '已售数量')->readonly();
            $form->number('consume_number', '已销毁数量')->readonly();

            // 认筹设置
            $form->fieldset('认筹信息', function (Form $form) {
                $form->decimal('r_chou_price', '认筹价格');
                $form->number('r_chou_number', '认筹数量')->min(0);
                // 认筹开始时间
                $form->datetime('r_chou_start_time', '认筹开始时间')
                    ->default(null)
                    ->saving(function ($v) {
                        return empty($v) ? null : strtotime($v);
                    })
                    ->customFormat(function ($v) {
                        if (empty($v)) return '';
                        // 如果数据库里存的是时间戳
                        return is_numeric($v) ? date('Y-m-d H:i:s', $v) : $v;
                    });


                // 认筹结束时间
                $form->datetime('r_chou_end_time', '认筹结束时间')
                    ->default(null)
                    ->saving(function ($v) {
                        return empty($v) ? null : strtotime($v);
                    })
                    ->customFormat(function ($v) {
                        if (empty($v)) return '';
                        return is_numeric($v) ? date('Y-m-d H:i:s', $v) : $v;
                    });
            });

            // 众筹设置
            $form->fieldset('众筹信息', function (Form $form) {
                $form->decimal('z_chou_price', '众筹价格');
                $form->number('z_chou_number', '众筹数量')->min(0);

                // 众筹开始时间
                $form->datetime('z_chou_start_time', '众筹开始时间')
                    ->default(null)
                    ->saving(function ($v) {
                        return empty($v) ? null : strtotime($v);
                    })
                    ->customFormat(function ($v) {
                    if (empty($v)) return '';
                    return is_numeric($v) ? date('Y-m-d H:i:s', $v) : $v;
                    });

                // 众筹结束时间
                $form->datetime('z_chou_end_time', '众筹结束时间')
                    ->default(null)
                    ->saving(function ($v) {
                        return empty($v) ? null : strtotime($v);
                    })
                    ->customFormat(function ($v) {
                    if (empty($v)) return '';
                    return is_numeric($v) ? date('Y-m-d H:i:s', $v) : $v;
                    });
            });
            // 只在“新建”模式下清空前端默认日期值
            $form->whenCreating(function (Form $form) {
                $form->script(<<<'JS'
        $('.laydate-input').val('');
    JS);
            });

            // 其他属性
            $form->number('hot_rank', '项目热度值')->default(0);
            $form->number('comment_number', '项目评论数')->default(0);
            $form->number('project_apply_id', '项目审核表ID');
            $form->switch('r_z_status', '认筹数量为0跳过众筹');
            $form->switch('is_recommend_status', '是否首页推荐')->options(ShopProjectModel::$isRecommendMap);
            $form->select('status', '状态')->options(ShopProjectModel::$statusMap)->default(1);
            $form->select('activity_status', '是否活动专属图')->options(ShopProjectModel::$activityStatusMap);
            $form->number('sort', '排序')->default(0);

            // 时间信息
            $form->display('created_at', '创建时间');
            $form->display('updated_at', '更新时间');

            // 表单保存前的逻辑
            $form->saving(function (Form $form) {
                if (empty($form->stock)) {
                    $form->stock = $form->number;
                }
            });
        });
    }


    /**
     * @Notes:查询全部藏品信息
     * @Interface all_info
     * @param Request $request
     * @return array
     * @author: yxn
     * @Time: 2025/6/22   19:57
     */
    public function all_info(Request $request){
        $shopping_id = $request->get('q');
        $picture_info = (new ShopProjectModel())
            ->query()
            ->where("id","=",$shopping_id)
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($picture_info, null, "id");
    }
}
