<?php

namespace App\Admin\Extensions\Tools;

use app\index\model\PropModel;
use App\Models\BaiModel;
use App\Models\CouncilSnapshotModel;
use App\Models\DataModel;
use App\Models\LinShiModel;
use App\Models\PropUserModel;
use Dcat\Admin\Grid\Tools\AbstractTool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use think\Model;

class LinShiRankD extends AbstractTool
{
    /**
     * 按钮样式定义，默认 btn btn-white waves-effect
     *
     * @var string
     */
    protected $style = 'btn btn-white waves-effect';


    /**
     * 按钮文本
     *
     * @return string|void
     */
    public function title()
    {
        return '顶商增加';
    }

    /**
     *  确认弹窗，如果不需要则返回空即可
     *
     * @return array|string|void
     */
    public function confirm()
    {
        // 只显示标题
        return '确定要增加嘛？';

        // 显示标题和内容
        //return ['您确定要发送新的提醒消息吗？', '确认信息内容，如没有可以留空'];
    }

    /**
     * 处理请求
     * 如果你的类中包含了此方法，则点击按钮后会自动向后端发起ajax请求，并且会通过此方法处理请求逻辑
     *
     * @param Request $request
     */
    public function handle(Request $request)
    {
        //查询顶商列表
        $info = (new LinShiModel())
            ->query()
            ->where("type","=",3)
            ->limit(rand(10,20))
            ->inRandomOrder()
            ->get();

        foreach($info as $val){
            (new LinShiModel())
                ->query()
                ->where("id","=",$val['id'])
                ->update([
                    "number"=>$val['number']+rand(10,50)
                ]);
        }

        return $this->response()->success('成功!')->refresh();
    }

    /**
     * 设置请求参数
     *
     * @return array|void
     */
    public function parameters()
    {
        return [

        ];
    }
}
