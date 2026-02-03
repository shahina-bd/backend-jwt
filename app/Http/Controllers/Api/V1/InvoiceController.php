<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function print(){  


        $date = date('Y-m-d H:i:s');

        $pdf = Pdf::loadView('invoice.print.invoice', compact('date'));

        return $pdf->stream('Ostad-invoice.pdf');

    }
}
