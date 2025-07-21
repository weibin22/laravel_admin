<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class FakeRankConfigModel extends BaseModel
{
    protected $table = 'ink_fake_rank_config';

    const TYPE_PICTURE = 'picture';
    const TYPE_USER = 'user';
    const TYPE_PROJECT = 'project';
    public static $typeMap = [
        self::TYPE_PICTURE => '臻品榜',
        self::TYPE_USER => '魅首榜',
        self::TYPE_PROJECT => '潮项榜',
    ];
}
