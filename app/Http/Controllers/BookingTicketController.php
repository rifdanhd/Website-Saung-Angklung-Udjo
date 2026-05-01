<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookingTicket;
use App\Services\GoogleSheetService;
use Carbon\Carbon;
use App\Models\Product;



class BookingTicketController extends Controller
{
    public function index()
    {
        return view('book-now');
    }

    public function submit(Request $request)
    {
        /* ── Validasi ── */
        $request->validate([
            'nama'                      => 'required|string|max:100',
            'no_hp'                     => 'required|string|max:30',
            'email'                     => 'required|email|max:120',
            'kota'                      => 'nullable|string|max:100',
            'negara_asal'               => 'nullable|string|max:100',
            'tanggal_kunjungan'         => 'required|date|after_or_equal:today',
            'session_id'                => 'required|in:pagi,siang,sore,reg',
            'session_time'              => 'required|string|max:60',
            'jumlah_tiket_dewasa'       => 'required|integer|min:0',
            'jumlah_tiket_anak'         => 'required|integer|min:0',
            'jumlah_tiket_manca_dewasa' => 'required|integer|min:0',
            'jumlah_tiket_manca_anak'   => 'required|integer|min:0',
            'promo_code'                => 'nullable|string|max:30',
            'discount_amount'           => 'required|integer|min:0',
            'subtotal'                  => 'required|integer|min:0',
            'total_harga'               => 'required|integer|min:1',
        ]);

        $dewasa      = (int) $request->jumlah_tiket_dewasa;
        $anak        = (int) $request->jumlah_tiket_anak;
        $mancaDewasa = (int) $request->jumlah_tiket_manca_dewasa;
        $mancaAnak   = (int) $request->jumlah_tiket_manca_anak;

        if ($dewasa + $anak + $mancaDewasa + $mancaAnak < 1) {
            return response()->json([
                'errors' => ['jumlah_tiket' => ['Pilih minimal 1 tiket. / Please select at least 1 ticket.']]
            ], 422);
        }

        /* ── Deteksi tamu mancanegara ── */
        $isForeign = ($mancaDewasa + $mancaAnak > 0)
                     || (!empty($request->negara_asal)
                         && strtolower($request->negara_asal) !== 'indonesia');

        /* ── Simpan ke DB ── */
        $booking = BookingTicket::create([
            'booking_code'              => BookingTicket::generateCode(),
            'nama'                      => $request->nama,
            'no_hp'                     => $request->no_hp,
            'email'                     => $request->email,
            'kota'                      => $request->kota,
            'negara_asal'               => $request->negara_asal,
            'tanggal_kunjungan'         => $request->tanggal_kunjungan,
            'session_id'                => $request->session_id,
            'session_time'              => $request->session_time,
            'jumlah_tiket_dewasa'       => $dewasa,
            'jumlah_tiket_anak'         => $anak,
            'jumlah_tiket_manca_dewasa' => $mancaDewasa,
            'jumlah_tiket_manca_anak'   => $mancaAnak,
            'promo_code'                => $request->promo_code,
            'discount_amount'           => $request->discount_amount,
            'subtotal'                  => $request->subtotal,
            'total_harga'               => $request->total_harga,
            'status'                    => 'pending',
        ]);

        /* ── Kirim ke Google Sheets ── */
            /* ── Kirim ke Google Sheets ── */
        try {
            // FALLBACK: coba config dulu, kalau null pakai env langsung
            $sheetId = config('services.google.spreadsheet_id') 
                    ?? env('GOOGLE_SPREADSHEET_ID') 
                    ?? env('GOOGLE_SHEET_ID');
            
            if ($sheetId) {
                $sheet = new GoogleSheetService();
                $sheet->setSpreadsheetId($sheetId)
                    ->appendData('DATA TIKET!A:T', $sheet->formatBookingData($booking));
                
                \Log::info('✅ Booking berhasil dikirim ke Google Sheets: ' . $booking->booking_code);
            } else {
                \Log::warning('⚠️ Google Sheet ID tidak ditemukan, data hanya tersimpan di database');
            }
        } catch (\Exception $e) {
            \Log::error('❌ Google Sheets error (booking tetap tersimpan): ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
        }

        /* ── Bangun pesan WA ── */
        $promoInfo = null;
        if ($request->has('promo_info') && $request->promo_info) {
            $promoInfo = is_array($request->promo_info) 
                ? $request->promo_info 
                : json_decode($request->promo_info, true);
        }

        $waUrl = $this->buildWaUrl($booking, $promoInfo, $isForeign);


        return response()->json([
            'success'      => true,
            'booking_code' => $booking->booking_code,
            'wa_url'       => $waUrl,
        ]);
    }

    public function getSeats(Request $request)
    {
        $tanggal   = $request->query('tanggal');
        $sessionId = $request->query('session_id');
        $kapasitas = 20;

        $terpakai = BookingTicket::where('tanggal_kunjungan', $tanggal)
                                 ->where('session_id', $sessionId)
                                 ->whereIn('status', ['pending', 'confirmed'])
                                 ->get()
                                 ->sum(function ($b) {
                                     return $b->jumlah_tiket_dewasa
                                          + $b->jumlah_tiket_anak
                                          + $b->jumlah_tiket_manca_dewasa
                                          + $b->jumlah_tiket_manca_anak;
                                 });

        return response()->json([
            'remaining' => max(0, $kapasitas - (int) $terpakai),
            'capacity'  => $kapasitas,
        ]);
    }


public function buy()
{
    $products = Product::where('stock', '>', 0)->latest()->get();
    
    return view('buy', compact('products'));
}

    private function buildWaUrl(BookingTicket $booking, $promoInfo, bool $isForeign = false): string
    {
        $WA_NUMBER = '6282182821200';

        Carbon::setLocale('id');
        $tanggalID = Carbon::parse($booking->tanggal_kunjungan)->translatedFormat('l, d F Y');
        $tanggalEN = Carbon::parse($booking->tanggal_kunjungan)->locale('en')->translatedFormat('l, d F Y');

        $fmt      = fn($n) => number_format($n, 0, ',', '.');
        $hasPromo = !empty($booking->promo_code) && $promoInfo;
        $disc     = $hasPromo ? ($promoInfo['disc'] ?? 0) : 0;
        $sep      = '━━━━━━━━━━━━━━━━━━━━';

        $statusMap = [
            'pending'   => ['🟡 Menunggu Konfirmasi',  '🟡 Awaiting Confirmation'],
            'confirmed' => ['🟢 Dikonfirmasi',          '🟢 Confirmed'],
            'cancelled' => ['🔴 Dibatalkan',            '🔴 Cancelled'],
            'selesai'   => ['✅ Selesai',               '✅ Completed'],
        ];
        [$statusID, $statusEN] = $statusMap[$booking->status] ?? ['🟡 Menunggu', '🟡 Pending'];

        $promoSuffix = $hasPromo ? ' (Promo)' : '';

        $tktBlock = '';

        if ($booking->jumlah_tiket_dewasa > 0 || $booking->jumlah_tiket_anak > 0) {
            $tktBlock .= $isForeign
                ? "\n🇮🇩 Domestic Ticket{$promoSuffix}:\n"
                : "\n🇮🇩 Tiket Domestik{$promoSuffix}:\n";

            if ($booking->jumlah_tiket_dewasa > 0) {
                $h = $hasPromo ? (int) round(85000 * (1 - $disc)) : 85000;
                $tktBlock .= $isForeign
                    ? "  ↳ Adult  : {$booking->jumlah_tiket_dewasa} pax × Rp {$fmt($h)} = Rp {$fmt($h * $booking->jumlah_tiket_dewasa)}\n"
                    : "  ↳ Dewasa : {$booking->jumlah_tiket_dewasa} org × Rp {$fmt($h)} = Rp {$fmt($h * $booking->jumlah_tiket_dewasa)}\n";
            }
            if ($booking->jumlah_tiket_anak > 0) {
                $h = $hasPromo ? (int) round(60000 * (1 - $disc)) : 60000;
                $tktBlock .= $isForeign
                    ? "  ↳ Child  : {$booking->jumlah_tiket_anak} pax × Rp {$fmt($h)} = Rp {$fmt($h * $booking->jumlah_tiket_anak)}\n"
                    : "  ↳ Anak   : {$booking->jumlah_tiket_anak} org × Rp {$fmt($h)} = Rp {$fmt($h * $booking->jumlah_tiket_anak)}\n";
            }
        }

        if ($booking->jumlah_tiket_manca_dewasa > 0 || $booking->jumlah_tiket_manca_anak > 0) {
            $tktBlock .= $isForeign
                ? "\n🌍 International Ticket{$promoSuffix}:\n"
                : "\n🌍 Tiket Mancanegara{$promoSuffix}:\n";

            if ($booking->jumlah_tiket_manca_dewasa > 0) {
                $h = $hasPromo ? (int) round(120000 * (1 - $disc)) : 120000;
                $tktBlock .= $isForeign
                    ? "  ↳ Adult  : {$booking->jumlah_tiket_manca_dewasa} pax × Rp {$fmt($h)} = Rp {$fmt($h * $booking->jumlah_tiket_manca_dewasa)}\n"
                    : "  ↳ Dewasa : {$booking->jumlah_tiket_manca_dewasa} org × Rp {$fmt($h)} = Rp {$fmt($h * $booking->jumlah_tiket_manca_dewasa)}\n";
            }
            if ($booking->jumlah_tiket_manca_anak > 0) {
                $h = $hasPromo ? (int) round(85000 * (1 - $disc)) : 85000;
                $tktBlock .= $isForeign
                    ? "  ↳ Child  : {$booking->jumlah_tiket_manca_anak} pax × Rp {$fmt($h)} = Rp {$fmt($h * $booking->jumlah_tiket_manca_anak)}\n"
                    : "  ↳ Anak   : {$booking->jumlah_tiket_manca_anak} org × Rp {$fmt($h)} = Rp {$fmt($h * $booking->jumlah_tiket_manca_anak)}\n";
            }
        }

        if ($isForeign) {
            if ($hasPromo) {
                $header  = ($promoInfo['emoji'] ?? '🎉') . ' ' . ($promoInfo['label'] ?? 'PROMO') . "\nSaung Angklung Udjo · Bandung";
                if (!empty($promoInfo['periode'])) $header .= "\n🗓️ Period: {$promoInfo['periode']}";
                $closing = $promoInfo['closing_en'] ?? 'Hello Admin, I would like to claim this promo. Please confirm my booking 🙏';
            } else {
                $header  = "TICKET RESERVATION\nSaung Angklung Udjo · Bandung";
                $closing = "Hello Admin, I would like to book tickets at Saung Angklung Udjo. Please confirm my reservation 🙏";
            }

            $pesan = "{$header}\n{$sep}\n"
                   . "- Booking Code    : {$booking->booking_code}\n"
                   . "- Full Name       : {$booking->nama}\n"
                   . "- Phone / WA      : {$booking->no_hp}\n"
                   . "- City            : " . ($booking->kota ?: '—') . "\n"
                   . "- Country         : " . ($booking->negara_asal ?: '—') . "\n"
                   . "- Visit Date      : {$tanggalEN}\n"
                   . "- Show Time       : {$booking->session_time}\n"
                   . $tktBlock . "\n"
                   . "{$sep}\n"
                   . "Estimated Total   : Rp {$fmt($booking->total_harga)}\n\n"
                   . $closing;
        } else {
            if ($hasPromo) {
                $header  = ($promoInfo['emoji'] ?? '🎉') . ' ' . ($promoInfo['label'] ?? 'PROMO') . "\nSaung Angklung Udjo · Bandung";
                if (!empty($promoInfo['periode'])) $header .= "\n🗓️ Periode: {$promoInfo['periode']}";
                $closing = $promoInfo['closing'] ?? 'Halo Admin, saya ingin mengklaim promo. Mohon konfirmasinya 🙏';
            } else {
                $header  = "RESERVASI TIKET\nSaung Angklung Udjo · Bandung";
                $closing = "Halo Admin, saya ingin memesan tiket Saung Angklung Udjo. Mohon konfirmasinya 🙏";
            }

            $pesan = "{$header}\n{$sep}\n"
                   . "- Kode Booking        : {$booking->booking_code}\n"
                   . "- Nama                : {$booking->nama}\n"
                   . "- No HP / WA          : {$booking->no_hp}\n"
                   . "- Kota Asal           : " . ($booking->kota ?: '—') . "\n"
                   . "- Negara Asal         : " . ($booking->negara_asal ?: '—') . "\n"
                   . "- Tanggal Kunjungan   : {$tanggalID}\n"
                   . "- Waktu Pertunjukan   : {$booking->session_time}\n"
                   . $tktBlock . "\n"
                   . "{$sep}\n"
                   . "Total Estimasi        : Rp {$fmt($booking->total_harga)}\n\n"
                   . $closing;
        }

        return 'https://wa.me/' . $WA_NUMBER . '?text=' . rawurlencode($pesan);
    }
}