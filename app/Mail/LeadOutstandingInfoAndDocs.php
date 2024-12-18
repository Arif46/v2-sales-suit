<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;
use \App\Models\Lead;

class LeadOutstandingInfoAndDocs  extends Mailable{

    use Queueable, SerializesModels;
    public $agent, $lead, $contact, $subject, $requirements, $info;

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

        //$this->subject="{$lead->query_number}_{$lead->given_name} {$lead->family_name}_Document Required";
        
        //$this->subject="Notification From ".cn($lead, 'company.name', 'Not Specified');

        $this->subject="{$lead->given_name} {$lead->family_name} - We are waiting for further information / documents.";

        //$this->info['header']="Information and Document Requirement Notification";

        $this->info['office_contacts']=json_decode(cn($lead, 'office.contact_details', '{}'), TRUE);

        $this->requirements=$lead->requirement_maps()->where([
            'group_id'=>2,
            'need_upload'=>1
        ])->get();

        $this->info['information_requirements']=$lead->requirement_maps()->where([
            'group_id'=>2,
            ['need_upload', '!=', 1]
        ])->get();

        $this->info['document_requirements']=$lead->requirement_maps()->where([
            'group_id'=>2,
            'need_upload'=>1
        ])->get();

        $email_setting=verified_email_setting($lead->office);

        $this->info['from_address']=cn(
            $email_setting, 'sender_email',
            config('mail.from.address', NULL)
        );

        $this->info['from_name']=cn(
            $email_setting, 'sender_name',
            config('mail.from.name', NULL)
        );

        $this->info['reply_to']=lead_mail_reply_to($lead);

    }

    public function build(){

        $view=$this->view(
            'email.lead_outstanding_info_and_docs'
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
