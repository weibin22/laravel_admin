<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class FansModel extends Model
{

    protected $table = 'ink_fans';

    //类型
    const TYPE_ONE = 1;
    const TYPE_TWO = 2;
    public static $typeMap = [
        self::TYPE_ONE => '单向关注',
        self::TYPE_TWO => '双向关注',
    ];



}
