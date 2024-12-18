<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketComment extends Model
{
    public function ticket(){
		return $this->belongsTo('App\Models\ManageTicket', 'ticket_id');
	}

	public function comment_by_admin(){
		return $this->belongsTo('App\Models\Admin', 'created_by');
	}

	public function comment_by_agent(){
		return $this->belongsTo('App\Models\Agent', 'created_by');
	}

	public function comment_by_franchise(){
		return $this->belongsTo('App\Models\Applyuser', 'created_by');
	}


	public function comment_by_applyuser(){
		return $this->belongsTo('App\Models\Applyuser', 'created_by');
	}

	public function comment_media(){
		return $this->belongsTo('App\Models\AwsMedia', 'attachment');
	} 

}
