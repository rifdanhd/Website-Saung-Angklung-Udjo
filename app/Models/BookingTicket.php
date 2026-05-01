<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingTicket extends Model
{
    protected $fillable = [
        'booking_code', 'nama', 'no_hp', 'email', 'kota',
        'tanggal_kunjungan', 'jumlah_tiket_dewasa', 'jumlah_tiket_anak',
        'jumlah_tiket_manca_dewasa', 'jumlah_tiket_manca_anak',
        'session_id', 'session_time', 'total_harga',
        'promo_code', 'discount_amount', 'subtotal', 'status', 'wa_opened_at', 'negara_asal',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'wa_opened_at'      => 'datetime',
    ];

    /* ── Accessor (dibutuhkan view admin) ── */
    public function getNameAttribute(): string      { return $this->nama; }
    public function getPhoneAttribute(): string     { return $this->no_hp; }
    public function getCityAttribute(): ?string     { return $this->kota; }
    public function getVisitDateAttribute(): Carbon { return $this->tanggal_kunjungan; }

    public function getTicketItemsAttribute(): array
    {
        $items = [];
        if ($this->jumlah_tiket_dewasa > 0)
            $items[] = ['name' => 'Domestik — Dewasa',    'qty' => $this->jumlah_tiket_dewasa,       'subtotal' => $this->jumlah_tiket_dewasa * 85000];
        if ($this->jumlah_tiket_anak > 0)
            $items[] = ['name' => 'Domestik — Anak',      'qty' => $this->jumlah_tiket_anak,         'subtotal' => $this->jumlah_tiket_anak * 60000];
        if ($this->jumlah_tiket_manca_dewasa > 0)
            $items[] = ['name' => 'Mancanegara — Dewasa', 'qty' => $this->jumlah_tiket_manca_dewasa, 'subtotal' => $this->jumlah_tiket_manca_dewasa * 120000];
        if ($this->jumlah_tiket_manca_anak > 0)
            $items[] = ['name' => 'Mancanegara — Anak',   'qty' => $this->jumlah_tiket_manca_anak,   'subtotal' => $this->jumlah_tiket_manca_anak * 85000];
        return $items;
    }

    /* ── Helpers (sudah ada, tetap sama) ── */
    public static function generateCode(): string
    {
        do {
            $code = 'SAU-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (self::where('booking_code', $code)->exists());
        return $code;
    }

    public function totalTickets(): int
    {
        return $this->jumlah_tiket_dewasa + $this->jumlah_tiket_anak
             + $this->jumlah_tiket_manca_dewasa + $this->jumlah_tiket_manca_anak;
    }

    public function ticketSummary(): array
    {
        return array_filter([
            'Domestik — Dewasa'    => $this->jumlah_tiket_dewasa,
            'Domestik — Anak'      => $this->jumlah_tiket_anak,
            'Mancanegara — Dewasa' => $this->jumlah_tiket_manca_dewasa,
            'Mancanegara — Anak'   => $this->jumlah_tiket_manca_anak,
        ], fn($q) => $q > 0);
    }

    public function formattedTotal(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending'   => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default     => $this->status,
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'pending'   => 'badge-warning',
            'confirmed' => 'badge-brand',
            'completed' => 'badge-success',
            'cancelled' => 'badge-danger',
            default     => 'badge-muted',
        };
    }
}