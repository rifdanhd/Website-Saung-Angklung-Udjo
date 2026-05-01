<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingTicket;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingTicketController extends Controller
{
    // ── Definisi tiket (mapping select form → kolom DB) ──────────────────
    const TICKET_TYPES = [
        'dewasa'       => ['col' => 'jumlah_tiket_dewasa',       'label' => 'Domestik — Dewasa'],
        'anak'         => ['col' => 'jumlah_tiket_anak',         'label' => 'Domestik — Anak'],
        'manca_dewasa' => ['col' => 'jumlah_tiket_manca_dewasa', 'label' => 'Mancanegara — Dewasa'],
        'manca_anak'   => ['col' => 'jumlah_tiket_manca_anak',   'label' => 'Mancanegara — Anak'],
    ];

    // ── Index ─────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = BookingTicket::query();

        // Search
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama',          'like', "%{$q}%")
                    ->orWhere('email',        'like', "%{$q}%")
                    ->orWhere('booking_code', 'like', "%{$q}%")
                    ->orWhere('no_hp',        'like', "%{$q}%");
            });
        }

        // Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Date preset
        if ($request->filled('preset')) {
            [$from, $to] = match ($request->preset) {
                'today'      => [today(), today()],
                'week'       => [now()->startOfWeek(), now()->endOfWeek()],
                'month'      => [now()->startOfMonth(), now()->endOfMonth()],
                'last_month' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
                default      => [null, null],
            };
            if ($from) $query->whereBetween('tanggal_kunjungan', [$from, $to]);

        } else {
            if ($request->filled('date_from')) {
                $query->whereDate('tanggal_kunjungan', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('tanggal_kunjungan', '<=', $request->date_to);
            }
        }

        // Sort
        match ($request->get('sort_by', 'created_desc')) {
            'created_asc'     => $query->oldest(),
            'visit_date_asc'  => $query->orderBy('tanggal_kunjungan'),
            'visit_date_desc' => $query->orderByDesc('tanggal_kunjungan'),
            'total_desc'      => $query->orderByDesc('total_harga'),
            'total_asc'       => $query->orderBy('total_harga'),
            default           => $query->latest(),
        };

        // Per page
        $perPage = in_array((int) $request->per_page, [10, 25, 50, 100])
                   ? (int) $request->per_page : 20;

        $bookings = $query->paginate($perPage)->withQueryString();

        // Stats
        $revenueBuilanIni  = BookingTicket::whereIn('status', ['confirmed', 'completed'])
                                ->whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->sum('total_harga');

        $revenueBulanLalu  = BookingTicket::whereIn('status', ['confirmed', 'completed'])
                                ->whereMonth('created_at', now()->subMonth()->month)
                                ->whereYear('created_at', now()->subMonth()->year)
                                ->sum('total_harga');

        $revenueTrend = $revenueBulanLalu > 0
            ? round((($revenueBuilanIni - $revenueBulanLalu) / $revenueBulanLalu) * 100)
            : null;

        $stats = [
            'revenue'       => 'Rp ' . number_format(
                                    BookingTicket::whereIn('status', ['confirmed', 'completed'])->sum('total_harga'),
                                    0, ',', '.'
                                ),
            'revenue_trend' => $revenueTrend,
            'total'         => BookingTicket::count(),
            'total_today'   => BookingTicket::whereDate('created_at', today())->count(),
            'pending'       => BookingTicket::where('status', 'pending')->count(),
            'confirmed'     => BookingTicket::where('status', 'confirmed')->count(),
            'completed'     => BookingTicket::where('status', 'completed')->count(),
            'cancelled'     => BookingTicket::where('status', 'cancelled')->count(),
        ];

        return view('admin.booking-tickets.index', compact('bookings', 'stats'));
    }

    // ── Store ─────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|max:120',
            'phone'        => 'required|string|max:30',
            'city'         => 'nullable|string|max:100',
            'visit_date'   => 'required|date',
            'session_time' => 'required|string|max:60',
            'tickets'      => 'required|array|min:1',
            'tickets.*.id' => 'required|string|in:dewasa,anak,manca_dewasa,manca_anak',
            'tickets.*.qty'=> 'required|integer|min:1',
            'promo_code'   => 'nullable|string|max:30',
            'status'       => 'required|in:pending,confirmed,completed,cancelled',
            'notes'        => 'nullable|string',
        ]);

        // Hitung qty per jenis tiket
        $qtys = [
            'jumlah_tiket_dewasa'       => 0,
            'jumlah_tiket_anak'         => 0,
            'jumlah_tiket_manca_dewasa' => 0,
            'jumlah_tiket_manca_anak'   => 0,
        ];

        foreach ($data['tickets'] as $ticket) {
            $col = self::TICKET_TYPES[$ticket['id']]['col'];
            $qtys[$col] += (int) $ticket['qty'];
        }

        // Hitung total harga
        $subtotal = ($qtys['jumlah_tiket_dewasa']       * BookingTicket::PRICES['dewasa'])
                  + ($qtys['jumlah_tiket_anak']         * BookingTicket::PRICES['anak'])
                  + ($qtys['jumlah_tiket_manca_dewasa'] * BookingTicket::PRICES['manca_dewasa'])
                  + ($qtys['jumlah_tiket_manca_anak']   * BookingTicket::PRICES['manca_anak']);

        BookingTicket::create(array_merge($qtys, [
            'booking_code'      => BookingTicket::generateCode(),
            'nama'              => $data['name'],
            'email'             => $data['email'],
            'no_hp'             => $data['phone'],
            'kota'              => $data['city'],
            'tanggal_kunjungan' => $data['visit_date'],
            'session_id'        => 'reg',
            'session_time'      => $data['session_time'],
            'promo_code'        => $data['promo_code'],
            'discount_amount'   => 0,
            'subtotal'          => $subtotal,
            'total_harga'       => $subtotal,
            'status'            => $data['status'],
        ]));

        return back()->with('success', 'Booking baru berhasil ditambahkan.');
    }

    // ── Update Status (dropdown di tabel) ─────────────────────────────────

    public function updateStatus(Request $request, BookingTicket $bookingTicket)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $bookingTicket->update(['status' => $request->status]);

        return back()->with('success',
            "Status booking #{$bookingTicket->booking_code} diperbarui ke «{$bookingTicket->statusLabel()}»."
        );
    }

    // ── Bulk Update Status ────────────────────────────────────────────────

    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array',
            'ids.*'  => 'integer|exists:booking_tickets,id',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $count = BookingTicket::whereIn('id', $request->ids)
                              ->update(['status' => $request->status]);

        return back()->with('success', "{$count} booking berhasil diperbarui statusnya.");
    }

    // ── Destroy ───────────────────────────────────────────────────────────

    public function destroy(BookingTicket $bookingTicket)
    {
        $code = $bookingTicket->booking_code;
        $bookingTicket->delete();

        return back()->with('success', "Booking #{$code} berhasil dihapus.");
    }

    // ── Bulk Destroy ──────────────────────────────────────────────────────

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:booking_tickets,id',
        ]);

        $count = BookingTicket::whereIn('id', $request->ids)->delete();

        return back()->with('success', "{$count} booking berhasil dihapus.");
    }

    // ── Export PDF ────────────────────────────────────────────────────────

    public function exportPdf(Request $request)
    {
        return back()->with('error', 'Fitur export PDF belum tersedia.');
    }
}