<?php

namespace App\Admin\Modals;

use App\Models\MaterialActivityGroupConfigModel;
use Dcat\Admin\Support\LazyRenderable;
use Dcat\Admin\Widgets\Table;

class MaterialActivityGroupConfig extends LazyRenderable
{
    public function render()
    {
        // 获取ID
        $group_id = $this->key;
        $activity_id = $this->activity_id;

        $data = (new MaterialActivityGroupConfigModel())
            ->query()
            ->where('group_id', "=", $group_id)
            ->where('activity_id', "=", $activity_id)
            ->get(['id', 'activity_id', 'group_id', 'other_type', 'other_id', 'type', 'other_number', 'other_name', 'created_at'])
            ->toArray();


        $titles = [
            '配置表ID',
            '活动ID',
            '组ID',
            '奖品类型',
            '奖品ID',
            '获取类型',
            '单次奖品数量',
            '奖品名字',
            '创建时间',
        ];

        return Table::make($titles, $data);
    }
}
