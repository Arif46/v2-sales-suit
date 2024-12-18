<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentReminder extends Model
{
    public $timestamps = false;

    protected $fillable =['agent_id','reminder_id','reminder_time','status'];
}
