<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    public function vcategory(){
        return $this->belongsTo('App\Models\VideoCategory','category_id','id');
    }

    public function video_type(){
        return $this->belongsTo('App\Models\VideoType','type_id','id');
    }
}
