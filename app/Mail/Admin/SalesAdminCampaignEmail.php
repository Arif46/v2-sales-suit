<?php

namespace App\Mail\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\BatchEmail;

class SalesAdminCampaignEmail extends Mailable{

    use Queueable, SerializesModels;

    public $batch_email, $sections, $info;

    public function __construct(BatchEmail $batch_email, Array $info=[]){
        $this->batch_email=$batch_email;
        $this->sections=$batch_email->sections;
        $this->info=$info;
        // dd($this->sections);
        
    }

    public function build(){

        return $this->view('email.sams_email.sales_admin_campaign_email');

    }
}
