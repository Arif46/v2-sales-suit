<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;



class NotifyTagUser extends Model
{
    protected $table = 'notify_tag_user';
    use SoftDeletes;

    public function tag_by_data(){
        return $this->belongsTo('App\Models\Agent','user_id','id');
    }
}
