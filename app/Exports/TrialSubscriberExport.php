<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class TrialSubscriberExport implements FromView
{
    protected $listData=[];

    public function __construct($data){
        $this->listData = $data;
    }

    public function view(): View
    {
        // dd($this->listData);
        return view('exports.trial_subscriber_export', [
            'listData' => $this->listData
        ]);
    }
}