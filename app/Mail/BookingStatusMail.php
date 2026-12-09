<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class BookingStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $status;

    /**
     * Create a new message instance.
     */
    public function __construct($booking, $status)
    {
        $this->booking = $booking;
        $this->status = $status;
    }

    /**
     * Build the message.
     */
    public function build()
{
    $invoiceNumber = 'INV-' . str_pad($this->booking->id, 5, '0', STR_PAD_LEFT);
    $date = Carbon::parse($this->booking->created_at)->format('d M Y');

    $pdf = Pdf::loadView('invoice.pdf', [
        'booking' => $this->booking,
        'invoiceNumber' => $invoiceNumber,
        'date' => $date
    ]);

    return $this->subject('Status Booking Anda')
        ->view('emails.booking_status')
        ->attachData($pdf->output(), $invoiceNumber . '.pdf');
}
}