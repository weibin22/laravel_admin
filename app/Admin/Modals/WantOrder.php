<?php

namespace App\Admin\Modals;

use App\Models\WantInfoModel;
use App\Models\WantOrderModel;
use Dcat\Admin\Support\LazyRenderable;
use Dcat\Admin\Widgets\Table;

class WantOrder extends LazyRenderable
{
    public function render()
    {
        // 获取ID
        $want_order_no = $this->order_no;

        $want_order_info = (new WantOrderModel())
            ->query()
            ->where("order_no","=",$want_order_no)
            ->first();


        $data = (new WantInfoModel())
            ->query()
            ->where('want_id', "=", $want_order_info['id'])
            ->get(['id','order_no','user_id','other_name','number','money','price','real_money','created_at'])
            ->toArray();


        $titles = [
            'ID',
            '订单号',
            '用户ID',
            '名字',
            '数量',
            '总价',
            '单价',
            '实付金额',
            '创建时间'
        ];

        return Table::make($titles, $data);
    }
}
