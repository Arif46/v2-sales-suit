<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyuserTeamCompany extends Model
{
    protected $table = 'applyuser_team_companies', $guarded=['id'];
    public function company_data(){
        return $this->belongsTo('App\Models\Company', 'company_id', 'id');
    }
    
}
