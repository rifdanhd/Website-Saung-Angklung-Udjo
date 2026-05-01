@extends('layouts.app')
@section('title', 'Book Now | Saung Angklung Udjo')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
        --navy-deep:   #0f1035;
        --navy-mid:    #1a1b55;
        --navy-light:  #2d2f9e;
        --gold:        #d4a843;
        --gold-light:  #f0c96a;
        --gold-pale:   #fdf3dc;
        --cream:       #faf7f0;
        --text-dark:   #1a1a1a;
        --text-mid:    #4a4a4a;
        --intl:        #2a2a7a;
        --intl-light:  #3a3aaa;
    }
    body { background: var(--cream); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-dark); min-height: 100vh; overflow-x: hidden; }

    /* ── HERO FULLSCREEN LAYOUT ── */
    .hero {
        position: relative;
        min-height: 100vh; /* Full screen */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 100px 20px 40px; /* Padding atas disesuaikan untuk Navbar */
        overflow: hidden;
        isolation: isolate;
        background: var(--navy-deep);
    }
    .hero-bg-img {
        position: absolute; inset: 0; z-index: 0;
        width: 100%; height: 100%;
        object-fit: cover; object-position: center;
        animation: heroZoom 18s ease-in-out infinite alternate;
    }
    @keyframes heroZoom {
        0%   { transform: scale(1); }
        100% { transform: scale(1.06); }
    }
    .hero::before {
        content: '';
        position: absolute; inset: 0; z-index: 1;
        background: linear-gradient(180deg,
            rgba(15,16,53,.85)  0%,
            rgba(26,27,85,.75) 45%,
            rgba(15,16,53,.90)  100%);
    }

    /* Grid Layout untuk membagi Kiri (Teks) dan Kanan (Form) */
    .hero-container {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 480px; /* Teks ambil sisa ruang, Form lebar fix 480px */
        gap: 60px;
        align-items: center;
    }

    /* ── HERO TEXT SIDE ── */
    .hero-text-side {
        display: flex;
        flex-direction: column;
        align-items: flex-start; /* Rata kiri untuk desktop */
        text-align: left;
    }
    .hero-eyebrow {
        font-size: 11px; font-weight: 700;
        letter-spacing: 4px; text-transform: uppercase;
        color: var(--gold-light);
        margin-bottom: 16px;
        padding: 6px 18px;
        border: 1px solid rgba(212,168,67,.35);
        border-radius: 50px;
        backdrop-filter: blur(4px);
        background: rgba(212,168,67,.08);
    }
    .hero h1 {
        font-family: 'Amiri', serif;
        font-size: clamp(36px, 5vw, 68px);
        font-weight: 700; color: #fff; line-height: 1.1;
        text-shadow: 0 2px 24px rgba(0,0,0,.5);
        margin-bottom: 12px;
    }
    .hero h1 span { color: var(--gold-light); }
    .hero-tagline {
        font-size: clamp(14px, 1.5vw, 16px);
        color: rgba(255,255,255,.8);
        margin-top: 10px;
        line-height: 1.6;
        letter-spacing: .4px;
        max-width: 90%;
    }
    .hero-meta {
        display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
        margin-top: 24px;
        font-size: 13px; color: rgba(255,255,255,.7);
        letter-spacing: .3px;
    }
    .hero-meta span { display: flex; align-items: center; gap: 6px; }
    .hero-meta svg { width: 14px; height: 14px; opacity: .8; color: var(--gold-light); }

    /* ── FORM CARD (DI DALAM HERO) ── */
    .card-book { 
        background: #fff; 
        border-radius: 24px; 
        padding: 32px 28px; 
        box-shadow: 0 24px 80px rgba(0,0,0,.4), 0 4px 12px rgba(0,0,0,.2); 
        border: 1px solid rgba(212,168,67,.12); 
        width: 100%;
        /* Limit tinggi agar form bisa di-scroll jika layar laptop user kecil */
        max-height: 85vh;
        overflow-y: auto;
        /* Styling Scrollbar */
        scrollbar-width: thin;
        scrollbar-color: var(--gold-light) #f0f0f0;
    }
    .card-book::-webkit-scrollbar { width: 6px; }
    .card-book::-webkit-scrollbar-track { background: #f0f0f0; border-radius: 10px; }
    .card-book::-webkit-scrollbar-thumb { background: var(--gold-light); border-radius: 10px; }

    .form-section-title { font-family: 'Amiri', serif; font-size: 22px; font-weight: 700; color: var(--navy-deep); margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }
    .form-section-sub { font-size: 13px; color: #888; margin-bottom: 22px; }
    .field-group { margin-bottom: 16px; }
    .field-group label { display: block; font-size: 12px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: var(--navy-mid); margin-bottom: 6px; }
    .field-group input, .field-group select { width: 100%; padding: 14px 16px; border-radius: 14px; border: 1.5px solid #e0ddd5; font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-dark); background: #fafaf8; transition: border-color .2s, box-shadow .2s; outline: none; appearance: none; }
    .field-group input:focus, .field-group select:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(212,168,67,.15); background: #fff; }
    .field-group input.input-error, .field-group select.input-error { border-color: #e53e3e; }
    .field-error-msg { color: #e53e3e; font-size: 12px; margin-top: 5px; display: none; }
    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .select-wrapper { position: relative; }
    .select-wrapper::after { content: '▾'; position: absolute; right: 16px; top: 50%; transform: translateY(-50%); color: var(--text-mid); pointer-events: none; font-size: 14px; }

    /* ── TICKET SECTIONS ── */
    .ticket-section { border-radius: 18px; padding: 20px; margin-bottom: 16px; border: 1.5px solid; }
    .ticket-section.domestik { background: linear-gradient(135deg, #f0f0ff, #e8e8fa); border-color: rgba(45,47,158,.2); }
    .ticket-section.mancanegara { background: linear-gradient(135deg, #f0f0ff, #eaeaf8); border-color: rgba(26,27,85,.18); }
    .ticket-section-header { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
    .ticket-section-icon { font-size: 26px; line-height: 1; margin-top: 3px; }
    .ticket-section-title { font-size: 15px; font-weight: 700; color: var(--navy-deep); margin-bottom: 2px; }
    .ticket-section.mancanegara .ticket-section-title { color: var(--intl); }
    .ticket-section-sub { font-size: 12px; color: #888; }
    .ticket-price-info { margin-left: auto; text-align: right; display: flex; flex-direction: column; gap: 3px; }
    .tpi-item { font-size: 12px; color: var(--text-mid); white-space: nowrap; }
    .tpi-item strong { color: var(--navy-deep); }
    .ticket-section.mancanegara .tpi-item strong { color: var(--intl); }
    .ticket-section.domestik .field-group input:focus { border-color: var(--navy-light); box-shadow: 0 0 0 3px rgba(45,47,158,.12); }
    .ticket-section.mancanegara .field-group input:focus { border-color: var(--intl-light); box-shadow: 0 0 0 3px rgba(58,58,170,.12); }
    .ticket-section.mancanegara .field-group label { color: var(--intl); }
    .badge-tag { display: inline-block; border-radius: 20px; font-size: 10px; font-weight: 700; letter-spacing: .5px; padding: 2px 10px; text-transform: uppercase; margin-left: 6px; vertical-align: middle; }
    .badge-domestic { background: var(--navy-light); color: #fff; }
    .badge-intl { background: rgba(26,27,85,.12); color: var(--intl); border: 1px solid rgba(26,27,85,.2); }

    /* ── TOTAL SUMMARY ── */
    .total-summary { background: linear-gradient(135deg, var(--navy-deep), var(--navy-mid)); border-radius: 18px; padding: 20px 22px; margin: 20px 0 24px; color: #fff; }
    .ts-title { display: flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: var(--gold-light); margin-bottom: 14px; }
    .ts-rows { display: flex; flex-direction: column; gap: 8px; }
    .ts-row { display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: rgba(255,255,255,.75); }
    .ts-row .ts-row-label { display: flex; align-items: center; gap: 6px; }
    .ts-row .ts-flag { font-size: 15px; }
    .ts-row-amount { color: #fff; font-weight: 600; }
    .ts-divider { height: 1px; background: rgba(255,255,255,.15); margin: 12px 0; }
    .ts-total-row { display: flex; justify-content: space-between; align-items: center; font-size: 15px; font-weight: 700; color: #fff; }
    .ts-grand { font-family: 'Amiri', serif; font-size: 22px; color: var(--gold-light); }
    .ts-pax { margin-top: 6px; font-size: 11px; color: rgba(255,255,255,.4); text-align: right; letter-spacing: .5px; text-transform: uppercase; }
    .ts-empty { font-size: 13px; color: rgba(255,255,255,.35); text-align: center; padding: 8px 0; font-style: italic; }

    .btn-book { width: 100%; background: linear-gradient(135deg, var(--navy-deep), var(--navy-light)); color: #fff; border: none; padding: 18px 20px; border-radius: 50px; font-weight: 700; font-size: 15px; font-family: 'Plus Jakarta Sans', sans-serif; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 8px; transition: transform .2s, box-shadow .2s; box-shadow: 0 6px 20px rgba(15,16,53,.28); position: relative; overflow: hidden; letter-spacing: .3px; }
    .btn-book::after { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,.08)); }
    .btn-book:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(15,16,53,.36); }
    .btn-book svg { width: 20px; height: 20px; flex-shrink: 0; }

    .note-box { margin-top: 24px; background: linear-gradient(135deg, #f0f0ff, #eaeaf8); border: 1px solid rgba(45,47,158,.15); border-radius: 16px; padding: 18px 20px; }
    .note-title { font-weight: 700; font-size: 12px; color: var(--navy-mid); letter-spacing: .5px; text-transform: uppercase; margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }
    .note-title svg { width: 14px; height: 14px; }
    .note-list { list-style: none; }
    .note-list li { font-size: 13px; color: var(--text-mid); padding: 4px 0 4px 20px; position: relative; line-height: 1.5; }
    .note-list li::before { content: '◆'; position: absolute; left: 0; color: var(--gold); font-size: 8px; top: 7px; }

    .alert-error { background: #fff0f0; border: 1px solid #fcc; border-radius: 12px; padding: 12px 16px; margin-bottom: 16px; font-size: 13px; color: #c00; display: flex; align-items: flex-start; gap: 8px; }
    .alert-error svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px; }

    .notif-popup { position: fixed; bottom: 24px; left: 20px; z-index: 9999; background: #fff; border-radius: 14px; padding: 12px 32px 12px 16px; box-shadow: 0 8px 32px rgba(15,16,53,.18), 0 2px 8px rgba(0,0,0,.08); max-width: 260px; min-width: 190px; border-left: 4px solid var(--navy-light); transform: translateX(-320px); opacity: 0; transition: transform .45s cubic-bezier(.34,1.56,.64,1), opacity .35s ease; pointer-events: none; }
    .notif-popup.show { transform: translateX(0); opacity: 1; pointer-events: auto; }
    .notif-name { font-size: 12px; font-weight: 700; color: var(--text-dark); line-height: 1.3; margin-bottom: 3px; }
    .notif-desc { font-size: 11px; color: #888; line-height: 1.4; }
    .notif-desc strong { color: var(--navy-light); }
    .notif-time { font-size: 10px; color: #bbb; margin-top: 3px; display: block; }
    .notif-close { position: absolute; top: 8px; right: 10px; font-size: 13px; color: #ccc; cursor: pointer; background: none; border: none; padding: 0; line-height: 1; transition: color .2s; }
    .notif-close:hover { color: #999; }

    /* ── RESPONSIVE PADA MOBILE & TABLET ── */
    @media (max-width: 992px) {
        .hero { height: auto; padding: 120px 20px 60px; }
        .hero-container { grid-template-columns: 1fr; text-align: center; gap: 40px; }
        .hero-text-side { align-items: center; text-align: center; }
        .hero-tagline { max-width: 100%; margin: 10px auto 0; }
        .hero-meta { justify-content: center; }
        .card-book { max-height: none; overflow-y: visible; } /* Matikan scroll internal di mobile */
    }
    @media (max-width: 520px) {
        .card-book { padding: 24px 16px; border-radius: 20px; }
        .field-row { grid-template-columns: 1fr; }
        .ticket-price-info { margin-left: 0; width: 100%; flex-direction: row; gap: 8px; }
        .ticket-section-header { flex-wrap: wrap; }
        .notif-popup { max-width: calc(100vw - 40px); }
        .hero h1 { font-size: clamp(32px, 8vw, 42px); }
    }
</style>

<section class="hero">
    <img src="{{ asset('img/performance.jpg') }}" class="hero-bg-img" alt="" aria-hidden="true">
    
    <div class="hero-container">
        
        <div class="hero-text-side">
            <span class="hero-eyebrow">Warisan Budaya</span>
           
            <p class="hero-tagline">Pesan tiket pertunjukan angklung dan nikmati pengalaman budaya Sunda yang autentik langsung dari sumbernya.</p>
            
            <div class="hero-meta">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Buka Setiap Hari
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Bandung, Indonesia
                </span>
            </div>
        </div>

        <div class="hero-form-side">
            <div class="card-book">
                <p class="form-section-title">Form Pemesanan Tiket</p>
                <p class="form-section-sub">Isi data di bawah ini dan kami akan konfirmasi pemesanan Anda melalui WhatsApp.</p>

                @if($errors->any())
                <div class="alert-error">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
                </div>
                @endif

                <form action="{{ route('promo.submit') }}" method="POST" id="formBook" novalidate>
                    @csrf

                    <div class="field-group">
                        <label>Nama</label>
                        <input type="text" name="nama" id="nama" placeholder="Masukkan nama lengkap atau nama grup" value="{{ old('nama') }}" required>
                    </div>

                    <div class="field-group">
                        <label>Kota Asal (Pemesan)</label>
                        <div class="select-wrapper">
                            <select name="kota" id="kota" required>
                                <option value="" disabled {{ old('kota') ? '' : 'selected' }}>Pilih kota asal...</option>
                                @php
                                    $kotaIndonesia = ['Jakarta Pusat','Jakarta Selatan','Jakarta Timur','Jakarta Barat','Jakarta Utara','Bandung','Surabaya','Medan','Semarang','Makassar','Palembang','Tangerang','Tangerang Selatan','Depok','Bekasi','Bogor','Yogyakarta','Malang','Solo','Cimahi','Tasikmalaya','Cirebon','Sukabumi','Garut','Purwakarta','Subang','Karawang','Cianjur','Banjarmasin','Balikpapan','Samarinda','Pontianak','Pekanbaru','Padang','Batam','Lampung','Manado','Denpasar','Mataram','Kupang','Ambon','Jayapura','Lainnya (Indonesia)'];
                                @endphp
                                @foreach($kotaIndonesia as $kota)
                                    <option value="{{ $kota }}" {{ old('kota') == $kota ? 'selected' : '' }}>{{ $kota }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    
                      <div class="field-group">
                        <label>Tanggal Kunjungan</label>
                        <div class="select-wrapper">
                            <select name="tanggal_kunjungan" id="tanggal_kunjungan" required>
                                <option value="" disabled {{ old('tanggal_kunjungan') ? '' : 'selected' }}>Pilih tanggal kunjungan...</option>
                                @php
                                    $start     = \Carbon\Carbon::now()->startOfDay();
                                    $end       = \Carbon\Carbon::now()->addDays(60);
                                    $namaHari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                                    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                                    $cur = $start->copy();
                                @endphp
                                @while ($cur->lte($end))
                                    @php $val = $cur->format('Y-m-d'); $label = $namaHari[$cur->dayOfWeek].', '.$cur->day.' '.$namaBulan[(int)$cur->month].' '.$cur->year; @endphp
                                    <option value="{{ $val }}" {{ old('tanggal_kunjungan') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @php $cur->addDay() @endphp
                                @endwhile
                            </select>
                        </div>
                    </div>
                    
                     <div class="field-group">
                        <label>No HP / WhatsApp <small style="font-weight:400;text-transform:none;color:#888">(Indonesia)</small></label>
                        <input type="tel" name="no_hp" id="no_hp" placeholder="Contoh: 08123456789 atau +6281234567" value="{{ old('no_hp') }}" required>
                        <div class="field-error-msg" id="no_hp_error">⚠️ Nomor HP harus nomor Indonesia yang valid (diawali 08 atau +62).</div>
                    </div>
                    

                    <div class="ticket-section domestik">
                        <div class="ticket-section-header">
                            <span class="ticket-section-icon">🇮🇩</span>
                            <div style="flex:1">
                                <div class="ticket-section-title">Tiket Domestik <span class="badge-tag badge-domestic">WNI</span></div>
                                <div class="ticket-section-sub">Warga Negara Indonesia / KTP Indonesia</div>
                            </div>
                            <div class="ticket-price-info" style="margin-bottom:14px;">
                                <span class="tpi-item"><strong>Rp 85.000</strong> / Dewasa</span>
                                <span class="tpi-item"><strong>Rp 60.000</strong> / Anak (3–11th)</span>
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field-group" style="margin-bottom:0">
                                <label>Dewasa</label>
                                <input type="number" name="jumlah_tiket_dewasa" id="jml_dom_dewasa" placeholder="0" min="0" max="100" value="{{ old('jumlah_tiket_dewasa', 0) }}" oninput="hitungTotal()">
                            </div>
                            <div class="field-group" style="margin-bottom:0">
                                <label>Anak (3–11th)</label>
                                <input type="number" name="jumlah_tiket_anak" id="jml_dom_anak" placeholder="0" min="0" max="100" value="{{ old('jumlah_tiket_anak', 0) }}" oninput="hitungTotal()">
                            </div>
                        </div>
                    </div>

                    <div class="ticket-section mancanegara">
                        <div class="ticket-section-header">
                            <span class="ticket-section-icon">🌏</span>
                            <div style="flex:1">
                                <div class="ticket-section-title" style="color:var(--intl)">Tiket Mancanegara <span class="badge-tag badge-intl">WNA</span></div>
                                <div class="ticket-section-sub">Wisatawan asing / Warga Negara Asing</div>
                            </div>
                            <div class="ticket-price-info">
                                <span class="tpi-item"><strong style="color:var(--intl)">Rp 120.000</strong> / Dewasa</span>
                                <span class="tpi-item"><strong style="color:var(--intl)">Rp 85.000</strong> / Anak (3–11th)</span>
                            </div>
                        </div>
                        <div class="field-row">
                            <div class="field-group" style="margin-bottom:0">
                                <label style="color:var(--intl)">Dewasa</label>
                                <input type="number" name="jumlah_tiket_manca_dewasa" id="jml_manca_dewasa" placeholder="0" min="0" max="100" value="{{ old('jumlah_tiket_manca_dewasa', 0) }}" oninput="hitungTotal()">
                            </div>
                            <div class="field-group" style="margin-bottom:0">
                                <label style="color:var(--intl)">Anak (3–11th)</label>
                                <input type="number" name="jumlah_tiket_manca_anak" id="jml_manca_anak" placeholder="0" min="0" max="100" value="{{ old('jumlah_tiket_manca_anak', 0) }}" oninput="hitungTotal()">
                            </div>
                        </div>
                    </div>

                    <div class="total-summary">
                        <div class="ts-title">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 7H6a2 2 0 00-2 2v9a2 2 0 002 2h9a2 2 0 002-2v-3"/><path d="M9 15h6m-6-4h3m-3-4h3"/><path d="M15 2l3 3-7 7H8v-3l7-7z"/></svg>
                            Ringkasan Pemesanan
                        </div>
                        <div id="ts-rows"><div class="ts-empty">Masukkan jumlah tiket untuk melihat ringkasan</div></div>
                        <div class="ts-divider"></div>
                        <div class="ts-total-row">
                            <span>Total Pembayaran</span>
                            <span id="ts-grand-total" class="ts-grand">Rp 0</span>
                        </div>
                        <div class="ts-pax" id="ts-pax">0 orang total</div>
                    </div>

                  

                   

                    <button type="submit" class="btn-book">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Pesan Sekarang via WhatsApp
                    </button>
                </form>

                <div class="note-box">
                    <div class="note-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
                        Informasi Penting
                    </div>
                    <ul class="note-list">
                       
                        <li>Harga tiket domestik berlaku untuk <strong>WNI (KTP Indonesia)</strong>. Wisatawan asing dikenakan harga mancanegara.</li>
                        <li>Campuran rombongan domestik & mancanegara <strong>dapat dilakukan dalam satu pemesanan</strong>.</li>
                        <li>Dilarang membawa makanan dan minuman dari luar area SAU.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</section>

<div class="notif-popup" id="notifPopup">
    <button class="notif-close" onclick="tutupNotif()" aria-label="Tutup">✕</button>
    <div class="notif-name" id="notifNama">—</div>
    <div class="notif-desc" id="notifDesc">baru saja memesan tiket</div>
    <span class="notif-time" id="notifTime">beberapa saat lalu</span>
</div>

<script>
    const HARGA = { dom_dewasa: 85000, dom_anak: 60000, manca_dewasa: 120000, manca_anak: 85000 };
    function fmt(n) { return 'Rp ' + n.toLocaleString('id-ID'); }

    function hitungTotal() {
        const domDewasa   = Math.max(0, parseInt(document.getElementById('jml_dom_dewasa').value)   || 0);
        const domAnak     = Math.max(0, parseInt(document.getElementById('jml_dom_anak').value)     || 0);
        const mancaDewasa = Math.max(0, parseInt(document.getElementById('jml_manca_dewasa').value) || 0);
        const mancaAnak   = Math.max(0, parseInt(document.getElementById('jml_manca_anak').value)   || 0);
        const sDD = domDewasa * HARGA.dom_dewasa, sDA = domAnak * HARGA.dom_anak;
        const sMD = mancaDewasa * HARGA.manca_dewasa, sMA = mancaAnak * HARGA.manca_anak;
        const grand = sDD + sDA + sMD + sMA;
        const rows = [];
        if (domDewasa > 0)   rows.push(`<div class="ts-row"><span class="ts-row-label"><span class="ts-flag">🇮🇩</span> Dewasa Domestik × ${domDewasa}</span><span class="ts-row-amount">${fmt(sDD)}</span></div>`);
        if (domAnak > 0)     rows.push(`<div class="ts-row"><span class="ts-row-label"><span class="ts-flag">🇮🇩</span> Anak Domestik × ${domAnak}</span><span class="ts-row-amount">${fmt(sDA)}</span></div>`);
        if (mancaDewasa > 0) rows.push(`<div class="ts-row"><span class="ts-row-label"><span class="ts-flag">🌏</span> Dewasa Mancanegara × ${mancaDewasa}</span><span class="ts-row-amount">${fmt(sMD)}</span></div>`);
        if (mancaAnak > 0)   rows.push(`<div class="ts-row"><span class="ts-row-label"><span class="ts-flag">🌏</span> Anak Mancanegara × ${mancaAnak}</span><span class="ts-row-amount">${fmt(sMA)}</span></div>`);
        document.getElementById('ts-rows').innerHTML = rows.length ? rows.join('') : '<div class="ts-empty">Masukkan jumlah tiket untuk melihat ringkasan</div>';
        document.getElementById('ts-grand-total').textContent = fmt(grand);
        document.getElementById('ts-pax').textContent = (domDewasa + domAnak + mancaDewasa + mancaAnak) + ' orang total';
    }

    const noHpInput = document.getElementById('no_hp');
    const noHpError = document.getElementById('no_hp_error');
    const indonesiaHP = /^(\+62|62|0)8[0-9]{8,11}$/;
    function validateHP() {
        const val = noHpInput.value.trim().replace(/[\s\-]/g, '');
        if (val && !indonesiaHP.test(val)) { noHpInput.classList.add('input-error'); noHpError.style.display = 'block'; return false; }
        noHpInput.classList.remove('input-error'); noHpError.style.display = 'none'; return true;
    }
    noHpInput.addEventListener('blur', validateHP);
    noHpInput.addEventListener('input', function() { if (noHpError.style.display === 'block') validateHP(); });

    document.getElementById('formBook').addEventListener('submit', function(e) {
        const total = (parseInt(document.getElementById('jml_dom_dewasa').value) || 0)
                    + (parseInt(document.getElementById('jml_dom_anak').value) || 0)
                    + (parseInt(document.getElementById('jml_manca_dewasa').value) || 0)
                    + (parseInt(document.getElementById('jml_manca_anak').value) || 0);
        let valid = validateHP();
        if (total < 1) { alert('Harap masukkan minimal 1 tiket.'); valid = false; }
        if (!valid) e.preventDefault();
    });

    hitungTotal();

    (function() {
        const pembeli = [
            { nama: 'Reza P.',          kota: 'Jakarta Selatan', tiket: '4 Dewasa'          },
            { nama: 'Winda A.N.',       kota: 'Depok',           tiket: '2 Dewasa'          },
            { nama: 'Rika Hapsari',     kota: 'Jakarta Timur',   tiket: '3 Dewasa + 2 Anak' },
            { nama: 'Farhan A.',        kota: 'Bekasi',          tiket: '2 Dewasa'          },
            { nama: 'Victory Outreach', kota: 'Bandung',         tiket: '13 tiket'          },
            { nama: 'Siti N.',          kota: 'Bandung',         tiket: '2 tiket campuran'  },
            { nama: 'Arini K.',         kota: 'Bekasi',          tiket: '4 tiket campuran'  },
            { nama: 'Dewi S.W.',        kota: 'Bandung',         tiket: '6 tiket campuran'  },
            { nama: 'Mochammad I.',     kota: 'Jakarta Timur',   tiket: '2 Dewasa'          },
        ];
        const waktuLalu = ['baru saja','1 menit lalu','2 menit lalu','3 menit lalu','5 menit lalu','7 menit lalu','10 menit lalu','12 menit lalu','15 menit lalu'];
        const popup = document.getElementById('notifPopup');
        const elNama = document.getElementById('notifNama'), elDesc = document.getElementById('notifDesc'), elTime = document.getElementById('notifTime');
        let idx = 0, hideTimer, showTimer, resumeTimer, userTyping = false;

        document.querySelectorAll('#formBook input, #formBook select').forEach(function(el) {
            el.addEventListener('focus', function() { userTyping = true; clearTimeout(resumeTimer); popup.classList.remove('show'); clearTimeout(hideTimer); clearTimeout(showTimer); });
            el.addEventListener('blur', function() { clearTimeout(resumeTimer); resumeTimer = setTimeout(function() { userTyping = false; showTimer = setTimeout(tampilkan, 1500); }, 3000); });
        });

        function tampilkan() {
            if (userTyping) return;
            const p = pembeli[idx % pembeli.length];
            elNama.textContent = p.nama + ' · ' + p.kota;
            elDesc.innerHTML = 'baru saja memesan <strong>' + p.tiket + '</strong>';
            elTime.textContent = waktuLalu[idx % waktuLalu.length];
            popup.classList.add('show'); idx++;
            clearTimeout(hideTimer); hideTimer = setTimeout(sembunyikan, 4000);
        }
        function sembunyikan() { popup.classList.remove('show'); clearTimeout(showTimer); if (!userTyping) showTimer = setTimeout(tampilkan, 2000 + Math.random() * 1000); }
        window.tutupNotif = function() { sembunyikan(); };
        setTimeout(tampilkan, 3000);
    })();
</script>

@endsection