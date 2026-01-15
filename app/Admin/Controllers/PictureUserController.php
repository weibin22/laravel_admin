<?php

namespace App\Admin\Controllers;

use App\Models\PictureUserModel;
use App\Services\PublicService;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class PictureUserController extends BaseController
{
    protected $title = "用户数字藏品";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        return Grid::make(new PictureUserModel(), function (Grid $grid)use ($picture_info){
            $grid->model()->orderBy('updated_at', 'desc');
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function($val){
                return (new PublicService())->get_user_info($val);
            });
            $grid->column("picture_id","数字藏品信息")->display(function($val)use ($picture_info){
                return $picture_info[$val]['text'];
            });
            $grid->column("status","状态")->display(function($val){
                return PictureUserModel::$statusMap[$val];
            });
            $grid->column("source_type","来源")->display(function($val){
                return PictureUserModel::$sourceTypeMap[$val];
            });

            $grid->column("v1",'哈希值')->expand(function (){
                $data[] = [
                    $this->contract_address,
                    $this->deploy_transaction_hash,
                    $this->transaction_hash
                ];
                return new Table(['合约地址','合约部署交易哈希','铸造交易哈希'],$data);
            });
            $grid->column("ref","编号");
            $grid->column("order_id","来源ID");
            $grid->column("shop_project_id","项目ID");
            $grid->column("version","版本号");
            $grid->column("v2",'销毁信息')->expand(function (){

                $nft_del_time = "";
                if($this->nft_del_time){
                    $nft_del_time = date("Y-m-d H:i:s",$this->nft_del_time);
                }
                $data[] = [
                    PictureUserModel::$nftDelStatusMap[$this->nft_del_status] ?? '未知',
                    $this->nft_del_remark,
                    $nft_del_time
                ];
                return new Table(['是否销毁NFT','销毁NFT描述','销毁NFT时间'],$data);
            });
            $grid->column("remark","备注");

            $grid->column("updated_at", "获取时间")->display(function ($val) {
                // Convert the 11-digit timestamp to a date and time string
                return date('Y-m-d H:i:s', $val);
            });
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(10);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("status","状态")->select(PictureUserModel::$statusMap);
                $filter->equal("source_type","来源")->select(PictureUserModel::$sourceTypeMap);
                $filter->equal("nft_del_status","销毁状态")->select(PictureUserModel::$nftDelStatusMap);
                $filter->equal("picture_id","数字藏品")->select("picture_lst/picture_info");
                $this->filter_user($filter);
            });
        });
    }



}
