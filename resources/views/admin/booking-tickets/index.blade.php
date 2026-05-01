@extends('admin.layouts.app')

@section('title', 'Booking Tiket')

@push('styles')
<style>
/* ── Enhanced Stats Cards ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
@media(max-width:900px){ .stats-grid{ grid-template-columns: repeat(2,1fr); } }
@media(max-width:500px){ .stats-grid{ grid-template-columns: 1fr; } }

.stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: var(--shadow-sm);
    position: relative;
    overflow: hidden;
}
.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--stat-color), transparent);
    opacity: 0.6;
}
.stat-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.stat-icon svg { width: 20px; height: 20px; }
.stat-content { flex: 1; }
.stat-val  { font-size: 22px; font-weight: 800; color: var(--text); line-height: 1; }
.stat-lbl  { font-size: 11px; color: var(--text-muted); margin-top: 3px; font-weight: 500; }
.stat-trend {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 10.5px;
    font-weight: 600;
    margin-top: 4px;
    padding: 2px 6px;
    border-radius: 10px;
}
.stat-trend.up { background: var(--success-soft); color: var(--success); }
.stat-trend.down { background: var(--danger-soft); color: var(--danger); }
.stat-trend svg { width: 10px; height: 10px; }

/* ── Revenue Card ── */
.revenue-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    grid-column: span 2;
}
.revenue-card .stat-val { color: white; font-size: 28px; }
.revenue-card .stat-lbl { color: rgba(255,255,255,0.85); }
.revenue-card .stat-icon { background: rgba(255,255,255,0.2); }
.revenue-card .stat-icon svg { stroke: white; }
@media(max-width:900px){ .revenue-card{ grid-column: span 1; } }

/* ── Enhanced Filter Bar ── */
.filter-section {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px;
    margin-bottom: 18px;
}
.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}
.filter-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--text);
}
.filter-presets {
    display: flex;
    gap: 6px;
}
.preset-btn {
    padding: 5px 11px;
    font-size: 11.5px;
    font-weight: 600;
    border: 1.5px solid var(--border);
    background: transparent;
    color: var(--text-muted);
    border-radius: 6px;
    cursor: pointer;
    transition: all .15s;
}
.preset-btn:hover,
.preset-btn.active {
    border-color: var(--brand);
    background: var(--accent-soft);
    color: var(--brand);
}

.filter-bar {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}
.filter-bar input,
.filter-bar select {
    padding: 8px 13px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    font-family: var(--font);
    font-size: 13px;
    color: var(--text);
    background: var(--surface);
    outline: none;
    transition: border-color .18s;
}
.filter-bar input:focus,
.filter-bar select:focus {
    border-color: var(--border-focus);
    box-shadow: 0 0 0 3px rgba(124,111,255,.1);
}
.filter-bar input[type="text"] { flex: 1; min-width: 220px; }
.filter-bar .date-range { display: flex; gap: 8px; align-items: center; }
.filter-bar .date-range input { min-width: 140px; }

/* ── Table Controls ── */
.table-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 20px;
    border-bottom: 1px solid var(--border);
    flex-wrap: wrap;
    gap: 10px;
}
.bulk-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}
.bulk-actions.hidden { display: none; }
.selected-count {
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 600;
}

.table-options {
    display: flex;
    gap: 8px;
    align-items: center;
}
.per-page {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--text-muted);
}
.per-page select {
    padding: 5px 8px;
    border: 1.5px solid var(--border);
    border-radius: 5px;
    font-size: 12px;
    background: var(--surface);
    color: var(--text);
    cursor: pointer;
}

/* ── Export Buttons ── */
.export-group {
    display: flex;
    gap: 6px;
}
.btn-export {
    padding: 6px 12px;
    font-size: 11.5px;
    font-weight: 600;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--text-muted);
    border-radius: 6px;
    cursor: pointer;
    transition: all .15s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-export:hover {
    border-color: var(--brand);
    background: var(--accent-soft);
    color: var(--brand);
}
.btn-export svg { width: 13px; height: 13px; }

/* ── Enhanced Table ── */
.table-wrap {
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
}
thead th {
    background: var(--surface-alt);
    padding: 12px 16px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    color: var(--text-muted);
    text-align: left;
    border-bottom: 2px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 10;
}
thead th.sortable {
    cursor: pointer;
    user-select: none;
}
thead th.sortable:hover { color: var(--brand); }
thead th.sortable::after {
    content: '⇅';
    margin-left: 5px;
    opacity: 0.3;
}
thead th.sortable.asc::after { content: '↑'; opacity: 1; }
thead th.sortable.desc::after { content: '↓'; opacity: 1; }

tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}
tbody tr:hover {
    background: var(--surface-hover);
}
tbody tr.selected {
    background: var(--accent-soft) !important;
}
tbody td {
    padding: 14px 16px;
    font-size: 13px;
    color: var(--text);
}

/* ── Checkbox ── */
.checkbox {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: var(--brand);
}

/* ── Ticket items mini list ── */
.tkt-items { display: flex; flex-direction: column; gap: 3px; }
.tkt-item-line { font-size: 11.5px; color: var(--text-muted); }
.tkt-item-line strong { color: var(--text); }

/* ── Status dropdown trigger ── */
.status-form { display: inline-flex; }
.status-select {
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    font-family: var(--font);
    appearance: none;
    -webkit-appearance: none;
    outline: none;
    transition: opacity .15s;
}
.status-select:hover { opacity: .8; }
.status-pending   { background: var(--warning-soft); color: #9a6c00; }
.status-confirmed { background: var(--accent-soft);  color: var(--brand); }
.status-completed { background: var(--success-soft); color: #1a7a4a; }
.status-cancelled { background: var(--danger-soft);  color: #b81c21; }

/* ── Detail modal (klik baris) ── */
.modal-backdrop {
    display: none;
    position: fixed; inset: 0;
    background: rgba(10,8,30,.55);
    z-index: 50;
    backdrop-filter: blur(3px);
    align-items: center; justify-content: center;
}
.modal-backdrop.open { display: flex; }
.modal-box {
    background: var(--surface);
    border-radius: var(--radius);
    padding: 28px 30px;
    max-width: 520px; width: 95%;
    box-shadow: 0 20px 60px rgba(10,8,30,.25);
    animation: modalIn .22s cubic-bezier(.16,1,.3,1);
    max-height: 90vh;
    overflow-y: auto;
}
@keyframes modalIn {
    from { opacity:0; transform:translateY(16px) scale(.97); }
    to   { opacity:1; transform:none; }
}
.modal-close {
    float: right;
    background: none; border: none; cursor: pointer;
    color: var(--text-muted);
    font-size: 20px; line-height: 1;
    transition: color .15s;
}
.modal-close:hover { color: var(--text); }
.modal-title {
    font-size: 16px; font-weight: 800; color: var(--text);
    margin-bottom: 18px;
}
.modal-row {
    display: flex; gap: 8px;
    padding: 9px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}
.modal-row:last-child { border-bottom: none; }
.modal-row .lbl { color: var(--text-muted); width: 140px; flex-shrink: 0; }
.modal-row .val { color: var(--text); font-weight: 500; }

/* ── Create Booking Modal ── */
.modal-box.large {
    max-width: 680px;
}
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-bottom: 18px;
}
.form-grid.single { grid-template-columns: 1fr; }
.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.form-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--text);
}
.form-label.required::after {
    content: '*';
    color: var(--danger);
    margin-left: 3px;
}
.form-input,
.form-select,
.form-textarea {
    padding: 9px 13px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-sm);
    font-family: var(--font);
    font-size: 13px;
    color: var(--text);
    background: var(--surface);
    outline: none;
    transition: border-color .18s;
}
.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    border-color: var(--border-focus);
    box-shadow: 0 0 0 3px rgba(124,111,255,.1);
}
.form-textarea {
    resize: vertical;
    min-height: 80px;
}
.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid var(--border);
}

/* ── Calendar View Toggle ── */
.view-toggle {
    display: flex;
    gap: 4px;
    background: var(--surface-alt);
    padding: 3px;
    border-radius: 8px;
}
.view-btn {
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    background: transparent;
    border: none;
    border-radius: 6px;
    color: var(--text-muted);
    cursor: pointer;
    transition: all .15s;
}
.view-btn.active {
    background: var(--surface);
    color: var(--brand);
    box-shadow: var(--shadow-sm);
}

/* ── Quick Stats Enhancement ── */
.stats-detail {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

/* ── Loading State ── */
.loading-overlay {
    position: absolute;
    inset: 0;
    background: rgba(247, 247, 242, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: var(--radius-lg);
}
.loading-overlay.show { display: flex; }
.loading-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid var(--border);
    border-top-color: var(--brand);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

/* ── Alert Messages ── */
.alert {
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    margin-bottom: 16px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.alert-success {
    background: var(--success-soft);
    color: var(--success);
    border: 1px solid var(--success);
}
.alert-error {
    background: var(--danger-soft);
    color: var(--danger);
    border: 1px solid var(--danger);
}
</style>
@endpush

@section('content')

{{-- Loading Overlay --}}
<div class="loading-overlay" id="loading">
    <div class="loading-spinner"></div>
</div>

{{-- Page header --}}
<div class="page-header">
    <div>
        <div class="page-title">Booking Tiket</div>
        <div class="page-breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 5l7 7-7 7"/></svg>
            Booking Tiket
        </div>
    </div>
    <div>
        <button class="btn btn-primary" onclick="openCreateModal()">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Booking
        </button>
    </div>
</div>


@if(session('error'))
<div class="alert alert-error">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    {{ session('error') }}
</div>
@endif

{{-- Enhanced Stats --}}
<div class="stats-grid">
    {{-- Revenue Card --}}
    <div class="stat-card revenue-card">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-val">{{ $stats['revenue'] ?? 'Rp 0' }}</div>
            <div class="stat-lbl">Total Pendapatan</div>
            @if(isset($stats['revenue_trend']))
            <div class="stat-trend {{ $stats['revenue_trend'] >= 0 ? 'up' : 'down' }}">
                <svg fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path d="{{ $stats['revenue_trend'] >= 0 ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                </svg>
                {{ abs($stats['revenue_trend']) }}% bulan ini
            </div>
            @endif
        </div>
    </div>

    <div class="stat-card" style="--stat-color: #7c6fff">
        <div class="stat-icon" style="background:#f0efff">
            <svg fill="none" stroke="#7c6fff" stroke-width="2" viewBox="0 0 24 24">
                <path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-val">{{ $stats['total'] }}</div>
            <div class="stat-lbl">Total Booking</div>
            @if(isset($stats['total_today']))
            <div style="font-size:10.5px;color:var(--text-muted);margin-top:4px">
                +{{ $stats['total_today'] }} hari ini
            </div>
            @endif
        </div>
    </div>

    <div class="stat-card" style="--stat-color: #9a6c00">
        <div class="stat-icon" style="background:var(--warning-soft)">
            <svg fill="none" stroke="#9a6c00" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-val">{{ $stats['pending'] }}</div>
            <div class="stat-lbl">Menunggu Konfirmasi</div>
        </div>
    </div>

    <div class="stat-card" style="--stat-color: var(--brand)">
        <div class="stat-icon" style="background:var(--accent-soft)">
            <svg fill="none" stroke="var(--brand)" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-val">{{ $stats['confirmed'] }}</div>
            <div class="stat-lbl">Dikonfirmasi</div>
        </div>
    </div>

    <div class="stat-card" style="--stat-color: var(--success)">
        <div class="stat-icon" style="background:var(--success-soft)">
            <svg fill="none" stroke="var(--success)" stroke-width="2" viewBox="0 0 24 24">
                <path d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-val">{{ $stats['completed'] }}</div>
            <div class="stat-lbl">Selesai</div>
        </div>
    </div>

    <div class="stat-card" style="--stat-color: var(--danger)">
        <div class="stat-icon" style="background:var(--danger-soft)">
            <svg fill="none" stroke="var(--danger)" stroke-width="2" viewBox="0 0 24 24">
                <path d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-val">{{ $stats['cancelled'] ?? 0 }}</div>
            <div class="stat-lbl">Dibatalkan</div>
        </div>
    </div>
</div>

{{-- Enhanced Filter Section --}}
<div class="filter-section">
    <div class="filter-header">
        <div class="filter-title">🔍 Filter & Pencarian</div>
        <div class="filter-presets">
            <button class="preset-btn {{ !request()->hasAny(['date_from','date_to','preset']) ? 'active' : '' }}" onclick="applyPreset('all')">
                Semua
            </button>
            <button class="preset-btn {{ request('preset')=='today' ? 'active' : '' }}" onclick="applyPreset('today')">
                Hari Ini
            </button>
            <button class="preset-btn {{ request('preset')=='week' ? 'active' : '' }}" onclick="applyPreset('week')">
                Minggu Ini
            </button>
            <button class="preset-btn {{ request('preset')=='month' ? 'active' : '' }}" onclick="applyPreset('month')">
                Bulan Ini
            </button>
            <button class="preset-btn {{ request('preset')=='last_month' ? 'active' : '' }}" onclick="applyPreset('last_month')">
                Bulan Lalu
            </button>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.booking.ticket.index') }}" id="filterForm">
        <div class="filter-bar">
            <input type="text"
                   name="search"
                   placeholder="🔍  Cari nama, email, kode, nomor HP..."
                   value="{{ request('search') }}"
                   style="min-width:280px">

            <div class="date-range">
                <input type="date" name="date_from" value="{{ request('date_from') }}" placeholder="Dari">
                <span style="color:var(--text-muted)">—</span>
                <input type="date" name="date_to" value="{{ request('date_to') }}" placeholder="Sampai">
            </div>

            <select name="status">
                <option value="">Semua Status</option>
                <option value="pending"   @selected(request('status')=='pending')>⏳ Menunggu</option>
                <option value="confirmed" @selected(request('status')=='confirmed')>✅ Dikonfirmasi</option>
                <option value="completed" @selected(request('status')=='completed')>🎉 Selesai</option>
                <option value="cancelled" @selected(request('status')=='cancelled')>❌ Dibatalkan</option>
            </select>



            <select name="sort_by">
                <option value="created_desc" @selected(request('sort_by')=='created_desc')>Terbaru</option>
                <option value="created_asc" @selected(request('sort_by')=='created_asc')>Terlama</option>
                <option value="visit_date_asc" @selected(request('sort_by')=='visit_date_asc')>Kunjungan: Terdekat</option>
                <option value="visit_date_desc" @selected(request('sort_by')=='visit_date_desc')>Kunjungan: Terjauh</option>
                <option value="total_desc" @selected(request('sort_by')=='total_desc')>Total: Tertinggi</option>
                <option value="total_asc" @selected(request('sort_by')=='total_asc')>Total: Terendah</option>
            </select>

            <input type="hidden" name="preset" id="presetInput" value="{{ request('preset') }}">

            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search','date_from','date_to','status','sort_by','preset']))
                <a href="{{ route('admin.booking.ticket.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card">
    {{-- Table Controls --}}
    <div class="table-controls">
        <div class="table-options" style="flex:1">
            <div class="bulk-actions" id="bulkActions">
                <span class="selected-count" id="selectedCount">0 dipilih</span>
                <button class="btn btn-sm btn-outline" onclick="bulkUpdateStatus()">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Update Status
                </button>
                <button class="btn btn-sm btn-danger" onclick="bulkDelete()">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus
                </button>
            </div>
        </div>

        <div style="display:flex;gap:10px;align-items:center">
            <div class="export-group">
                <button class="btn-export" onclick="exportData('excel')">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Excel
                </button>
                <button class="btn-export" onclick="exportData('pdf')">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    PDF
                </button>
            </div>

            <div class="per-page">
                <span>Tampilkan</span>
                <select onchange="changePerPage(this.value)">
                    <option value="10" @selected(request('per_page')==10)>10</option>
                    <option value="25" @selected(request('per_page')==25)>25</option>
                    <option value="50" @selected(request('per_page')==50)>50</option>
                    <option value="100" @selected(request('per_page')==100)>100</option>
                </select>
            </div>

            {{-- View Toggle (Optional: untuk future calendar view) --}}
            {{-- <div class="view-toggle">
                <button class="view-btn active">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                </button>
                <button class="view-btn">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </button>
            </div> --}}
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:40px">
                        <input type="checkbox" class="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                    </th>
                    <th class="sortable" onclick="sortTable('booking_code')">Kode</th>
                    <th class="sortable" onclick="sortTable('name')">Pengunjung</th>
                    <th class="sortable" onclick="sortTable('visit_date')">Tanggal Kunjungan</th>
                    <th>Sesi</th>
                    <th>Tiket</th>
                    <th class="sortable" onclick="sortTable('total')">Total</th>
                    <th>Status</th>

<th class="sortable" onclick="sortTable('created_at')">Dipesan</th>  {{-- ← tambah ini --}}

                    <th style="text-align:center;width:140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                <tr>
                    <td onclick="event.stopPropagation()">
                        <input type="checkbox" class="checkbox row-checkbox" value="{{ $b->id }}" onchange="updateBulkActions()">
                    </td>
                    <td style="cursor:pointer" onclick="openDetailModal({{ $b->id }})">
                        <span style="font-family:monospace;font-size:12px;font-weight:700;color:var(--brand)">{{ $b->booking_code }}</span>
                        @if($b->promo_code)
                            <br><span style="font-size:10px;color:var(--success)">🏷 {{ $b->promo_code }}</span>
                        @endif
                    </td>
                    <td style="cursor:pointer" onclick="openDetailModal({{ $b->id }})">
                        <div style="font-weight:600">{{ $b->name }}</div>
                        <div style="font-size:11.5px;color:var(--text-muted)">{{ $b->email }}</div>
                        <div style="font-size:11.5px;color:var(--text-muted)">{{ $b->phone }}</div>
                    </td>
                    <td style="cursor:pointer" onclick="openDetailModal({{ $b->id }})">
                        <div style="font-weight:600">{{ $b->visit_date->translatedFormat('d M Y') }}</div>
                        <div style="font-size:11.5px;color:var(--text-muted)">{{ $b->city ?: '—' }}</div>
                    </td>
                    <td style="font-size:12.5px;cursor:pointer" onclick="openDetailModal({{ $b->id }})">{{ $b->session_time }}</td>
                    <td style="cursor:pointer" onclick="openDetailModal({{ $b->id }})">
                        <div class="tkt-items">
                            @foreach($b->ticket_items as $item)
                            <div class="tkt-item-line">
                                <strong>{{ $item['qty'] }}×</strong> {{ $item['name'] }}
                            </div>
                            @endforeach
                        </div>
                    </td>
                    <td style="cursor:pointer" onclick="openDetailModal({{ $b->id }})">
                        <div style="font-weight:700;color:var(--text)">{{ $b->formattedTotal() }}</div>
                        @if($b->discount_amount > 0)
                            <div style="font-size:11px;color:var(--success)">
                                − Rp {{ number_format($b->discount_amount,0,',','.') }}
                            </div>
                        @endif
                    </td>
                    <td onclick="event.stopPropagation()">
                        <form method="POST" action="{{ route('admin.booking.ticket.updateStatus', $b) }}" class="status-form">
                            @csrf
                            <select name="status" onchange="this.form.submit()"
                                class="status-select status-{{ $b->status }}">
                                <option value="pending"   @selected($b->status=='pending')>⏳ Menunggu</option>
                                <option value="confirmed" @selected($b->status=='confirmed')>✅ Dikonfirmasi</option>
                                <option value="completed" @selected($b->status=='completed')>🎉 Selesai</option>
                                <option value="cancelled" @selected($b->status=='cancelled')>❌ Dibatalkan</option>
                            </select>
                        </form>
                    </td>
                    {{-- setelah td status --}}
<td style="cursor:pointer;white-space:nowrap" onclick="openDetailModal({{ $b->id }})">
    <div style="font-size:12px;font-weight:600">
        {{ $b->created_at->format('d M Y') }}
    </div>
    <div style="font-size:11px;color:var(--text-muted)">
        {{ $b->created_at->format('H:i') }} WIB
    </div>
    <div style="font-size:10.5px;color:var(--text-muted)">
        {{ $b->created_at->diffForHumans() }}
    </div>
</td>
                    <td onclick="event.stopPropagation()" style="text-align:center;white-space:nowrap">


                        {{-- Edit --}}
                        <button class="btn btn-sm btn-outline btn-icon-sm"
                                onclick="openEditModal({{ $b->id }})"
                                title="Edit">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        {{-- WhatsApp --}}
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$b->phone) }}"
                           target="_blank"
                           class="btn btn-sm btn-outline btn-icon-sm"
                           title="Chat WhatsApp"
                           style="color:#25d366;border-color:#c8f0d8">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                        {{-- Print Ticket --}}
                        <button class="btn btn-sm btn-outline btn-icon-sm"
                                onclick="printTicket({{ $b->id }})"
                                title="Print Tiket">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                        </button>
                        {{-- Hapus --}}
                        <form method="POST" action="{{ route('admin.booking.ticket.destroy', $b) }}"
                              style="display:inline"
                              onsubmit="return confirm('Hapus booking {{ $b->booking_code }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger btn-icon-sm" title="Hapus">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>

                {{-- Hidden data untuk modal --}}
                <tr id="modal-data-{{ $b->id }}" style="display:none"
                    data-name="{{ $b->name }}"
                    data-code="{{ $b->booking_code }}"
                    data-email="{{ $b->email }}"
                    data-phone="{{ $b->phone }}"
                    data-city="{{ $b->city ?: '—' }}"
                    data-date="{{ $b->visit_date->translatedFormat('d F Y') }}"
                    data-sess="{{ $b->session_time }}"
                    data-total="{{ $b->formattedTotal() }}"
                    data-sub="Rp {{ number_format($b->subtotal,0,',','.') }}"
                    data-disc="{{ $b->discount_amount > 0 ? '− Rp '.number_format($b->discount_amount,0,',','.') : '—' }}"
                    data-promo="{{ $b->promo_code ?: '—' }}"
                    data-status="{{ $b->statusLabel() }}"
                    data-created="{{ $b->created_at->format('d M Y H:i') }}"
                    data-items='@json($b->ticket_items)'
                ></tr>

                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:48px;color:var(--text-muted)">
                        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24" style="display:block;margin:0 auto 12px;opacity:.3">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Belum ada data booking
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div style="padding:16px 22px;border-top:1px solid var(--border)">
        {{ $bookings->appends(request()->query())->links() }}
    </div>
    @endif
</div>

{{-- Detail Modal --}}
<div class="modal-backdrop" id="detailModal" onclick="closeModal('detailModal', event)">
    <div class="modal-box" onclick="event.stopPropagation()">
        <button class="modal-close" onclick="closeModal('detailModal')">&times;</button>
        <div class="modal-title" id="m-title">Detail Booking</div>
        <div id="m-body"></div>
    </div>
</div>

{{-- Create/Edit Booking Modal --}}
<div class="modal-backdrop" id="createModal" onclick="closeModal('createModal', event)">
    <div class="modal-box large" onclick="event.stopPropagation()">
        <button class="modal-close" onclick="closeModal('createModal')">&times;</button>
        <div class="modal-title" id="form-title">Tambah Booking Baru</div>

        <form method="POST" action="{{ route('admin.booking.ticket.store') }}" id="bookingForm">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="id" id="bookingId">

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label required">Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label required">Email</label>
                    <input type="email" name="email" class="form-input" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label required">No HP / WhatsApp</label>
                    <input type="text" name="phone" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kota Asal</label>
                    <input type="text" name="city" class="form-input">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label required">Tanggal Kunjungan</label>
                    <input type="date" name="visit_date" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label required">Sesi</label>
                    <select name="session_time" class="form-select" required>
                        <option value="">Pilih Sesi</option>
                        <option value="09:00 - 11:00">09:00 - 11:00</option>
                        <option value="11:00 - 13:00">11:00 - 13:00</option>
                        <option value="13:00 - 15:00">13:00 - 15:00</option>
                        <option value="15:00 - 17:00">15:00 - 17:00</option>
                    </select>
                </div>
            </div>

            <div class="form-grid single">
                <div class="form-group">
                    <label class="form-label required">Tiket</label>
                    <div id="ticketItems" style="display:flex;flex-direction:column;gap:8px">
                        {{-- Ticket items akan di-generate di sini --}}
                        <div style="display:flex;gap:8px;align-items:center">
                            <select class="form-select" style="flex:1" name="tickets[0][id]" required>
                                <option value="">Pilih Tiket</option>
                                {{-- Options akan di-load dari database --}}
                            </select>
                            <input type="number" class="form-input" style="width:80px" name="tickets[0][qty]" placeholder="Qty" min="1" value="1">
                            <button type="button" class="btn btn-sm btn-outline" onclick="addTicketRow()">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Kode Promo</label>
                    <input type="text" name="promo_code" class="form-input" placeholder="Optional">
                </div>
                <div class="form-group">
                    <label class="form-label required">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending">⏳ Menunggu</option>
                        <option value="confirmed">✅ Dikonfirmasi</option>
                        <option value="completed">🎉 Selesai</option>
                        <option value="cancelled">❌ Dibatalkan</option>
                    </select>
                </div>
            </div>

            <div class="form-grid single">
                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-textarea" placeholder="Catatan tambahan (optional)"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('createModal')">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Booking
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Detail Modal ──
function openDetailModal(id) {
    const r = document.getElementById('modal-data-' + id);
    if (!r) return;

    const d = r.dataset;
    const items = JSON.parse(d.items || '[]');
    const itemHtml = items.map(i =>
        `<div style="display:flex;justify-content:space-between;font-size:12.5px;padding:4px 0">
            <span>${i.name} × ${i.qty}</span>
            <span style="font-weight:600">Rp ${Number(i.subtotal).toLocaleString('id-ID')}</span>
         </div>`
    ).join('');

    document.getElementById('m-title').textContent = 'Detail Booking — ' + d.code;
    document.getElementById('m-body').innerHTML = `
        <div class="modal-row"><span class="lbl">Kode Booking</span><span class="val" style="font-family:monospace;color:var(--brand);font-weight:700">${d.code}</span></div>
        <div class="modal-row"><span class="lbl">Nama</span><span class="val">${d.name}</span></div>
        <div class="modal-row"><span class="lbl">Email</span><span class="val">${d.email}</span></div>
        <div class="modal-row"><span class="lbl">No HP / WA</span><span class="val">${d.phone}</span></div>
        <div class="modal-row"><span class="lbl">Kota Asal</span><span class="val">${d.city}</span></div>
        <div class="modal-row"><span class="lbl">Tanggal Kunjungan</span><span class="val">${d.date}</span></div>
        <div class="modal-row"><span class="lbl">Sesi</span><span class="val">${d.sess}</span></div>
        <div class="modal-row"><span class="lbl">Tiket</span><span class="val" style="flex:1">${itemHtml}</span></div>
        <div class="modal-row"><span class="lbl">Sub Total</span><span class="val">${d.sub}</span></div>
        <div class="modal-row"><span class="lbl">Diskon (${d.promo})</span><span class="val" style="color:var(--success)">${d.disc}</span></div>
        <div class="modal-row"><span class="lbl">Total</span><span class="val" style="font-weight:800;font-size:15px">${d.total}</span></div>
        <div class="modal-row"><span class="lbl">Status</span><span class="val">${d.status}</span></div>
        <div class="modal-row"><span class="lbl">Dipesan</span><span class="val">${d.created}</span></div>
    `;
    document.getElementById('detailModal').classList.add('open');
}

// ── Create/Edit Modal ──
function openCreateModal() {
    document.getElementById('form-title').textContent = 'Tambah Booking Baru';
    document.getElementById('bookingForm').reset();
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('bookingId').value = '';
    document.getElementById('bookingForm').action = '{{ route("admin.booking.ticket.store") }}';
    document.getElementById('createModal').classList.add('open');
}

function openEditModal(id) {
    // Implementasi edit - fetch data booking dan populate form
    document.getElementById('form-title').textContent = 'Edit Booking';
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('bookingId').value = id;
    // TODO: Fetch data dan populate form
    document.getElementById('createModal').classList.add('open');
}

function addTicketRow() {
    const container = document.getElementById('ticketItems');
    const index = container.children.length;
    const row = document.createElement('div');
    row.style.cssText = 'display:flex;gap:8px;align-items:center';
    row.innerHTML = `
        <select class="form-select" style="flex:1" name="tickets[${index}][id]" required>
            <option value="">Pilih Tiket</option>
            {{-- Options akan di-load dari database --}}
        </select>
        <input type="number" class="form-input" style="width:80px" name="tickets[${index}][qty]" placeholder="Qty" min="1" value="1">
        <button type="button" class="btn btn-sm btn-danger" onclick="this.parentElement.remove()">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    `;
    container.appendChild(row);
}

function closeModal(modalId, e) {
    if (!e || e.target === document.getElementById(modalId))
        document.getElementById(modalId).classList.remove('open');
}

// ── Bulk Actions ──
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.row-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
        if (checkbox.checked) {
            cb.closest('tr').classList.add('selected');
        } else {
            cb.closest('tr').classList.remove('selected');
        }
    });
    updateBulkActions();
}

function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    const count = checkboxes.length;
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');

    selectedCount.textContent = count + ' dipilih';

    if (count > 0) {
        bulkActions.style.display = 'flex';
    } else {
        bulkActions.style.display = 'none';
    }

    // Update row styling
    document.querySelectorAll('.row-checkbox').forEach(cb => {
        if (cb.checked) {
            cb.closest('tr').classList.add('selected');
        } else {
            cb.closest('tr').classList.remove('selected');
        }
    });
}

function bulkUpdateStatus() {
    const selected = Array.from(document.querySelectorAll('.row-checkbox:checked'))
                         .map(cb => cb.value);
    if (selected.length === 0) return;

    const status = prompt('Update status ke:\npending / confirmed / completed / cancelled');
    const valid  = ['pending','confirmed','completed','cancelled'];
    if (!status || !valid.includes(status)) {
        alert('Status tidak valid!');
        return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.booking.ticket.bulkUpdateStatus") }}';
    form.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}">
                      <input type="hidden" name="status" value="${status}">`;
    selected.forEach(id => {
        form.innerHTML += `<input type="hidden" name="ids[]" value="${id}">`;
    });
    document.body.appendChild(form);
    form.submit();
}

function bulkDelete() {
    const selected = Array.from(document.querySelectorAll('.row-checkbox:checked'))
                         .map(cb => cb.value);
    if (selected.length === 0) return;
    if (!confirm(`Hapus ${selected.length} booking yang dipilih?`)) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.booking.ticket.bulkDestroy") }}';
    form.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}">
                      <input type="hidden" name="_method" value="DELETE">`;
    selected.forEach(id => {
        form.innerHTML += `<input type="hidden" name="ids[]" value="${id}">`;
    });
    document.body.appendChild(form);
    form.submit();
}

// ── Export Functions ──
function exportData(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);
    window.location.href = '{{ route("admin.booking.ticket.index") }}?' + params.toString();
}

// ── Per Page ──
function changePerPage(value) {
    const params = new URLSearchParams(window.location.search);
    params.set('per_page', value);
    window.location.href = '{{ route("admin.booking.ticket.index") }}?' + params.toString();
}

// ── Date Presets ──
function applyPreset(preset) {
    const form = document.getElementById('filterForm');
    const presetInput = document.getElementById('presetInput');

    // Clear date inputs
    form.querySelector('[name="date_from"]').value = '';
    form.querySelector('[name="date_to"]').value = '';

    if (preset === 'all') {
        presetInput.value = '';
    } else {
        presetInput.value = preset;
    }

    form.submit();
}

// ── Print Ticket ──
function printTicket(id) {
    window.open('{{ route("admin.booking.ticket.index") }}/' + id + '/print', '_blank');
}

// ── Keyboard Shortcuts ──
document.addEventListener('keydown', e => {
    if(e.key === 'Escape') {
        closeModal('detailModal');
        closeModal('createModal');
    }

    // Ctrl/Cmd + K untuk search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.querySelector('[name="search"]').focus();
    }

    // Ctrl/Cmd + N untuk create
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        openCreateModal();
    }
});
// ── Hide loading saat halaman selesai dimuat ──
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('loading').style.display = 'none';
});
// ── Auto-refresh stats (optional) ──
// setInterval(() => {
//     // Fetch updated stats
// }, 60000); // Every minute
</script>
@endpush
