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
            // $form->image('image', '项目图片')->autoUpload()->uniqueName()->required();
            $form->image('image', '项目图片')->uniqueName()->autoUpload()->url('public_lst/upload_info')->required();

            // 系列
            $form->select('series_id', '所属系列')->options($series_lst)->required();

            // 数量 & 设置
            $form->number('number', '总铸造数量')->min(0)->required()->readonly();
            $form->number('stock', '总库存')->min(0);
            $form->number('official_stock', '官方质押数量')->help('官方活动、小程序领取使用');
            $form->number('activity_number', '活动占比数量')->default(0);
            $form->number('sell_number', '已售数量')->readonly();
            $form->number('consume_number', '已销毁数量')->readonly();

            // 预约设置
            $form->fieldset('认筹信息', function (Form $form) {
                $form->datetime('roll_start_time', '预约开始时间')->saving(function ($v) {
                    return empty($v) ? null : strtotime($v);
                })->customFormat(function ($v) {
                    return empty($v) ? null : date('Y-m-d H:i:s', $v);
                });
                $form->datetime('roll_end_time', '预约结束时间')->saving(function ($v) {
                    return empty($v) ? null : strtotime($v);
                })->customFormat(function ($v) {
                    return empty($v) ? null : date('Y-m-d H:i:s', $v);
                });
            });


            // 认筹设置
            $form->fieldset('认筹信息', function (Form $form) {
                $form->decimal('r_chou_price', '认筹价格');
                $form->number('r_chou_number', '认筹数量')->min(0);
                $form->switch('only_whitelist', '仅白名单')->help('启用之后，仅白名单用户可购买，白名单里的次数限制也仅在此时有用');
                $form->datetime('r_chou_start_time', '认筹开始时间')->saving(function ($v) {
                    return empty($v) ? null : strtotime($v);
                })->customFormat(function ($paths) {
                    return empty($paths) ? null : date('Y-m-d H:i:s', $paths);
                });
                $form->datetime('r_chou_end_time', '认筹结束时间')->saving(function ($v) {
                    return empty($v) ? null : strtotime($v);
                })->customFormat(function ($paths) {
                    return empty($paths) ? '' : date('Y-m-d H:i:s', $paths);
                });
            });

            // 幸运购设置
            $form->fieldset('幸运购信息', function (Form $form) {
                $form->decimal('luck_price', '幸运购价格');
                $form->number('luck_buy_limit', '购买限制')->min(1)->help('每人最多购买几个');
                $form->number('luck_list_front', '排名')->min(1)->help('幸运值前多少具有购买资格');
                $form->datetime('luck_start_time', '幸运购开始时间')->saving(function ($v) {
                    return empty($v) ? null : strtotime($v);
                })->customFormat(function ($paths) {
                    return empty($paths) ? '' : date('Y-m-d H:i:s', $paths);
                });
                $form->datetime('luck_end_time', '幸运购结束时间')->saving(function ($v) {
                    return empty($v) ? null : strtotime($v);
                })->customFormat(function ($paths) {
                    return empty($paths) ? '' : date('Y-m-d H:i:s', $paths);
                });
            });

            // 众筹设置
            $form->fieldset('众筹信息', function (Form $form) {
                $form->decimal('z_chou_price', '众筹价格');
                $form->number('z_chou_number', '众筹数量')->min(0);
                $form->datetime('z_chou_start_time', '众筹开始时间')->saving(function ($v) {
                    // 如果为空则返回 null，不进行转换
                    return empty($v) ? null : strtotime($v);
                })
                    ->customFormat(function ($v) {
                    // 数据库中为 null 时，直接返回空
                    return empty($v) ? '' : date('Y-m-d H:i:s', $v);
                    });
                $form->datetime('z_chou_end_time', '众筹结束时间')->saving(function ($v) {
                    // 如果为空则返回 null，不进行转换
                    return empty($v) ? null : strtotime($v);
                })
                    ->customFormat(function ($v) {
                    // 数据库中为 null 时，直接返回空
                    return empty($v) ? '' : date('Y-m-d H:i:s', $v);
                    });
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

            // 表单保存前的逻辑
            $form->saving(function (Form $form) {
                // if (empty($form->stock)) {
                //     $form->stock = $form->number;
                // }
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
