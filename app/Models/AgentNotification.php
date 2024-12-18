<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentNotification extends Model{
    
    protected $guarded=['id'];

    public function readers(){

    	return $this->hasMany(
    		'App\Models\AgentNotificationReader',
    		'agent_notification_id'
    	);

    }

}
