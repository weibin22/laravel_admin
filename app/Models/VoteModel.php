<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VoteModel extends BaseModel
{
    protected $table = 'ink_vote';
    protected $fillable = [
        'title', 'content', 'images', 'is_multiple', 'start_time', 'end_time',
        'need_extra', 'extra_id', 'created_at', 'updated_at'
    ];

    public function options()
    {
        return $this->hasMany(VoteOptionModel::class, 'vote_id', 'id');
    }
}
