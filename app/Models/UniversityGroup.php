<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;

/*Relation::morphMap([
    'Admin' => 'App\Models\Admin',
    'Agent' => 'App\Models\Agent',
]);*/

class UniversityGroup extends Model
{
    use SoftDeletes;
    protected $table = 'university_groups';

    public function status_by(){
        return $this->morphTo();
    }

    public function updated_by(){
        return $this->morphTo();
    }

    public function added_by() {
        return $this->morphTo();
    }

    public function country(){
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    public function universities(){
        return $this->hasMany('App\Models\GroupUniversity','group_id','id')->select('group_universities.*', \DB::raw('(SELECT name FROM universities WHERE group_universities.university_id = universities.id ) as sort'))->orderBy('sort');
    }

    public function courses(){
        return $this->hasMany('App\Models\Course','group_id');
    }
    
    public function latestUniversities()
    {

        return $this->belongsToMany(University::class,'group_universities','group_id','university_id');
    }

    public function agent_valid_agreements(){
        return $this->hasMany(
            'App\Models\AgentUniAgreement',
            'group_id'
        )->whereDate(
            'expiry_date', '>=', now()->toDateString()
        );
    }
    
}