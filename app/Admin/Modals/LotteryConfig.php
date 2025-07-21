<?php

namespace App\Admin\Modals;

use App\Models\LotteryConfigModel;
use Dcat\Admin\Support\LazyRenderable;
use Dcat\Admin\Widgets\Table;

class LotteryConfig extends LazyRenderable
{
    public function render()
    {
        // 获取ID
        $lottery_id = $this->key;

        $data = (new LotteryConfigModel())
        ->query()
        ->where('lottery_id', "=",$lottery_id)
            ->get(['id','other_type', 'other_id', 'other_number','other_name','send_number','stock','show_stock'])
            ->toArray();

        $titles = [
            '配置表ID',
            '奖品类型',
            '奖品ID',
            '奖品数量',
            '奖品名字',
            '已发送数量',
            '真实数量',
            '展示数量',
        ];

        return Table::make($titles, $data);
    }
}
