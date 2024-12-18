<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProblemArea extends Model
{
   public function parent_area(){
   	 return $this->hasMany('App\Models\ProblemArea','parent_id','id');
   }
}
