<?php

namespace App\Admin\Extensions\Tools;

use App\Models\CouncilSnapshotModel;
use App\Models\FishingRodModel;
use App\Models\OrderModel;
use App\Models\PropUserModel;
use App\Models\UserFishermanModel;
use App\Models\UserFishingRodModel;
use App\Services\CurlClass;
use App\Services\UrlsClass;
use Dcat\Admin\Grid\Tools\AbstractTool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderRefund extends AbstractTool
{
    /**
     * 按钮样式定义，默认 btn btn-white waves-effect
     *
     * @var string
     */
    protected $style = 'btn btn-white waves-effect';

    public $order_id;

    public function __construct($title = null,$order_id = -1)
    {
        $this->order_id = $order_id;
        $this->title = $title;
        //die;
    }

    /**
     * 按钮文本
     *
     * @return string|void
     */
    public function title()
    {
        return '退款';
    }

    /**
     *  确认弹窗，如果不需要则返回空即可
     *
     * @return array|string|void
     */
    public function confirm()
    {
        // 只显示标题
        return '确定要进行退款处理嘛？';

    }

    /**
     * 处理请求
     * 如果你的类中包含了此方法，则点击按钮后会自动向后端发起ajax请求，并且会通过此方法处理请求逻辑
     *
     * @param Request $request
     */
    public function handle(Request $request)
    {
        // 获取请求参数
        $order_id = $request->get('order_id');

        //查询订单信息
        $order_info = (new OrderModel())
            ->query()
            ->where("id","=",$order_id)
            ->first();
        if($order_info['type'] == 1){   //渔夫
            //判断用户渔夫是否还正常
            $good_info = (new UserFishermanModel())
                ->query()
                ->where("order_id","=",$order_id)
                ->where("source_type","=",1)
                ->where("status","=",1)
                ->where("user_id","=",$order_info['user_id'])
                ->first();
            if(empty($good_info))
                return $this->response()->error('用户渔夫状态不对，不可进行退款!')->refresh();
        }elseif($order_info['type'] == 2){  //鱼竿
            $good_info = (new UserFishingRodModel())
                ->query()
                ->where("order_id","=",$order_id)
                ->where("source_type","=",1)
                ->where("status","=",1)
                ->where("user_id","=",$order_info['user_id'])
                ->first();
            if(empty($good_info))
                return $this->response()->error('用户鱼竿状态不对，不可进行退款!')->refresh();
        }elseif($order_info['type'] == 3){  //道具
           $all_number = (new PropUserModel())
                ->query()
                ->where("user_id","=",$order_info['user_id'])
                ->where("prop_id","=",$order_info['other_id'])
                ->value("all_number");
           if($all_number<$order_info['number'])
               return $this->response()->error('用户道具数量不足，不可进行退款!')->refresh();
        }

        $url = UrlsClass::$admin_order_refund_handle;
        $code = (new CurlClass())->curl($url,[
            "order_id"=>$order_id
        ]);
        if($code == 3000){
            return $this->response()->success('退款请求成功!')->refresh();
        }elseif($code == 3001){
            return $this->response()->error('订单参数错误!')->refresh();
        }elseif($code == 3004){
            return $this->response()->error('请求过快!')->refresh();
        }elseif($code == 3002){
            return $this->response()->error('订单信息不存在!')->refresh();
        }elseif($code == 3003){
            return $this->response()->error('易宝退款失败!')->refresh();
        }elseif($code == 3005){
            return $this->response()->error('易宝请求成功，修改数据库失败!')->refresh();
        }elseif($code == 3009){
            return $this->response()->error('金额退还失败!')->refresh();
        }

    }

    /**
     * 设置请求参数
     *
     * @return array|void
     */
    public function parameters()
    {
        return [
            "order_id"=>$this->order_id
        ];
    }
}
