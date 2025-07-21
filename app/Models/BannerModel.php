<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class BannerModel extends BaseModel
{
    protected $table = 'ink_banner';
    const STATUS_NO = 0;
    const STATUS_YES = 1;
    public static $statusMap = [
      self::STATUS_NO=>'关闭',
      self::STATUS_YES=>'开启'
    ];


}
