<?php
namespace App\Admin\Modals;

use App\Models\PictureUserModel;
use App\Models\UserModel;
use Dcat\Admin\Support\LazyRenderable;
use Dcat\Admin\Widgets\Table;
use Illuminate\Support\Facades\DB;

class PictureChiCang extends LazyRenderable
{
    public function render()
    {
        // 获取ID
        $id = $this->key;

        // 获取其他自定义参数
        //$type = $this->picture_id;

        $data =[[
            $id
        ]];
        /* Picture::where('user_id', $id)
            ->where('type', $type)
            ->get(['title', 'body', 'body', 'created_at'])
            ->toArray();*/

        $sql = "select user_id,count(*) as num from ink_picture_user where picture_id=$id and status in (10,20,30) group by user_id order by num desc";
        $old_result = DB::select($sql);
        $new_result = [];
        foreach ($old_result as $key => $val) {
            $value = (array)$val;
            $new_result[$key] = $value;
        }
        $new_result = array_column($new_result,null,'user_id');
        $user_ids = array_keys($new_result);

        //查询用户信息
        $user_info = (new UserModel())
            ->whereIn('user_id', $user_ids)
            ->get(['phone', 'account', 'user_id'])
            ->toArray();
        $user_info = array_column($user_info,null,'user_id');

        $count = (new PictureUserModel())
            ->query()
            ->where('picture_id', $id)
            ->whereIn('status', [10, 20, 30])
            ->count();
        $return[] = [
            0,
            "",
            "",
            "总持仓数量：".$count,
        ];
        $i = 1;
        foreach($new_result as $key => $val){
                $return[] = [
                    $i,
                    $user_info[$val['user_id']]['phone'],
                    $user_info[$val['user_id']]['account'],
                    $val['num'],
                ];
            $i++;
        }
        $titles = [
            '序号',
            '用户手机号',
            '用户账户',
            '用户持仓数量',
        ];

        return Table::make($titles, $return);
    }
}
