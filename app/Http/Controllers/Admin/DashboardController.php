<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingTicket;
use App\Models\Testimonial;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Booking Tiket ──
        $bookingTotal     = BookingTicket::count();
        $bookingPending   = BookingTicket::where('status', 'pending')->count();
        $bookingConfirmed = BookingTicket::where('status', 'confirmed')->count();
        $bookingCompleted = BookingTicket::where('status', 'completed')->count();
        $bookingRevenue   = BookingTicket::whereIn('status', ['confirmed', 'completed'])->sum('total_harga');

        // ── Testimoni ──
        $pendingTestimonialsCount = Testimonial::where('is_approved', false)->count();
        $pendingTestimonials      = Testimonial::where('is_approved', false)->latest()->take(5)->get();

        // ── Booking terbaru ──
        $recentBookings = BookingTicket::latest()->take(8)->get();

        // ── Chart Booking 30 hari ──
        $days = collect(range(29, 0))->map(fn($i) => Carbon::today()->subDays($i));

        $chartLabels    = $days->map(fn($d) => $d->format('d/m'))->values()->toArray();
        $chartBooking   = $days->map(fn($d) => BookingTicket::whereDate('created_at', $d)->count())->values()->toArray();
        $chartConfirmed = $days->map(fn($d) => BookingTicket::whereDate('created_at', $d)->where('status', 'confirmed')->count())->values()->toArray();
        $chartRevenue   = $days->map(fn($d) => BookingTicket::whereDate('created_at', $d)->whereIn('status', ['confirmed','completed'])->sum('total_harga') / 1000)->values()->toArray();

        return view('admin.dashboard', compact(
            'bookingTotal', 'bookingPending', 'bookingConfirmed', 'bookingCompleted', 'bookingRevenue',
            'pendingTestimonialsCount', 'pendingTestimonials',
            'recentBookings',
            'chartLabels', 'chartBooking', 'chartConfirmed', 'chartRevenue'
        ));
    }
}