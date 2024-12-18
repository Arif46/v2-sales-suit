<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Agent;
use \App\Models\Lead;
use \App\Models\Enrollment;

class EnrollmentUnconditionalOffer extends Mailable{

    use Queueable, SerializesModels;

    public $agent, $lead, $contact, $subject, $enrollment, $info;

    public function __construct(Agent $agent, Enrollment $enrollment, $args=[]){

        $lead=$enrollment->lead;
        $this->agent=$agent;
        $this->lead=$lead;
        $this->enrollment=$enrollment;
        $this->info=$args;

        $institute=cn($enrollment, 'university.name', 'Not Specified');
        $start_date=$enrollment->start_date;

        $contacts=json_decode(cn($lead, 'office.contact_details', []), TRUE);

        if(isset($contacts['phone_code']) && isset($contacts['phone'])){

            $this->contact=$contacts['phone_code'].' '.$contacts['phone'];

        }elseif(isset($contacts['mob_code']) && isset($contacts['mobile'])){

            $this->contact=$contacts['mob_code'].' '.$contacts['mobile'];

        }else $this->contact='Not Specified';

        //$this->subject="{$lead->query_number}_{$lead->given_name} {$lead->family_name}_{$institute}_Unconditional Offer_{$start_date}";
        //$this->subject="Notification From ".cn($lead, 'company.name', 'Not Specified');

        $this->subject="{$lead->given_name} {$lead->family_name} - Update on your application to {$institute}.";

        //$this->info['header']="Unconditional Offer Notification";
        $this->info['office_contacts']=json_decode(cn($lead, 'office.contact_details', '{}'), TRUE);

        $enroll_offer=model('EnrollmentOffer')::where([
            'enrollment_id'=>$enrollment->id,
            'document_type'=>'unconditional_offer',
            'is_primary'=>1
        ])->first();

        if($enroll_offer && $enroll_offer->aws_media_id){

            $aws_media=model('AwsMedia')::find($enroll_offer->aws_media_id);
            $this->info['attachment']=aws_media_url($aws_media->id);
            $this->info['attachment_name']=named_aws_media($aws_media);

        }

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
            'email.enrollment_unconditional_offer'
        )->from(
            $this->info['from_address'],
            $this->info['from_name']
        )->subject($this->subject);

        if(isset($this->info['attachment'])){

            $view->attach($this->info['attachment'], [
                'as'=>$this->info['attachment_name']
            ]);
            
        }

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
