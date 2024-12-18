<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;

class InvoicePdf implements FromView
{
    protected $invoice;

    function __construct($invoice) {
        $this->invoice = $invoice;
    }

    public function view(): View
    {
        return view('exports.invoice_pdf',['invoice' => $this->invoice]);
    }
}