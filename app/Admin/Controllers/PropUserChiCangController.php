<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\AdRefreshTemplate;
use App\Models\AdModel;
use App\Models\PropUserLogModel;
use App\Models\PropUserModel;
use App\Models\UserModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Support\Facades\DB;

class PropUserChiCangController extends BaseController
{
    protected $title = "用户道具持仓";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $prop_info = (new PublicService())->prop_info();

        return Grid::make(new PropUserModel(), function (Grid $grid) use ($prop_info) {
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户信息')->display(function ($val) {
                return (new PublicService())->get_user_info($val);
            });

            $grid->column('v1', '道具名字')->display(function ($vla) use ($prop_info) {
                return $prop_info[$this->prop_id]['text'];
            });
            $grid->column('number', '持仓数量');

            $grid->model()
                ->where("number", ">", 0)
                ->orderByDesc("number")
                ->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();
            // 只导出 id, name和email 三列数据
            $titles = ['prop_name' => "道具名称", 'phone' => '用户手机号', 'account' => "用户账号", "number" => "持仓数量","source"=>'来源'];
            $grid->export($titles)->filename("用户道具持仓");
            $grid->export()->rows(function ($rows) {
                $prop_info = (new PublicService())->prop_info();
                $prop_info = array_column($prop_info, null, "id");
                $user_info = (new UserModel())
                    ->query()
                    ->get()
                    ->toArray();
                $user_info = array_column($user_info, null, "user_id");

                $request = request()->all();
                $prop_id = $request['prop_id']?? 0;

                $sql = "SELECT
	user_id,
	sum( CASE WHEN source_type = 1 THEN number ELSE 0 END ) AS number1,
	sum( CASE WHEN source_type = 2 THEN number ELSE 0 END ) AS number2,
	sum( CASE WHEN source_type = 3 THEN number ELSE 0 END ) AS number3
FROM
	ink_prop_user_log
WHERE
	prop_id = $prop_id
GROUP BY
	user_id";
                $prop_log = DB::select($sql);
                $prop_new_log = [];
                foreach ($prop_log as $key => $val) {
                    $value = (array)$val;
                    $prop_new_log[$key] = $value;
                }

                $prop_new_log = array_column($prop_new_log, null, "user_id");

                foreach ($rows as $index => &$row) {
                    $log = $prop_new_log[$row['user_id']]??["number1"=>0,"number2"=>0,"number3"=>0];
                    $row['prop_name'] = $prop_info[$row['prop_id']]['text'];
                    $row['phone'] = $user_info[$row['user_id']]['phone'];
                    $row['account'] = $user_info[$row['user_id']]['account'];
                    $row['source'] = "注册获得:".$log['number1'].";邀请获得:".$log['number2'].";后台空投:".$log['number3'].";";
                }

                return $rows;
            });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("prop_id", "道具信息")->select("prop_lst/all_info");
                $this->filter_user($filter);
            });

        });
    }

}
