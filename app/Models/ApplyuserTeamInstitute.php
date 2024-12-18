<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyuserTeamInstitute extends Model
{
    protected $table = 'applyuser_team_institutes', $guarded=['id'];

    public function institute_data(){
        return $this->belongsTo('App\Models\University', 'institute_id', 'id');
    }
}
