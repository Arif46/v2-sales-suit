<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class ManageTicket extends Model{

	protected $guarded=['id'];

	use SoftDeletes;

	public function creator_agent(){
		return $this->belongsTo('App\Models\Agent', 'creator_agent_id');
	}

	public function creator_franchise(){
		return $this->belongsTo('App\Models\Applyuser', 'creator_franchise_id');
	}

	public function creator_applyuser(){
		return $this->belongsTo('App\Models\Applyuser', 'creator_applyuser_id');
	}

	public function attachment_file(){
		return $this->belongsTo('App\Models\Media', 'attachment');
	}

	public function assigned_user(){
		return $this->belongsTo('App\Models\Admin', 'assigned_to');
	}

	public function previous_assigned_user(){
		return $this->belongsTo('App\Models\Admin', 'previous_assigned');
	}

	public function department_types(){
		return $this->belongsTo('App\Models\TicketDepartment','department_type');
	}

	public function ticket_priority(){
		return $this->belongsTo('App\Models\TicketPriority','priority');
	}

	public function ticket_product(){
		return $this->belongsTo('App\Models\TicketProduct','product_id');
	}

	public function ticket_attachment_file(){
		return $this->hasOne('App\Models\TicketAttachment', 'ticket_id','id');
	}

	public function created_by_admin(){
		return $this->belongsTo('App\Models\Admin', 'creator_admin_id');
	}

	public function created_by_requester(){
		return $this->belongsTo('App\Models\Admin', 'requester_id');
	}

	// public function media(){

	// 	return $this->hasMany('\App\Models\Media','model_id')->where('model','App\Models\ManageTicket');
	// }

	public function media(){

		return $this->hasMany('\App\Models\AwsMedia','model_id')->where('model','App\Models\ManageTicket')->orderBy('id','DESC');
	}
 


	public function assigned(){

		return $this->belongsTo('App\Models\AdminCrudOperation', 'id','module_id')->with('activity_user')->where('module_type','Ticket')->where('action_type','assigned');
	} 

	public function ticketTags(){
        return $this->hasMany('App\Models\TicketTag','ticket_id','id'); 
    }

    public function last_activity(){

		return $this->hasMany('App\Models\AdminCrudOperation', 'module_id')->where('module_type','Ticket');
	}

	public function company(){
        return $this->belongsTo('App\Models\Company', 'company_id');
    }  

    public function problem_area(){
        return $this->belongsTo('App\Models\ProblemArea', 'problem_area_id');
    }

    public function child_problem_area(){

    	return $this->belongsTo(
    		'App\Models\ProblemArea',
    		'child_problem_area_id'
    	);
    	
    }

     	 

}
