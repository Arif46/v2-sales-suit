<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminCrudOperation extends Model{

	protected $guarded=['id'];

    public function activity_user(){
    	return $this->belongsTo('\App\Models\Admin','user_id','id');
    }

    public function activity_user_agent(){
    	return $this->belongsTo('\App\Models\Agent','user_id','id');
    }

     public function activity_user_applyuser(){
        return $this->belongsTo('\App\Models\Applyuser','user_id','id');
    }

    public function activity_user_franchise(){
        return $this->belongsTo('\App\Models\Applyuser','user_id','id');
    }

    public function token(){
    	return $this->belongsTo('\App\Models\ManageTicket','module_id');
    }

    public function creator(){

        $m='App\Models\Admin';
        $t=$this->creator_type;

        if($t=='agent') $m='App\Models\Agent';
        elseif($t=='applyuser') $m='App\Models\Applyuser';
        elseif($t=='student') $m='App\Models\Student';

        return $this->belongsTo($m, 'created_by');

    } 


    public function user(){
        return $this->hasOne('App\Models\Admin', 'id', 'user_id');
    }
     

}
