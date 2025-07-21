<?php

namespace App\Admin\Controllers;

use App\Admin\Modals\WantOrder;
use App\Models\WantInfoModel;
use App\Models\WantOrderModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;
use Illuminate\Database\Eloquent\Model;

class WantInfoController extends BaseController
{
    protected $title = "求购订单供给者";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        return Grid::make(new WantInfoModel(), function (Grid $grid) use ($public_service) {

            $grid->column('ids', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('order_no', '订单号');
            $grid->column('want_id', '求购订单ID');
            $grid->column('other_type', '求购类型')->display(function ($val) {
                return WantOrderModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '求购ID');
            $grid->column('other_name', '求购名字');
            $grid->column('other_image', '求购图片')->image("",100,100);
            //[{"id": 19189, "ref": 0, "remark": "后台空投,空投记录表ID:135", "status": 10, "user_id": "c5c6463f3d0079329329314c98f73620", "version": 1, "other_id": "135", "created_at": "1746347322", "picture_id": 48, "source_type": 7, "nft_del_time": null, "nft_del_remark": null, "nft_del_status": 0, "shop_project_id": 34, "contract_address": null, "transaction_hash": null, "deploy_transaction_hash": null}]
            $grid->column('v123', 'json数据')->expand(function ($val) {
                $data[] = [];
                if (!empty($this->other_json)) {
                    $other_json = json_decode($this->other_json, true);
                    foreach ($other_json as $val) {
                        $data[] = [
                            $val['id'],
                            $val['ref'],
                            $val['remark'],
                            $val['user_id']
                        ];
                    }
                }
                return new Table(['ID','编号','描述','用户ID'], $data);
            });
            $grid->column('price', '总价');
            $grid->column('money', '单价');
            $grid->column('number', '数量');

            $grid->column('created_at', '创建时间');


            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(5);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("other_name", "商品名字");
                $filter->like("order_no", "供给者订单号");
                $filter->equal("other_type", "求购类型")->select(WantInfoModel::$otherTypeMap);
                $filter->where("order_order_no", function ($query) {
                    $order_no = $this->input;
                    $want_order_info = (new WantOrderModel())
                        ->query()
                        ->where("order_no", "=", $order_no)
                        ->first();
                    $query->where('want_id', '=', $want_order_info['id']);
                }, '求购订单号');
                $this->filter_user($filter);

            });
        });
    }

}
