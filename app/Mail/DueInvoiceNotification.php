<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class DueInvoiceNotification extends Mailable{

    use Queueable, SerializesModels;

    public $subject, $invoice, $company, $to_email=NULL, $info=[];

    public function __construct(\App\Models\SamsInvoice $invoice, $info=[]){

        $this->info=array_merge($this->info, $info);

        $this->invoice=$invoice;
        $this->subject="Your Invoice #{$invoice->invoice_no}.";
        $this->company=$invoice->company;
        $this->info['invoice_date']=dDate($invoice->invoice_date);

        $agent_admin=model('Agent')::where([
            'status'=>1,
            'primary'=>1,
            'company_id'=>$invoice->company_id
        ])->first();

        if($agent_admin) $this->to_email=$agent_admin->email;
        
    }

    public function build(){

        return $this->from(
            'sales@samscrm.co.uk'
        )->view(
            'email.sams_email.due_invoice_notification'
        )->attach(public_path("/static/sams-invoice-{$this->invoice->id}.pdf"), [
            'as' => 'due-invoice.pdf',
            'mime' => 'application/pdf',
        ]);

    }
}
