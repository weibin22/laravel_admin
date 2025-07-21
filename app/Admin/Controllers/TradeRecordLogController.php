<?php

namespace App\Admin\Controllers;

use App\Models\TradeRecordLogModel;
use Dcat\Admin\Grid;

class TradeRecordLogController extends BaseController
{
    protected $title = "交易记录";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {


        return Grid::make(new TradeRecordLogModel(), function (Grid $grid){
            $grid->column('id', 'ID');
            $grid->column('other_type', '商品类型')->display(function ($val) {
                return TradeRecordLogModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '商品ID');
            $grid->column('other_name', '商品名字');
            $grid->column('other_image', '商品图片')->image("",100,100);
            $grid->column('ref', '编号')->help("只有数字藏品才有编号");
            $grid->column('money', '单价');
            $grid->column('number', '数量');
            $grid->column('price', '总价');
            $grid->column('is_real_status', '是否真实记录')->display(function ($val) {
               return TradeRecordLogModel::$isRealStatusMap[$val];
            });

            $grid->column("created_at", "创建时间");
            $grid->model()->orderByDesc("id")->paginate(5);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableActions();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("other_name", "名字");
                $filter->equal("other_type", "类型")->select(TradeRecordLogModel::$otherTypeMap);
                $filter->equal("is_real_status", "是否真实记录")->select(TradeRecordLogModel::$isRealStatusMap);
            });
        });
    }
}
