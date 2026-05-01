@extends('admin.layouts.app')
@section('title', 'Dashboard Admin')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <div class="page-breadcrumb">
            <span style="display:inline-flex;align-items:center;gap:6px;">
                Selamat datang kembali, {{ auth()->user()->name }}
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 11V6a2 2 0 00-2-2 2 2 0 00-2 2"/>
                    <path d="M14 10V4a2 2 0 00-2-2 2 2 0 00-2 2v2"/>
                    <path d="M10 10.5V6a2 2 0 00-2-2 2 2 0 00-2 2v8"/>
                    <path d="M18 8a2 2 0 114 0v6a8 8 0 01-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 012.83-2.82L7 15"/>
                </svg>
            </span>
        </div>
    </div>
</div>

{{-- STAT CARDS --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:24px;">

    <div class="card" style="padding:22px;position:relative;overflow:hidden;transition:box-shadow .2s,transform .2s;"
         onmouseover="this.style.boxShadow='var(--shadow)';this.style.transform='translateY(-2px)'"
         onmouseout="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(0)'">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:#7c6fff;"></div>
        <div style="width:40px;height:40px;border-radius:10px;background:#ede9ff;display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
            <svg width="18" height="18" fill="none" stroke="#7c6fff" stroke-width="2" viewBox="0 0 24 24"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);line-height:1;letter-spacing:-1px;">{{ $bookingTotal }}</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:5px;font-weight:500;">Total Booking</div>
        <div style="font-size:11.5px;color:#7c6fff;margin-top:10px;font-weight:600;">Semua waktu</div>
    </div>

    <div class="card" style="padding:22px;position:relative;overflow:hidden;transition:box-shadow .2s,transform .2s;"
         onmouseover="this.style.boxShadow='var(--shadow)';this.style.transform='translateY(-2px)'"
         onmouseout="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(0)'">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:var(--warning);"></div>
        <div style="width:40px;height:40px;border-radius:10px;background:var(--warning-soft);display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
            <svg width="18" height="18" fill="none" stroke="#9a6c00" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);line-height:1;letter-spacing:-1px;">{{ $bookingPending }}</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:5px;font-weight:500;">Menunggu</div>
        <div style="font-size:11.5px;color:var(--warning);margin-top:10px;font-weight:600;">Perlu konfirmasi</div>
    </div>

    <div class="card" style="padding:22px;position:relative;overflow:hidden;transition:box-shadow .2s,transform .2s;"
         onmouseover="this.style.boxShadow='var(--shadow)';this.style.transform='translateY(-2px)'"
         onmouseout="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(0)'">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:#7c6fff;"></div>
        <div style="width:40px;height:40px;border-radius:10px;background:#ede9ff;display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
            <svg width="18" height="18" fill="none" stroke="#7c6fff" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);line-height:1;letter-spacing:-1px;">{{ $bookingConfirmed }}</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:5px;font-weight:500;">Dikonfirmasi</div>
        <div style="font-size:11.5px;color:#7c6fff;margin-top:10px;font-weight:600;">Siap hadir</div>
    </div>

    <div class="card" style="padding:22px;position:relative;overflow:hidden;transition:box-shadow .2s,transform .2s;"
         onmouseover="this.style.boxShadow='var(--shadow)';this.style.transform='translateY(-2px)'"
         onmouseout="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(0)'">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:var(--success);"></div>
        <div style="width:40px;height:40px;border-radius:10px;background:var(--success-soft);display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
            <svg width="18" height="18" fill="none" stroke="var(--success)" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
        </div>
        <div style="font-size:26px;font-weight:800;color:var(--text);line-height:1;letter-spacing:-1px;">{{ $bookingCompleted }}</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:5px;font-weight:500;">Selesai</div>
        <div style="font-size:11.5px;color:var(--success);margin-top:10px;font-weight:600;">Kunjungan selesai</div>
    </div>

    <div class="card" style="padding:22px;position:relative;overflow:hidden;transition:box-shadow .2s,transform .2s;"
         onmouseover="this.style.boxShadow='var(--shadow)';this.style.transform='translateY(-2px)'"
         onmouseout="this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(0)'">
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:var(--success);"></div>
        <div style="width:40px;height:40px;border-radius:10px;background:var(--success-soft);display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
            <svg width="18" height="18" fill="none" stroke="var(--success)" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div style="font-size:22px;font-weight:800;color:var(--text);line-height:1;letter-spacing:-1px;">
            Rp {{ number_format($bookingRevenue/1000000, 1, ',', '.') }}jt
        </div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:5px;font-weight:500;">Est. Pendapatan</div>
        <div style="font-size:11.5px;color:var(--success);margin-top:10px;font-weight:600;">Confirmed + Selesai</div>
    </div>

</div>

{{-- GRAFIK — TikTok style --}}
<div class="card" style="padding:0;margin-bottom:24px;overflow:hidden;">

    {{-- Header --}}
    <div style="padding:24px 24px 0;display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;">

        <div>
            <div style="font-size:11px;font-weight:600;color:var(--text-muted);letter-spacing:.08em;text-transform:uppercase;">30 hari terakhir</div>
        </div>

        {{-- Metric tabs --}}
        <div style="display:flex;align-items:center;gap:8px;">
            <div style="display:flex;gap:4px;background:var(--surface2);border-radius:12px;padding:4px;align-self:flex-start;">
                <button id="ttBtn0" onclick="ttSwitch(0)"
                    style="padding:6px 16px;border-radius:9px;border:none;cursor:pointer;font-size:12px;font-weight:600;background:#7c6fff;color:#fff;transition:all .18s;">
                    Booking
                </button>
                <button id="ttBtn1" onclick="ttSwitch(1)"
                    style="padding:6px 16px;border-radius:9px;border:none;cursor:pointer;font-size:12px;font-weight:600;background:transparent;color:var(--text-muted);transition:all .18s;">
                    Confirmed
                </button>
                <button id="ttBtn2" onclick="ttSwitch(2)"
                    style="padding:6px 16px;border-radius:9px;border:none;cursor:pointer;font-size:12px;font-weight:600;background:transparent;color:var(--text-muted);transition:all .18s;">
                    Pendapatan
                </button>
            </div>
            <a href="{{ route('admin.booking.ticket.index') }}" class="btn btn-outline btn-sm">Lihat Detail →</a>
        </div>
    </div>

    {{-- Chart edge-to-edge --}}
    <div style="position:relative;height:190px;margin-top:14px;">
        <canvas id="bookingChart"></canvas>
    </div>

</div>

{{-- BOTTOM ROW --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

    {{-- Booking Terbaru --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title" style="display:inline-flex;align-items:center;gap:7px;">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                </svg>
                Booking Terbaru
            </div>
            <a href="{{ route('admin.booking.ticket.index') }}" class="card-action">Lihat Semua →</a>
        </div>
        <div style="padding:8px 0;">
            @forelse($recentBookings as $b)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:11px 20px;border-bottom:1px solid var(--border);transition:background .15s;"
                 onmouseover="this.style.background='var(--surface2)'" onmouseout="this.style.background='transparent'">
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:13px;color:var(--text);">{{ $b->nama }}</div>
                    <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;">
                        {{ $b->tanggal_kunjungan->format('d M Y') }} · {{ $b->session_time }}
                    </div>
                </div>
                <div style="text-align:right;flex-shrink:0;margin-left:10px;">
                    <span class="badge {{ $b->statusBadge() }}">{{ $b->statusLabel() }}</span>
                    <div style="font-size:11.5px;color:var(--text-muted);margin-top:3px;">
                        Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:48px 20px;color:var(--text-muted);font-size:13px;">
                Belum ada booking
            </div>
            @endforelse
        </div>
    </div>

    {{-- Testimoni Perlu Review --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title" style="display:inline-flex;align-items:center;gap:7px;">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                </svg>
                Testimoni Perlu Review
                @if($pendingTestimonialsCount > 0)
                    <span style="margin-left:8px;background:var(--danger);color:#fff;border-radius:20px;padding:2px 8px;font-size:10px;font-weight:700;">{{ $pendingTestimonialsCount }}</span>
                @endif
            </div>
            <a href="{{ route('admin.testimonials.index') }}" class="card-action">Lihat Semua →</a>
        </div>
        <div style="padding:8px 0;">
            @forelse($pendingTestimonials as $t)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:11px 20px;border-bottom:1px solid var(--border);transition:background .15s;"
                 onmouseover="this.style.background='var(--surface2)'" onmouseout="this.style.background='transparent'">
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:13px;color:var(--text);">{{ $t->name }}</div>
                    <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:240px;">{{ $t->message }}</div>
                </div>
                <span class="badge badge-warning" style="flex-shrink:0;margin-left:10px;">Pending</span>
            </div>
            @empty
            <div style="text-align:center;padding:48px 20px;color:var(--text-muted);font-size:13px;display:flex;align-items:center;justify-content:center;gap:6px;">
                <svg width="15" height="15" fill="none" stroke="var(--success)" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Semua testimoni sudah direview
            </div>
            @endforelse
        </div>
    </div>

</div>

{{-- CHART SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    const labels    = @json($chartLabels);
    const booking   = @json($chartBooking);
    const confirmed = @json($chartConfirmed);
    const revenue   = @json($chartRevenue);

    const palette = [
        { color: '#7c6fff', data: booking,   label: 'Total Booking',          fmt: v => v },
        { color: '#22c55e', data: confirmed,  label: 'Booking Dikonfirmasi',   fmt: v => v },
        { color: '#f59e0b', data: revenue,    label: 'Est. Pendapatan (ribu)', fmt: v => 'Rp ' + Number(v).toLocaleString('id-ID') + ' rb' },
    ];

    const canvas = document.getElementById('bookingChart');
    const ctx    = canvas.getContext('2d');

    function makeGrad(color) {
        const g = ctx.createLinearGradient(0, 0, 0, 190);
        g.addColorStop(0,   color + '40');
        g.addColorStop(0.6, color + '12');
        g.addColorStop(1,   color + '00');
        return g;
    }

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                data: booking,
                borderColor: '#7c6fff',
                backgroundColor: makeGrad('#7c6fff'),
                borderWidth: 2.5,
                tension: 0.42,
                fill: true,
                pointRadius: 0,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: '#7c6fff',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 2.5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: 0 },
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(10,10,20,0.88)',
                    titleColor: '#94a3b8',
                    bodyColor: '#f1f5f9',
                    borderColor: 'rgba(255,255,255,0.07)',
                    borderWidth: 1,
                    padding: { x: 14, y: 10 },
                    cornerRadius: 12,
                    displayColors: false,
                    titleFont: { size: 11 },
                    bodyFont:  { size: 14, weight: '700' },
                    callbacks: {
                        title: items => items[0].label,
                        label: item => palette[currentIdx].fmt(item.parsed.y)
                    }
                }
            },
            scales: {
                x: {
                    grid:   { display: false },
                    border: { display: false },
                    ticks:  { color: '#94a3b8', font: { size: 10.5 }, maxTicksLimit: 8, maxRotation: 0, padding: 10 }
                },
                y: { display: false, beginAtZero: true }
            },
            animation: { duration: 450, easing: 'easeInOutCubic' }
        }
    });

    let currentIdx = 0;

    window.ttSwitch = function (idx) {
        if (idx === currentIdx) return;
        currentIdx = idx;
        const p = palette[idx];

        // Update dataset
        chart.data.datasets[0].data                      = p.data;
        chart.data.datasets[0].borderColor               = p.color;
        chart.data.datasets[0].backgroundColor           = makeGrad(p.color);
        chart.data.datasets[0].pointHoverBackgroundColor = p.color;
        chart.update();

        // Buttons
        [0, 1, 2].forEach(i => {
            const btn = document.getElementById('ttBtn' + i);
            btn.style.background = i === idx ? palette[i].color : 'transparent';
            btn.style.color      = i === idx ? '#fff' : 'var(--text-muted)';
        });
    };
})();
</script>

@endsection