<?php

namespace App\Exports;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class UpcomingRenewalsExport implements FromView
{
    protected $listData=[];

    public function __construct($data){
        $this->listData = $data;
    }

    public function view(): View
    {
        // dd($this->listData);
        return view('exports.upcoming_renewals_report', [
            'listData' => $this->listData
        ]);
    }
}