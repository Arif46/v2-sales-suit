<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoCategory extends Model
{
	public function videos(){
        return $this->hasMany('App\Models\Video', 'category_id');
    }

    public function video_types(){
        return $this->hasMany('App\Models\VideoType', 'category_id');
    }

    public function added_by_data(){
        return $this->belongsTo('App\Models\Agent','created_by','id');
    }
}
