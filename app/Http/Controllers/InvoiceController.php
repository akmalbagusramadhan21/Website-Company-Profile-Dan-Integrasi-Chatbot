<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function download(Booking $booking)
    {
        // Hanya pemilik booking / admin.
        abort_unless(
            auth()->id() === $booking->user_id || auth()->user()->role === 'admin',
            403
        );

        $invoiceNumber = 'INV-'.str_pad($booking->id, 5, '0', STR_PAD_LEFT);
        $date = Carbon::parse($booking->created_at)->format('d M Y');

        $pdf = Pdf::loadView('invoice.pdf', [
            'booking' => $booking,
            'invoiceNumber' => $invoiceNumber,
            'date' => $date,
        ]);

        return $pdf->download($invoiceNumber.'.pdf');
    }
}
