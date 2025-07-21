<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class PictureModel extends BaseModel
{

    protected $table = 'ink_picture';


    //是否上链
    const IS_ADD_NFT_NO = 0;
    const IS_ADD_NFT_YES = 1;
    public static $isAddNftMap = [
        self::IS_ADD_NFT_NO => "不上链",
        self::IS_ADD_NFT_YES => "上链"
    ];

    //是否赋能
    const IS_EMPOWER_TYPE_ZERO = 0;
    //const IS_EMPOWER_TYPE_ONE = 1;
    const IS_EMPOWER_TYPE_TWO = 2;
    const IS_EMPOWER_TYPE_THREE = 3;
    public static $isEmpowerTypeMap = [
        self::IS_EMPOWER_TYPE_ZERO => "无赋能",
        //self::IS_EMPOWER_TYPE_ONE => "使用",
        self::IS_EMPOWER_TYPE_TWO => "销毁",
        self::IS_EMPOWER_TYPE_THREE => "置换"
    ];

    //是否重置编号
    const IS_BIANHAO_STATUS_NO = 0;
    const IS_BIANHAO_STATUS_YES = 1;
    public static $isBianhaoStatusMap = [
        self::IS_BIANHAO_STATUS_NO => "没有重置",
        self::IS_BIANHAO_STATUS_YES => "已经重置"
    ];
}
