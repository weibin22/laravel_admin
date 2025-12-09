<?php

namespace App\Admin\Modals;

use App\Models\ShopProjectRuserModel;
use Dcat\Admin\Support\LazyRenderable;
use Dcat\Admin\Widgets\Table;

class ShopProject extends LazyRenderable
{
    public function render()
    {
        // 获取ID
        $shop_project_id = $this->key;


        $data = (new ShopProjectRuserModel())
            ->query()
            ->where('project_id', "=", $shop_project_id)
            ->get(['phone', 'name', 'num', 'created_at'])
            ->toArray();

        if(!empty($data)){
            foreach($data as $key=>$val){

            }
        }
        $titles = [
            '用户信息',
            '项目名字',
            '可用次数',
            '创建时间'
        ];

        return Table::make($titles, $data);
    }
}
