<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\ServicePrices;
use App\Support\Telegram;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255'],
            'phone'          => ['required', 'string', 'max:30'],
            'address'        => ['required', 'string', 'max:500'],
            'service'        => ['required', 'string', 'max:100'],
            'print_type'     => ['nullable', 'in:'.implode(',', array_keys(ServicePrices::PRINT))],
            'qty'            => ['nullable', 'integer', 'min:1', 'max:9999'],
            'payment_method' => ['required', 'in:Cash,QRIS'],
            'notes'          => ['nullable', 'string', 'max:1000'],
            'payment_proof'  => ['nullable', 'image', 'max:2048'],
        ]);

        // Harga dihitung server, bukan dari hidden input klien.
        $isPrint = ($data['print_type'] ?? null) !== null;
        $price = $isPrint
            ? ServicePrices::print($data['print_type'], (int) ($data['qty'] ?? 1))
            : ServicePrices::service($data['service']);

        if ($price <= 0) {
            return back()->withErrors(['service' => 'Layanan tidak valid.'])->withInput();
        }

        $file = $request->hasFile('payment_proof')
            ? $request->file('payment_proof')->store('payments', 'public')
            : null;

        $booking = Booking::create([
            'user_id'        => auth()->id(),
            'name'           => $data['name'],
            'email'          => $data['email'],
            'phone'          => $data['phone'],
            'address'        => $data['address'],
            'service'        => $data['service'],
            'price'          => $price,
            'payment_method' => $data['payment_method'],
            'notes'          => $data['notes'] ?? null,
            'payment_proof'  => $file,
        ]);

        Telegram::send(
            "ðŸ“© Booking Baru!\n\n".
            "ðŸ‘¤ Nama: {$booking->name}\n".
            "ðŸ“± HP: {$booking->phone}\n".
            "ðŸ“ Alamat: {$booking->address}\n".
            "ðŸ› ï¸ Layanan: {$booking->service}\n".
            "ðŸ’° Harga: Rp ".number_format($booking->price, 0, ',', '.')."\n".
            "ðŸ’³ Pembayaran: {$booking->payment_method}",
            $file ? storage_path('app/public/'.$file) : null
        );

        return redirect('/booking')->with('success', 'Booking berhasil!');
    }
}
