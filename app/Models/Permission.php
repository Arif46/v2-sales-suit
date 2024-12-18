<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends \Spatie\Permission\Models\Permission
{
    public function parent(){
        return $this->belongsTo('App\Models\Permission','parent_id','id');
    }
    public function child(){
        return $this->hasMany('App\Models\Permission','parent_id','id');
    }
    public function child_crm(){
        return $this->hasMany('App\Models\Permission','parent_id','id')->where('is_crm',1);
    }
    public function child_crm_important(){
        return $this->hasMany('App\Models\Permission','parent_id','id')->where('group_by','Important')->where('is_crm',1);
    }
    public function child_crm_permissions(){
        return $this->hasMany('App\Models\Permission','parent_id','id')->where('group_by','Permissions')->where('is_crm',1);
    }
    public function child_crm_features(){
        return $this->hasMany('App\Models\Permission','parent_id','id')->where('group_by','Features')->where('is_crm',1);
    }
}
