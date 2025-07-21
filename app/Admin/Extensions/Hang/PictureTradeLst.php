<?php

namespace App\Admin\Extensions\Hang;

use App\Models\TradeLstModel;
use App\Services\CurlClass;
use App\Services\UrlsClass;
use Dcat\Admin\Grid\RowAction;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class PictureTradeLst extends RowAction
{
    protected $model;

    public function __construct(string $model = null)
    {
        $this->model = $model;
    }

    /**
     * 标题
     *
     * @return string
     */
    public function title()
    {
        return '下架';
    }

    /**
     * 设置确认弹窗信息，如果返回空值，则不会弹出弹窗
     *
     * 允许返回字符串或数组类型
     *
     * @return array|string|void
     */
    public function confirm()
    {
        return [
            // 确认弹窗 title
            "您确定要下架这条挂售吗？",
            // 确认弹窗 content
            $this->row->trade_id,
        ];
    }

    /**
     * 处理请求
     *
     * @param Request $request
     *
     * @return \Dcat\Admin\Actions\Response
     */
    public function handle(Request $request)
    {
        // 获取当前行ID
        $id = $this->getKey();

        //查询订单信息
        $picture_trade_lst_info = (new TradeLstModel())
            ->query()
            ->where("id","=",$id)
            ->first();
        if($picture_trade_lst_info['status'] != TradeLstModel::STATUS_ONE){
            return $this->response()->error("当前数据状态不正确。");
        }

        $url = UrlsClass::$picture_trade_pull;
        $code = (new CurlClass())->curl($url, [
            "picture_id" => $picture_trade_lst_info['other_id'],
            "pwd" => '12574564897456',
            "user_id" => $picture_trade_lst_info['user_id'],

        ]);
        if($code == 200){
            return $this->response()->success("下架成功。")->refresh();
        }elseif($code == 3001){
            return $this->response()->error("data为空。");
        }elseif($code == 3002){
            return $this->response()->error("参数有误。");
        }elseif($code == 3003){
            return $this->response()->error("请求过快。");
        }elseif($code == 3005){
            return $this->response()->error("操作数据库有误。");
        }else{
            return $this->response()->error("其他错误。");
        }

    }

    /**
     * 设置要POST到接口的数据
     *
     * @return array
     */
    public function parameters()
    {
        return [
            // 发送当前行 username 字段数据到接口
            'trade_id' => $this->row->id,
            // 把模型类名传递到接口
            'model' => $this->model,
        ];
    }
}
