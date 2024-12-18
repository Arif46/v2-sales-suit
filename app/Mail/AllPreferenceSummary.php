<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;
use \App\Models\Lead;

class AllPreferenceSummary extends Mailable{

    use Queueable, SerializesModels;
    public $agent, $lead, $contact, $subject, $info;

    public function __construct(Agent $agent, Lead $lead, $args=[]){

        $this->agent=$agent;
        $this->lead=$lead;
        $this->info=$args;

        $contacts=json_decode(cn($lead, 'office.contact_details', []), TRUE);

        if(isset($contacts['phone_code']) && isset($contacts['phone'])){

            $this->contact=$contacts['phone_code'].' '.$contacts['phone'];

        }elseif(isset($contacts['mob_code']) && isset($contacts['mobile'])){

            $this->contact=$contacts['mob_code'].' '.$contacts['mobile'];

        }else $this->contact='Not Specified';

        //$this->subject="{$lead->query_number}_{$lead->given_name} {$lead->family_name}_Information Received";

        //$this->subject="Notification From ".cn($lead, 'company.name', 'Not Specified');

        //$this->info['header']="All Preference Summary Notification";

        $this->subject="{$lead->given_name} {$lead->family_name} - Admission Summary";

        $this->info['office_contacts']=json_decode(cn($lead, 'office.contact_details', '{}'), TRUE);

        $this->info['lead_admissions']=model('Enrollment')::where(
            'lead_id', $lead->id
        )->where(function($query){
            $query->where('child', 0)->orWhereNull('child');
        })->orderBy(
            'start_date'
        )->get();

        $this->info['from_address']=cn(
            $lead, 'office.email_setting.sender_email',
            config('mail.from.address', NULL)
        );

        $this->info['from_name']=cn(
            $lead, 'office.email_setting.sender_name',
            config('mail.from.name', NULL)
        );

        $this->info['reply_to']=lead_mail_reply_to($lead);

    }

    public function build(){

        $view=$this->view(
            'email.lead_all_preference_summary'
        )->from(
            $this->info['from_address'],
            $this->info['from_name']
        )->subject($this->subject);

        if($this->info['reply_to']){

            $reply_to=$this->info['reply_to'];
            $view->replyTo(
                $reply_to->reply_email,
                $reply_to->reply_name
            );
            
        }

        return $view;

    }
    
}
