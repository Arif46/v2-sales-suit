<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;
use \App\Models\Lead;
use \App\Models\Enrollment;

class OfferHolderEnrollmentConditionalOffer extends Mailable{

    use Queueable, SerializesModels;

    public $agent, $lead, $contact, $subject, $enrollment, $info;

    public function __construct(Agent $agent, Enrollment $enrollment){

        $lead=$enrollment->lead;
        $this->agent=$agent;
        $this->lead=$lead;
        $this->enrollment=$enrollment;

        //$institute=cn($enrollment, 'university.name', 'Not Specified');
        
        $contacts=json_decode(cn($lead, 'office.contact_details', []), TRUE);

        if(isset($contacts['phone_code']) && isset($contacts['phone'])){

            $this->contact=$contacts['phone_code'].' '.$contacts['phone'];

        }elseif(isset($contacts['mob_code']) && isset($contacts['mobile'])){

            $this->contact=$contacts['mob_code'].' '.$contacts['mobile'];

        }else $this->contact='Not Specified';

        //$this->subject="{$lead->query_number}_{$lead->given_name} {$lead->family_name}_{$institute}_Conditional Offer";
        
        $this->subject="Notification From ".cn($lead, 'company.name', 'Not Specified');

        $this->info['header']="Conditional Offer Notification";
        $this->info['office_contacts']=json_decode(cn($lead, 'office.contact_details', '{}'), TRUE);

    }

    public function build(){

        return $this->view(
            'email.offer_holder_enrollment_conditional_offer'
        )->subject($this->subject);

    }

}
