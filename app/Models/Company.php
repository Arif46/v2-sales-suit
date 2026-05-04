<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model{

	use SoftDeletes;

	protected $guarded=['id'];

	public function supervisor(){
		return $this->hasOne('App\Models\CompanyAccountManager', 'company_id')->where('type','Supervisor');
	}

	public function white_labling(){
		return $this->hasOne('App\Models\CompanyWhiteLabelling', 'company_id');
	}

	public function assistances(){
		return $this->hasMany('App\Models\CompanyAccountManager', 'company_id')->where('type','Assistance');
	}
	public function offices(){
		return $this->hasMany('App\Models\Office', 'company_id');
	}

	/*public function offices_country_id(){
		return $this->hasMany('App\Models\Office', 'company_id')->pluck('country_id')->toArray();
	}*/
	
	public function company_country(){
		return $this->belongsTo('App\Models\Country', 'country_id');
	}

	public function company_calling_code(){
		return $this->belongsTo('App\Models\Country', 'business_contact_country_id');
	}

	public function agents(){
		return $this->hasMany('App\Models\Agent', 'company_id');
	}
	public function active_user(){
		return $this->hasMany('App\Models\Agent', 'company_id')->where('status',1)->where('type',1);
	}
	public function inactive_user(){
		return $this->hasMany('App\Models\Agent', 'company_id')->where('status',0);
	}

	public function channels(){
		return $this->belongsToMany('App\Models\Channel');
	}

	public function crm_channels(){

		return $this->belongsToMany(
			'App\Models\Crm_Channel',
			'company_crm_channel',
			'company_id',
			'crm_channel_id'
		);

	}

	public function task_categories(){

		return $this->belongsToMany(
			'App\Models\TaskCategory',
			'company_task_category',
			'company_id',
			'task_category_id'
		)->orderBy('name','ASC');

	}

	public function event_types(){

		return $this->belongsToMany(
			'App\Models\EventType',
			'company_event_type',
			'company_id',
			'event_type_id'
		);

	}

	public function contact_preferences(){

		return $this->belongsToMany(
			'App\Models\ContactPreference',
			'company_contact_preference',
			'company_id',
			'contact_preference_id'
		);

	}

	public function market_categories(){

		return $this->belongsToMany(
			'App\Models\MarketCategory',
			'company_market_category',
			'company_id',
			'market_category_id'
		);

	}

	public function services(){
		return $this->belongsToMany('App\Models\Service');
	}

	public function nationalities(){

		return $this->belongsToMany(
			'App\Models\Country',
			'nationalities',
			'company_id',
			'country_id'
		);

	}

	public function market_countries(){

		return $this->belongsToMany(
			'App\Models\Country',
			'market_countries',
			'company_id',
			'country_id'
		)->orderBy('name', 'ASC');

	}

	/*
    public function agent_universities(){

        return $this->belongsToMany(
            'App\Models\University',
            'agent_universities',
            'company_id',
            'university_id'
        );

    }
    */

    public function agent_universities(){

        return $this->hasMany(
            'App\Models\AgentUniversity',
            'company_id'
        )->whereNull('uni_group_id');

    }

    public function agent_group_universities(){

        return $this->hasMany(
            'App\Models\AgentUniversity',
            'company_id'
        )->whereNotNull('uni_group_id');

    }

    public function agent_uni_agreements(){

    	return $this->hasMany(
    		'App\Models\AgentUniAgreement',
    		'company_id'
    	);

    }
    public function company_agreements(){

    	return $this->hasMany(
    		'App\Models\CompanyAgreement',
    		'company_id'
    	)->orderBy('id','DESC');

    }
    public function company_agreement_last(){

    	return $this->hasOne(
    		'App\Models\CompanyAgreement',
    		'company_id'
    	)->where('end_date','>=',now()->toDateString())->orderBy('end_date','DESC');

    }

    public function company_due_invoice_last(){

    	return $this->hasOne(
    		'App\Models\SamsInvoice',
    		'company_id'
    	)->where('payment_status','Due')->orderBy('id','DESC');

    }
    public function company_storage_uses(){
    	return $this->hasMany(
    		'App\Models\AwsMedia',
    		'company_id'
    	)->select('size');

    }

	public function storage_uses(){
    	return $this->hasMany('App\Models\AwsMedia','company_id');
    }

    public function setup_status(){
		return $this->hasOne('App\Models\InitialSetupStatus', 'company_id');
	}

	public function com_agents(){
		return $this->hasMany('App\Models\Agent', 'company_id')->where('primary',1);
	}

	public function primary_user(){
		return $this->hasOne('App\Models\Agent', 'company_id')->where('primary',1)->orderBy('id', 'ASC')->limit(1);
	}

	public function mail_sent_last_month(){
		return $this->hasMany('App\Models\MailCounter', 'company_id')->whereYear('created_at',now()->format('Y'))->whereMonth('created_at',now()->format('m'));
	}

	public function logo(){
		return $this->belongsTo('App\Models\Media', 'logo_media_id');
	}
	public function package(){
		return $this->belongsTo('App\Models\Package', 'membership');
	}
	public function company_package(){
		return $this->hasOne('App\Models\CompanyPackage','company_id', 'id')->orderBy('id','DESC');
	}
	public function company_package_current(){
		return $this->hasOne('App\Models\CompanyPackage','company_id', 'id')->where('billing_year','=',now()->format('Y'))->where('billing_month','=',now()->format('m'))->orderBy('id','DESC');
	}

	public function requested(){
		return $this->belongsTo('App\Models\Admin', 'requested_by');
	}

	public function franchise(){
		return $this->belongsTo('App\Models\FranchiseCompany', 'franchise_id');
	}

	public function company_paid_invoice_last(){

    	return $this->hasOne(
    		'App\Models\SamsInvoice',
    		'company_id'
    	)->where('payment_status','Paid')->orderBy('id','DESC');

    }


    public function open_token(){
		return $this->hasMany('App\Models\ManageTicket', 'company_id')->where('status','!=','close')->where('status','!=','fixed')->orderBy('id','DESC');
	}

	public function complete_token(){
		return $this->hasMany('App\Models\ManageTicket', 'company_id')->where('status','!=','open')->where('status','!=','assigned')->where('status','!=','in_process')->orderBy('id','DESC')->take(5);
	}


	public function email_verified(){
		return $this->belongsTo('App\Models\Agent','company_id');
	}

	public function last_login(){
		return $this->hasOne('App\Models\LoginRecords', 'company_id')->orderBy('id','desc')->limit(1);
	}

	public function apply_agreement(){
		return $this->hasOne('App\Models\ApplyAgentAgreement', 'company_id')->orderBy('id','desc');
	}

	public function email_counter(){

        return $this->hasMany('App\Models\MailCounter', 'company_id');
        
    }

	public function company_leads_statistics(){

        return $this->hasMany('App\Models\AgentMonthlyLeadStatistics', 'company_id')->orderBy('id', 'DESC')->limit(6);
        
    }

	public function company_leads(){

        return $this->hasMany('App\Models\AgentLeadStatistics', 'company_id');
        
    }

	public function aws_logo(){
    	return $this->belongsTo('App\Models\AwsMedia','aws_logo_id');
    }


	public function company_paid_invoices(){

    	return $this->hasMany(
    		'App\Models\SamsInvoice',
    		'company_id'
    	)->where('payment_status','Paid')->orderBy('id','DESC');

    }

	public function renewal_remarks(){

    	return $this->hasOne(
    		'App\Models\CompanyRenewalRemarks',
    		'company_id'
    	)->orderBy('id','DESC');

    }

	public function renewal_all_remarks(){

    	return $this->hasMany(
    		'App\Models\CompanyRenewalRemarks',
    		'company_id'
    	);

    }


	public function company_invoices(){

    	return $this->hasMany(
    		'App\Models\SamsInvoice',
    		'company_id'
    	)->whereIn('package_id',[2,3,6])->whereIn('payment_status',['Paid','Due'])->orderBy('id','DESC');

    }

	public function company_invoice_last(){

    	return $this->hasOne(
    		'App\Models\SamsInvoice',
    		'company_id'
    	)->whereIn('package_id',[2,3,6])->whereIn('payment_status',['Paid','Due'])->orderBy('id','DESC');

    }

	public function main_agents(){
		return $this->hasMany('App\Models\Agent', 'company_id')->whereNUll('deleted_at')->where('type', 1);
	}


	// public function leads(){
	// 	return $this->hasMany('App\Models\Lead', 'company_id')->whereNull('deleted_at');
	// }

	// public function leadsCount(){
	// 	return $this->leads()->count();
	// }

}
