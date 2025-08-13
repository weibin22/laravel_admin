<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VoteOptionModel extends BaseModel
{
    protected $table = 'ink_vote_option';
    protected $fillable = ['vote_id', 'option_text', 'image' , 'vote_count', 'created_at'];

    public function vote()
    {
        return $this->belongsTo(VoteModel::class, 'vote_id', 'id');
    }
}
