<?php

namespace App\Admin\Controllers;

use App\Models\AirdropModel;
use App\Models\AirdropUserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;

class AirdropUserController extends BaseController
{
    protected $title = "用户";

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
        $public_service = (new PublicService());
        $shop_info = $public_service->shop_info();
        return Grid::make(new AirdropUserModel(), function (Grid $grid)use ($airdrop_info,$public_service,$shop_info){
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val)use ($public_service) {
                return $public_service->get_user_info($val);
            });
            $grid->column('airdrop_id', '主表ID')->display(function ($val) use ($airdrop_info) {
                return $airdrop_info[$val]['name']."({$val})";
            });
            $grid->column('other_type', '奖品类型')->display(function ($val) {
                return AirdropUserModel::$otherTypeMap[$val];
            });
            $grid->column('other_id', '奖品ID');
            $grid->column('other_number', '奖品数量');
            $grid->column('image', '奖品图片')->image("",100,100);
            $grid->column('name', '奖品名字');
            $grid->column('shop_id', '奖品名字')->display(function ($val) use ($shop_info) {
                if(!empty($val)){
                    return $shop_info[$val]['name'];
                }
                return $val;
            });
            $grid->column('consume_json', '消耗详情');
            $grid->column('consume_json_md', '消耗HASH');
            $grid->column('gain_json', '获得详情');
            $grid->column('gain_json_md5', '获得HASH');
            $grid->column('created_at', '创建时间');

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
                $filter->like("name", "奖品名字");
                $this->filter_user($filter);
            });

        });
    }
}
