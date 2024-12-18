<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;



class Notify extends Model
{
    protected $table = 'notify';
    use SoftDeletes;

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','created_by','id');
    }
    public function tag_user(){
        return $this->hasMany('App\Models\NotifyTagUser','notify_id');
    }
}
