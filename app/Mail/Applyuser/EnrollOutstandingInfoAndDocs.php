<?php

namespace App\Mail\Applyuser;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use \App\Models\Enrollment;
use \App\Models\StudentRequirementMap;

class EnrollOutstandingInfoAndDocs extends Mailable{

  use Queueable, SerializesModels;
  public $enroll, $lead, $requirements, $info, $apply_app, $subject;

  public function __construct(Enrollment $enroll, $args=[]){

    $this->enroll=$enroll;
    $this->apply_app=$enroll->sams_apply_status;
    $this->lead=$enroll->lead;
    $this->info=$args;

    $this->info['information_requirements']=StudentRequirementMap::where([
        'group_id'=>3,
        'enrollment_id'=>$enroll->id,
        ['need_upload', '!=', 1]
    ])->where(function($q){
      $q->where('completed', 0)->orWhereNull('completed');
    })->whereNull(
      'enrollment_condition_id'
    )->get();

    $this->info['document_requirements']=StudentRequirementMap::where([
        'group_id'=>3,
        'enrollment_id'=>$enroll->id,
        'need_upload'=>1
    ])->where(function($q){
      $q->where('completed', 0)->orWhereNull('completed');
    })->whereNull(
      'enrollment_condition_id'
    )->get();

    $this->subject="SAMS Apply Ref: {$this->apply_app->sams_ref} - {$this->lead->given_name} {$this->lead->family_name} - We are waiting for further information / documents.";

  }

  public function build(){

    $view=$this->view(
      'email.applyuser.enroll_outstanding_info_and_docs'
    )->subject($this->subject);

    $from_email=env(
      'APPLY_NOTIFICATION_EMAIL',
      'apply-notification@samsglobal.co.uk'
    );

    $from_name=env(
      'APPLY_NOTIFICATION_EMAIL_NAME',
      'SAMS Apply Notification'
    );

    $view->from(
      $from_email, $from_name
    );

    if(cn($this, 'lead.supervisor', NULL)){
      $view->replyTo(
        $this->lead->supervisor->email,
        $this->lead->supervisor->name
      );
    }

    return $view;

  }

}
