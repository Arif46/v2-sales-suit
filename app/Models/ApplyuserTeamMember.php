<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyuserTeamMember extends Model
{
    protected $table = 'applyuser_team_members', $guarded=['id'];

    public function member_data(){
        return $this->belongsTo('App\Models\Applyuser', 'applyuser_id', 'id');
    }    
}
