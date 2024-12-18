<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Enrollment as Enroll;
use App\Mail\Applyuser\EnrollOutstandingDocument;
use App\Mail\Applyuser\EnrollOutstandingInfo;
use App\Mail\Applyuser\EnrollOutstandingInfoAndDocs;

class MailTestController extends Controller{

  public function index($name=NULL){

        //abort(404);

 
    if($name=="crm_agent_password_reset_email"){

      $agent=model('Agent')::first();
      $mail=new \App\Mail\AgentPasswordResetLink($agent);
 

    }elseif($name=="member_signup_confirmation"){

      $agent=model('Agent')::first();
      $mail=new \App\Mail\MemberSignupConfirmation($agent);

    }elseif($name=="crm_contact_us"){

      $info=(Object) [
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'email_address' => 'example@gmail.com',
        'phone' => '019191919191',
        'country' => 'Bangladesh',
        'purpose' => 'Technical Problem',
        'security_addition' => '8',
        'message' => 'Contact Us
        Please get in touch we\'ll get back to you.',
      ];

      $mail=new \App\Mail\ContactUs($info);

    }elseif($name=="crm_lead_registration"){

      $lead=model('Lead')::find(751);

      $mail=new \App\Mail\LeadRegistration(
          $lead, ['send_password_reset_link'=>TRUE]
      );

    }elseif($name=="crm_lead_outstanding_information"){ 
 
      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751); 

      $email_extra_args=[
          'header'=>email_subject('outstanding_information'),
          'send_password_reset_link'=>TRUE
      ];
      
      $mail=new \App\Mail\LeadOutstandingInformation($agent, $lead, $email_extra_args);

 
    }elseif($name=="crm_lead_outstanding_document"){
  
      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('outstanding_document'),
          'send_password_reset_link'=>TRUE
      ];
      
      $mail=new \App\Mail\LeadOutstandingDocument(
        $agent, $lead, $email_extra_args
      );

 
    }elseif($name=="crm_lead_outstanding_both_information_and_document"){
 

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('outstanding_both_information_and_document'),
          'send_password_reset_link'=>TRUE
      ];
      
      $mail=new \App\Mail\LeadOutstandingInfoAndDocs(
        $agent, $lead, $email_extra_args
      );

    }elseif($name=="crm_lead_outstanding_payment"){

      //outstanding_payment

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);
 
      $email_extra_args=[
          'header'=>email_subject('outstanding_payment'),
          'send_password_reset_link'=>TRUE
      ]; 

      $mail=new \App\Mail\LeadOutstandingPayment(
        $agent,
        $lead,
        ['Western Union', 'PayPal'],
        'Transfer account descriptiion',
        $email_extra_args
      );

    }elseif($name=="crm_lead_acknowledge_information"){

      //acknowledge_information

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('acknowledge_information'),
          'send_password_reset_link'=>TRUE
      ];

      $mail=new \App\Mail\LeadAcknowledgeInformation($agent, $lead, $email_extra_args);

    }elseif($name=="crm_lead_acknowledge_document"){

      //acknowledge_document

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('acknowledge_document'),
          'send_password_reset_link'=>TRUE
      ];

      $mail=new \App\Mail\LeadAcknowledgeDocument(
        $agent, $lead, $email_extra_args
      );

    }elseif($name=="crm_lead_acknowledge_both_info_and_docs"){

      //acknowledge_both_info_and_docs

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('acknowledge_both_info_and_docs'),
          'send_password_reset_link'=>TRUE
      ];

      $mail=new \App\Mail\LeadAcknowledgeInfoAndDocs($agent, $lead, $email_extra_args);

    }elseif($name=="crm_lead_acknowledge_partial_info_and_docs"){

      //acknowledge_partial_info_and_docs

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('acknowledge_partial_info_and_docs'),
          'send_password_reset_link'=>TRUE
      ];

      $mail=new \App\Mail\LeadAcknowledgePartialInfoAndDocs($agent, $lead, $email_extra_args);

    }elseif($name=="crm_lead_acknowledge_payment"){

      //acknowledge_payment

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('acknowledge_payment'),
          'send_password_reset_link'=>TRUE
      ];

      $mail=new \App\Mail\LeadAcknowledgePayment($agent, $lead, $email_extra_args);

    }elseif($name=="crm_lead_all_preference_summary"){

      //all_preference_summary

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('all_preference_summary'),
          'send_password_reset_link'=>TRUE
      ];

      $mail=new \App\Mail\AllPreferenceSummary($agent, $lead, $email_extra_args);

    }elseif($name=="crm_lead_specific_preference_summary"){

      //specific_preference_summary

      $agent=model('Agent')::first();
      $lead=model('Lead')::find(751);

      $email_extra_args=[
          'header'=>email_subject('specific_preference_summary'),
          'send_password_reset_link'=>TRUE
      ];

      $lead_admissions=model('Enrollment')::first();
      
      $mail=new \App\Mail\SpecificPreferenceSummary(
          $agent, $lead, $lead_admissions, $email_extra_args
      );

    }elseif($name=="crm_enroll_application_sent"){

      //application_sent

      $email_extra_args=[
          'header'=>email_subject('application_sent')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();
      
      $mail=new \App\Mail\EnrollmentApplicationSent($agent, $enroll, $email_extra_args);

    }elseif($name=="crm_enroll_conditional_offer"){

      //conditional_offer

      $email_extra_args=[
          'header'=>email_subject('conditional_offer')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentConditionalOffer($agent, $enroll, $email_extra_args);

    }elseif($name=="crm_enroll_unconditional_offer"){

      //unconditional_offer

      $email_extra_args=[
          'header'=>email_subject('unconditional_offer')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentUnconditionalOffer($agent, $enroll, $email_extra_args);

    }elseif($name=="crm_enroll_application_rejected"){

      //application_rejected

      $email_extra_args=[
          'header'=>email_subject('application_rejected')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentApplicationRejected($agent, $enroll, $email_extra_args);

    }elseif($name=="crm_enroll_defer_request_sent"){

      //defer_request_sent

      $email_extra_args=[
          'header'=>email_subject('defer_request_sent')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentDeferRequestSent(
        $agent, $enroll, $email_extra_args
      );

    }elseif($name=="crm_enroll_cas_request_sent"){

      //cas_request_sent

      $email_extra_args=[
          'header'=>email_subject('defer_request_sent')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentCASRequestSent(
        $agent, $enroll, $email_extra_args
      );

    }elseif($name=="crm_enroll_cas_received"){

      //cas_received

      $email_extra_args=[
          'header'=>email_subject('cas_received')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentCASReceived(
        $agent, $enroll, $email_extra_args
      );

    }elseif($name=="crm_enroll_defer_invitation"){

      //enrollment_defer_invitation

      $email_extra_args=[
          'header'=>email_subject('enrollment_defer_invitation')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentDeferInvitation(
        $agent, $enroll, $email_extra_args
      );

    }elseif($name=="crm_enroll_pre_sessional_invitation"){

      //enrollment_pre_sessional_invitation

      $email_extra_args=[
          'header'=>email_subject('enrollment_pre_sessional_invitation')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentPreSessionalInvitation(
        $agent, $enroll, $email_extra_args
      );

    }elseif($name=="crm_enroll_application_terminated"){

      //application_terminated

      $email_extra_args=[
          'header'=>email_subject('application_terminated')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentApplicationTerminated(
        $agent, $enroll, $email_extra_args
      );

    }elseif($name=="crm_enroll_application_withdrawn"){

      //application_withdrawn

      $email_extra_args=[
          'header'=>email_subject('application_withdrawn')
      ];

      $agent=model('Agent')::first();
      $enroll=model('Enrollment')::first();

      $mail=new \App\Mail\EnrollmentApplicationWithdrawn(
        $agent, $enroll, $email_extra_args
      );

    }elseif($name=="due_sams_invoice"){

      $mail=new \App\Mail\DueInvoiceNotification(model('SamsInvoice')::find(1));

    }elseif($name=="enroll_outstanding_document"){

     $enroll=Enroll::find(10043);

     $mail=new EnrollOutstandingDocument($enroll);

   }elseif($name=="enroll_outstanding_info"){

     $enroll=Enroll::find(10043);

     $mail=new EnrollOutstandingInfo($enroll);

   }elseif($name=="enroll_outstanding_info_and_docs"){

     $enroll=Enroll::find(10043);

     $mail=new EnrollOutstandingInfoAndDocs($enroll);

   }elseif($name=="paid_sams_invoice"){

    $mail=new \App\Mail\InvoicePaymentNotification(model('SamsInvoice')::find(13));

  }elseif($name=="support_issue_creation"){

    $ticket=model('ManageTicket')::find(1);
    $mail=new \App\Mail\AgentSupportIssueCreation($ticket);

  }elseif($name=="support_issue_fixed"){

    $ticket=model('ManageTicket')::find(1);
    $mail=new \App\Mail\AgentSupportIssueFixed($ticket);

  }elseif($name=="support_issue_closed"){

    $ticket=model('ManageTicket')::find(1);
    $mail=new \App\Mail\AgentSupportIssueClosed($ticket);

  }elseif($name=="demo_booking_submission_email"){

    $demo_booking=model('DemoBooking')::first();
    $mail=new \App\Mail\DemoBooking\DemoBookingSubmissionEmail($demo_booking);

    \Mail::to($mail->to_email)->queue($mail);

  }elseif($name=="demo_booking_submission_admin_email"){

    $demo_booking=model('DemoBooking')::find(1);
    $mail=new \App\Mail\DemoBooking\DemoBookingSubmissionAdminEmail($demo_booking);

            //\Mail::to($mail->to_email)->queue($mail);

  }elseif($name=="demo_booking_confirmation_email"){

    $demo_booking=model('DemoBooking')::find(1);
    $mail=new \App\Mail\DemoBooking\DemoBookingConfirmationEmail($demo_booking);

  }elseif($name=="appointment_notification_to_admin"){

    $appointment=model('Appointment')::find(67); 
    $mail=new \App\Mail\Appointment\AppointmentNotificationToAdmin($appointment);
 

  }elseif($name=="appointment_notification_to_client"){

    $client=model('AppointmentClient')::find(1);
    $mail=new \App\Mail\Appointment\AppointmentNotificationToClient($client);

  }elseif($name=="support_token_assignment"){

    $ticket=model('ManageTicket')::find(16);
    $mail=new \App\Mail\SupportToken\AssignmentNotification($ticket);

  }elseif($name=="admin_batch_email"){
 
    $batch_email=model('BatchEmail')::find(20);
    $mail=new \App\Mail\Admin\AdminBatchEmail($batch_email);
 

  }else dd('No email sepcified.');

  $mail_to=request()->query('mail_to');

  if($mail_to) \Mail::to($mail_to)->send($mail);

  return $mail;

}

}
