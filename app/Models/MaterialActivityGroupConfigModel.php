<?php

namespace App\Models;

class MaterialActivityGroupConfigModel extends BaseModel
{

    protected $table = 'ink_material_activity_group_config';

    //类型
    const TYPE_DEL = 1;
    const TYPE_ADD = 2;
    public static $typeMap = [
        self::TYPE_DEL => '消耗',
        self::TYPE_ADD => '获得',
    ];


}
