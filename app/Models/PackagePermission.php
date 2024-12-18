<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackagePermission extends Model
{
    public function package(){
        return $this->belongsTo('App\Models\Package','package_id','id');
    }
    public function permission(){
        return $this->belongsTo('App\Models\Permission','permission_id','id');
    }
}
