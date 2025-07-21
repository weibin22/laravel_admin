<?php

namespace App\Admin\Extensions\Hang;

use App\Models\TradeLstModel;
use App\Models\PictureUserModel;
use App\Services\CurlClass;
use App\Services\UrlsClass;
use Dcat\Admin\Grid\RowAction;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PictureAllPull extends RowAction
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
            "您确定要下架该图片的全部挂售吗？",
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
            ->where("picture_id","=",$id)
            ->whereIn("status",[1,2])
            ->get()
            ->toArray();
        if(empty($picture_trade_lst_info)){
            return $this->response()->error("当前藏品没有可下架的订单。");
        }

        //判断该藏品是否有冻结订单
        $picture_trade_lst_count = (new TradeLstModel())
            ->query()
            ->where("picture_id","=",$id)
            ->where("status","=",2)
            ->count();
        if($picture_trade_lst_count>0){
            return $this->response()->error("当前藏品有冻结订单，暂不可使用该功能。");
        }

        $trade_ids = [];
        $picture_user_ids = [];

        foreach($picture_trade_lst_info as $val){
            $trade_ids[] = $val['id'];
            $picture_user_ids[] = $val['other_id'];
        }

        DB::beginTransaction();
        try{
            //下架图片
            (new PictureUserModel())
                ->query()
                ->whereIn("id",$picture_user_ids)
                ->update([
                    "status"=>1
                ]);
            //下架订单
            (new TradeLstModel())
                ->query()
                ->whereIn("id",$trade_ids)
                ->update([
                    "status"=>4
                ]);
            DB::commit();
        }catch (\Exception $e){
            DB::rollBack();
            return $this->response()->error($e->getMessage());
        }
        return $this->response()->success("下架成功。")->redirect("picture_lst");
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
