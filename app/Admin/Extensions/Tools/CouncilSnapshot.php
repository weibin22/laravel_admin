<?php

namespace App\Admin\Extensions\Tools;

use app\index\model\PropModel;
use App\Models\CouncilSnapshotModel;
use App\Models\DataModel;
use App\Models\PropUserModel;
use Dcat\Admin\Grid\Tools\AbstractTool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use think\Model;

class CouncilSnapshot extends AbstractTool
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
        return '快照';
    }

    /**
     *  确认弹窗，如果不需要则返回空即可
     *
     * @return array|string|void
     */
    public function confirm()
    {
        // 只显示标题
        return '确定要进行理事会快照嘛？';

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
        // 你的代码逻辑
        $user_prop_model = new PropUserModel();
        $user_prop_info = $user_prop_model
            ->query()
            ->where("prop_id", "=", 23)
            ->orderByDesc("all_number")
            ->orderBy("id", "asc")
            ->limit(50)
            ->get(["all_number", "user_id"]);

        $time = time();

        $kuaizhao_info = [];
        foreach ($user_prop_info as $val) {
            $kuaizhao_info[] = [
                "user_id" => $val['user_id'],
                "created_at" => $time
            ];
        }

        DB::beginTransaction();
        try{
            //删除原有数据
            (new CouncilSnapshotModel())
                ->query()
                ->where("id",">",0)
                ->delete();
            //添加新数据
            (new CouncilSnapshotModel())
                ->query()
                ->insert($kuaizhao_info);
            DB::commit();
        }catch (\Exception $e){
            DB::rollBack();
            return $this->response()->error($e->getMessage())->refresh();
        }
        return $this->response()->success('快照成功!')->refresh();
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
