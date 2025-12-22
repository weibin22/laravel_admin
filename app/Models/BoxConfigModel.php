<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class BoxConfigModel extends BaseModel
{
    protected $table = 'ink_box_config';
    public $timestamps=false;

    function box()
    {
        return $this->belongsTo('App\Models\BoxModel', 'box_id', 'id');
    }
}
