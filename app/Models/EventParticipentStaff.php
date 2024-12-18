<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class EventParticipentStaff extends Model
{
    use SoftDeletes;
    protected $table = 'event_participent_staff';

    public function user()
    {
        return $this->belongsTo(Agent::class,'staff_id');
    }
}
