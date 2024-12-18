<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyuserTeam extends Model
{
    protected $table = 'applyuser_teams', $guarded=['id'];

    public function team_member(){
		return $this->hasMany('App\Models\ApplyuserTeamMember', 'team_id');
	} 
    public function team_institute(){
		return $this->hasMany('App\Models\ApplyuserTeamInstitute', 'team_id');
	}  
    public function exclude_company(){
		return $this->hasMany('App\Models\ApplyuserTeamCompany', 'team_id');
	}    
}
