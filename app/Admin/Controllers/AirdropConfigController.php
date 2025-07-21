<?php

namespace App\Admin\Controllers;

use App\Models\AirdropConfigModel;
use App\Models\AirdropModel;
use Dcat\Admin\Grid;

class AirdropConfigController extends BaseController
{
    protected $title = "配置";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $airdrop_info = (new AirdropModel())
            ->query()
            ->get(['id','name'])
            ->toArray();
        $airdrop_info = array_column($airdrop_info, null, 'id');
        return Grid::make(new AirdropConfigModel(), function (Grid $grid)use ($airdrop_info){
            $grid->column('id', 'ID');
            $grid->column('airdrop_id', '主表ID')->display(function ($val) use ($airdrop_info) {
                return $airdrop_info[$val]['name']."({$val})";
            });
            $grid->column('other_type', '奖品类型')->display(function ($val) {
                return AirdropConfigModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '奖品ID');
            $grid->column('other_number', '奖品数量');
            $grid->column('other_image', '奖品图片')->image("",100,100);
            $grid->column('other_name', '奖品名字');
            $grid->column('send_number', '已发送数量');
            $grid->column('stock', '剩余库存');
            $grid->column('show_stock', '展示库存');
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("airdrop_id", "主表ID");
                $filter->equal("other_id", "奖品ID");
                $filter->like("other_name", "奖品名字");
            });

        });
    }
}
