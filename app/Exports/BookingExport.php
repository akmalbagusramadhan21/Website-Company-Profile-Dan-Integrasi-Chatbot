<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BookingExport implements FromQuery, WithHeadings, WithMapping
{
    public function query()
    {
        return Booking::query()->latest();
    }

    public function headings(): array
    {
        return ['ID', 'Nama', 'Email', 'HP', 'Alamat', 'Layanan', 'Harga', 'Pembayaran', 'Catatan', 'Status', 'Tanggal'];
    }

    public function map($b): array
    {
        return [
            $b->id,
            $b->name,
            $b->email,
            $b->phone,
            $b->address,
            $b->service,
            $b->price,
            $b->payment_method,
            $b->notes,
            $b->status,
            $b->created_at?->format('d/m/Y H:i'),
        ];
    }
}
