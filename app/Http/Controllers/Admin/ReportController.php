<?php
// ─────────────────────────────────────────────────────────────
//  FILE: app/Http/Controllers/Admin/ReportController.php
// ─────────────────────────────────────────────────────────────
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\TicketType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 
class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from) : now()->startOfMonth();
        $to   = $request->to   ? Carbon::parse($request->to)   : now()->endOfMonth();
 
        // ── KPI ───────────────────────────────────────────
        $reservations = Reservation::whereBetween('visit_date', [$from, $to]);
 
        $kpi = [
            'total_reservations' => (clone $reservations)->count(),
            'total_revenue'      => (clone $reservations)->confirmed()->sum('grand_total'),
            'total_tickets'      => ReservationItem::whereHas('reservation', fn($q) =>
                                        $q->whereBetween('visit_date', [$from, $to]))->sum('quantity'),
            'total_customers'    => Customer::count(),
            'new_customers'      => Customer::whereBetween('created_at', [$from, $to])->count(),
        ];
 
        // ── Revenue per hari ──────────────────────────────
        $revenuePerDay = Reservation::confirmed()
            ->whereBetween('visit_date', [$from, $to])
            ->selectRaw('DATE(visit_date) as date, SUM(grand_total) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
 
        // ── Tiket terlaris ────────────────────────────────
        $topTickets = ReservationItem::join('reservations', 'reservations.id', '=', 'reservation_items.reservation_id')
            ->join('ticket_types', 'ticket_types.id', '=', 'reservation_items.ticket_type_id')
            ->whereBetween('reservations.visit_date', [$from, $to])
            ->selectRaw('ticket_types.name, SUM(reservation_items.quantity) as qty, SUM(reservation_items.subtotal) as revenue')
            ->groupBy('ticket_types.name')
            ->orderByDesc('qty')
            ->get();
 
        // ── Reservasi per status ──────────────────────────
        $statusBreakdown = Reservation::whereBetween('visit_date', [$from, $to])
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');
 
        // ── Promo usage ───────────────────────────────────
        $promoUsage = Reservation::whereNotNull('promo_code_used')
            ->whereBetween('visit_date', [$from, $to])
            ->selectRaw('promo_code_used, COUNT(*) as usage, SUM(discount_amount) as total_disc')
            ->groupBy('promo_code_used')
            ->orderByDesc('usage')
            ->get();
 
        return view('admin.reports.index', compact(
            'from', 'to', 'kpi', 'revenuePerDay', 'topTickets', 'statusBreakdown', 'promoUsage'
        ));
    }
}
 