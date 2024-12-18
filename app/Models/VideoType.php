<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoType extends Model
{
    public function category(){
        return $this->belongsTo('App\Models\VideoCategory','category_id','id');
    }

    public function videos(){
        return $this->hasMany('App\Models\Video', 'type_id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','created_by','id');
    }
}
