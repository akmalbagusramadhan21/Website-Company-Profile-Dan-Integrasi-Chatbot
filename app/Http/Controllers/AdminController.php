<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Exports\BookingExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingStatusMail;
use App\Support\Telegram;
use Carbon\Carbon;

class AdminController extends Controller
{
    // Proteksi admin ditangani middleware 'admin' di routes/web.php.

    public function index(Request $request)
    {
        $query = Booking::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                  ->orWhere('service', 'like', '%'.$search.'%');
            });
        }

        if (in_array($request->status, ['pending', 'selesai', 'ditolak'], true)) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(5)->withQueryString();

        $total   = Booking::count();
        $pending = Booking::where('status', 'pending')->count();
        $selesai = Booking::where('status', 'selesai')->count();
        $ditolak = Booking::where('status', 'ditolak')->count();

        // Grafik per bulan — portable (MySQL & SQLite).
        $chart = Booking::select(
                DB::raw('COUNT(*) as total'),
                DB::raw('MIN(created_at) as bulan_ref')
            )
            ->groupBy(DB::raw(
                DB::connection()->getDriverName() === 'sqlite'
                    ? "strftime('%m', created_at)"
                    : 'MONTH(created_at)'
            ))
            ->orderBy('bulan_ref')
            ->get()
            ->mapWithKeys(fn ($row) => [(int) Carbon::parse($row->bulan_ref)->format('n') => $row->total]);

        return view('admin.dashboard', compact(
            'bookings',
            'total',
            'pending',
            'selesai',
            'ditolak',
            'chart'
        ));
    }

    public function updateStatus(Request $request, $id, $status)
    {
        if (!in_array($status, ['pending', 'selesai', 'ditolak'], true)) {
            return back()->with('error', 'Status tidak valid!');
        }

        $booking = Booking::findOrFail($id);
        $booking->status = $status;
        $booking->save();

        $statusText = match ($status) {
            'selesai' => '✅ DISETUJUI',
            'ditolak' => '❌ DITOLAK',
            default   => '⏳ PENDING',
        };

        Telegram::send(
            "📢 UPDATE BOOKING\n\n".
            "👤 Nama: {$booking->name}\n".
            "📱 HP: {$booking->phone}\n".
            "🛠️ Layanan: {$booking->service}\n".
            "💰 Harga: Rp ".number_format($booking->price, 0, ',', '.')."\n\n".
            "📌 Status: {$statusText}"
        );

        if (!empty($booking->email)) {
            Mail::to($booking->email)->send(new BookingStatusMail($booking, $status));
        }

        return back()->with('success', 'Status berhasil diubah!');
    }

    public function updateStatusAjax($id, $status)
    {
        if (!in_array($status, ['pending', 'selesai', 'ditolak'], true)) {
            return response()->json(['ok' => false], 422);
        }

        $booking = Booking::findOrFail($id);
        $booking->status = $status;
        $booking->save();

        return response()->json(['ok' => true, 'status' => $status]);
    }

    public function export()
    {
        return Excel::download(new BookingExport, 'booking.xlsx');
    }
}
