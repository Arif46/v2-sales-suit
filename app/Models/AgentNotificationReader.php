<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentNotificationReader extends Model{

    protected $guarded=['id'];

    public function notification(){

    	return $this->belongsTo(
    		'App\Models\AgentNotification',
    		'agent_notification_id'
    	);

    }

}
