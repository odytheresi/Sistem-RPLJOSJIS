<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Lokasi Stasiun - EVChargeHub</title>
<!-- Leaflet CSS untuk Peta -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    :root {
        --green: #3d9e71;
        --green-dark: #2f7d59;
        --green-soft: #e0f1e8;
        --text: #172033;
        --muted: #8390a5;
        --line: #e7ecf3;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f5f7fb;
        color: var(--text);
        display: flex;
        min-height: 100vh;
        font-size: 14px;
    }
    a { color: var(--green); text-decoration: none; }

    /* ===== SIDEBAR ===== */
    .sidebar {
        width: 240px;
        background: linear-gradient(180deg, #3d9e71, #2a7352);
        color: #fff;
        padding: 24px 16px;
        flex-shrink: 0;
    }
    .sidebar h1 { font-size: 18px; margin-bottom: 4px; }
    .sidebar .subtitle { font-size: 12px; color: #d4eee1; margin-bottom: 32px; }
    .sidebar nav a {
        display: block;
        color: #e6f5ed;
        text-decoration: none;
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 10px;
        font-size: 14px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        transition: background 0.2s, transform 0.2s;
    }
    .sidebar nav a:hover { background: rgba(255, 255, 255, 0.2); color: #fff; transform: translateX(3px); }
    .sidebar nav a.active {
        background: rgba(255, 255, 255, 0.28);
        border-color: rgba(255, 255, 255, 0.5);
        color: #fff;
        font-weight: 700;
    }

    /* ===== MAIN & TOPBAR ===== */
    .main { flex: 1; padding: 28px 32px; overflow-x: auto; min-width: 0; }
    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .topbar h2 { font-size: 22px; font-weight: 800; color: var(--text); }
    .topbar p { color: var(--muted); font-size: 12px; margin-top: 5px; }
    .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
    .actions form { margin: 0; }

    .section-title { font-size: 16px; font-weight: 800; margin: 0; }
    .section-subtitle { color: var(--muted); font-size: 12px; margin-top: 5px; }

    /* ===== BUTTON ===== */
    .btn {
        display: inline-block;
        padding: 9px 16px;
        border-radius: 9px;
        border: 1px solid transparent;
        font-size: 12px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        background: var(--green);
        color: #fff;
        transition: .2s;
    }
    .btn:hover { background: var(--green-dark); transform: translateY(-2px); color: #fff; }
    .btn-light { background: #fff; color: var(--text); border-color: var(--line); }
    .btn-light:hover { background: #f1f5f9; color: var(--text); }
    .btn-danger { background: #dc2626; color: #fff; }
    .btn-danger:hover { background: #b91c1c; }
    .btn-sm { padding: 6px 11px; font-size: 11px; }

    /* ===== ALERT ===== */
    .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 13px; }
    .alert-success { background: #dcfce7; color: #166534; }
    .alert-error { background: #fee2e2; color: #b91c1c; }
    .alert ul { margin: 6px 0 0 18px; }

    /* ===== PANEL ===== */
    .dashboard-panel {
        background: white;
        border: 1px solid var(--line);
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 22px;
    }
    .panel-header {
        padding: 20px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #edf0f5;
        flex-wrap: wrap;
    }
    .panel-header.tinted { background: linear-gradient(90deg, #eef8f2, #ffffff); }
    .panel-body { padding: 20px 22px; }
    .panel-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .panel-count {
        padding: 6px 10px;
        border-radius: 8px;
        background: var(--green-soft);
        color: var(--green-dark);
        font-size: 11px;
        font-weight: 700;
    }

    /* ===== TABLE ===== */
    .table-responsive { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 12px; white-space: nowrap; }
    th {
        padding: 14px 18px;
        text-align: left;
        background: #f8fafc;
        color: #78869b;
        font-weight: 700;
        border-bottom: 1px solid #edf0f5;
    }
    td { padding: 15px 18px; border-bottom: 1px solid #f0f2f6; color: #475569; vertical-align: middle; }
    tbody tr:last-child td { border-bottom: 0; }
    tbody tr:hover td { background: #fafcff; }
    td strong { color: var(--text); }
    .hint { color: #98a2b3; font-size: 11px; }
    .empty { text-align: center; color: #98a2b3; padding: 28px !important; font-size: 13px; }

    /* ===== BADGE ===== */
    .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        background: #f1f5f9;
        color: #64748b;
        text-transform: capitalize;
    }
    .badge.green, .badge-tersedia { background: #dcfce7; color: #166534; }
    .badge.orange, .badge-perbaikan { background: #ffedd5; color: #9a3412; }
    .badge.red, .badge-error { background: #fee2e2; color: #b91c1c; }
    .badge.blue, .badge-digunakan { background: #dbeafe; color: #1d4ed8; }

    .dashboard-footer { text-align: center; color: #98a2b3; font-size: 11px; padding: 10px; }

    @media (max-width: 900px) {
        body { flex-direction: column; }
        .sidebar { width: 100%; }
        .main { padding: 22px 18px; }
    }
</style>
<style>
    .search-box { margin-bottom: 24px; }
    .search-box input {
        width: 100%;
        padding: 14px 18px;
        font-size: 13px;
        font-family: inherit;
        color: var(--text);
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
        box-shadow: 0 4px 16px #16274805;
        outline: none;
        transition: .2s;
    }
    .search-box input::placeholder { color: #98a2b3; }
    .search-box input:focus { border-color: var(--green); box-shadow: 0 0 0 3px #3d9e7122; }
    .station-list { display: flex; flex-direction: column; }
    .table-title {
        font-size: 11px; font-weight: 800; color: #78869b;
        text-transform: uppercase; letter-spacing: .6px; margin-bottom: 12px;
    }
    .empty-text { color: #98a2b3; font-size: 12px; font-style: italic; }
    .empty-box {
        background: white; border: 1px solid var(--line); border-radius: 15px;
        padding: 48px 20px; text-align: center; color: #98a2b3; font-size: 13px;
        margin-bottom: 22px;
    }

    /* ===== PAGINATION (previous | 1 | 2 | next) - warna ikut palet hijau ===== */
    .pagination-wrap { margin: 4px 0 26px; }
    ul.pagination {
        display: inline-flex; list-style: none; flex-wrap: wrap;
        background: #fff; border: 1px solid var(--line); border-radius: 8px; overflow: hidden;
    }
    ul.pagination li + li { border-left: 1px solid var(--line); }
    ul.pagination a {
        display: block; padding: 10px 20px; min-width: 44px; text-align: center;
        color: var(--green-dark); font-size: 14px; font-weight: 600; cursor: pointer; user-select: none;
        text-decoration: none; background: #fff; transition: background .15s;
    }
    ul.pagination li:not(.disabled):not(.active) a:hover { background: var(--green-soft); }
    ul.pagination li.active a { background: var(--green); color: #fff; cursor: default; }
    ul.pagination li.disabled a { color: #98a2b3; cursor: not-allowed; }

    /* ===== PANEL NAVIGASI (ala Google Maps) ===== */
    .nav-layout { display: grid; grid-template-columns: 350px 1fr; min-height: 560px; }
    .nav-side { border-right: 1px solid #edf0f5; max-height: 620px; overflow-y: auto; padding: 16px; }
    .map-wrap { position: relative; min-height: 560px; }
    #map { position: absolute; inset: 0; z-index: 0; }

    .nav-status {
        font-size: 12px; padding: 10px 12px; border-radius: 10px; margin-bottom: 14px;
        background: #f1f5f9; color: #475569;
    }
    .nav-status.ok { background: #dcfce7; color: #166534; }
    .nav-status.err { background: #fee2e2; color: #b91c1c; }

    .st-item {
        border: 1px solid var(--line); border-radius: 12px; padding: 12px 14px;
        margin-bottom: 10px; cursor: pointer; transition: .2s; background: #fff;
    }
    .st-item:hover { border-color: #a6d8bf; transform: translateY(-2px); }
    .st-item.selected { border-color: var(--green); box-shadow: 0 0 0 3px #3d9e7122; background: #f6fcf9; }
    .st-item .st-name { font-weight: 800; font-size: 13px; }
    .st-item .st-addr { color: var(--muted); font-size: 11px; margin: 3px 0 8px; }
    .st-item .st-meta { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }

    /* Stasiun yang sedang tidak bisa digunakan */
    .st-item.down { background: #fafafa; border-style: dashed; }
    .st-item.down .st-name { color: #64748b; }
    .st-item.down:hover { border-color: #fca5a5; }
    .st-warn { margin-top: 8px; font-size: 11px; font-weight: 700; color: #b91c1c; }

    .route-card {
        display: none; border: 1px solid var(--green); border-radius: 14px;
        padding: 14px; margin-bottom: 14px; background: #f6fcf9;
    }
    .route-card.show { display: block; }
    .route-dest { font-size: 12px; color: var(--muted); margin-bottom: 4px; }
    .route-eta { font-size: 24px; font-weight: 800; color: var(--green-dark); letter-spacing: -.5px; }
    .route-sub { font-size: 12px; color: #475569; margin: 4px 0 12px; }
    .route-btns { display: flex; gap: 8px; }
    .route-btns .btn { flex: 1; text-align: center; }

    .steps { list-style: none; margin-top: 4px; }
    .steps li {
        display: flex; gap: 10px; padding: 9px 2px; border-bottom: 1px solid #f0f2f6;
        font-size: 12px; color: #475569; align-items: flex-start;
    }
    .steps li:last-child { border-bottom: 0; }
    .steps .ic { width: 22px; text-align: center; font-size: 15px; color: var(--green-dark); flex-shrink: 0; }
    .steps .dist { margin-left: auto; color: #98a2b3; white-space: nowrap; font-size: 11px; }

    .nav-banner {
        position: absolute; top: 12px; left: 12px; right: 12px; z-index: 500;
        background: #1b5e43; color: #fff; border-radius: 14px; padding: 12px 16px;
        box-shadow: 0 6px 20px rgba(0,0,0,.25); display: none; align-items: center; gap: 14px;
    }
    .nav-banner.show { display: flex; }
    .nav-banner .arrow { font-size: 30px; line-height: 1; }
    .nav-banner .b-main { font-weight: 800; font-size: 15px; }
    .nav-banner .b-sub { font-size: 12px; opacity: .85; margin-top: 2px; }

    .map-fab {
        position: absolute; right: 12px; bottom: 28px; z-index: 500;
        background: #fff; border: 1px solid var(--line); border-radius: 50%;
        width: 46px; height: 46px; font-size: 20px; cursor: pointer;
        box-shadow: 0 4px 14px rgba(0,0,0,.2);
    }
    .map-fab:hover { background: #f1f5f9; }

    .ev-pin {
        background: var(--green); color: #fff; width: 30px; height: 30px; border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg); display: flex; align-items: center; justify-content: center;
        border: 2px solid #fff; box-shadow: 0 2px 6px rgba(0,0,0,.4);
    }
    .ev-pin span { transform: rotate(45deg); font-size: 14px; }
    .ev-pin.sel { background: #dc2626; }
    .ev-pin.down { background: #94a3b8; }
    .user-dot {
        background: #1a73e8; width: 18px; height: 18px; border-radius: 50%;
        border: 3px solid #fff; box-shadow: 0 0 0 4px rgba(26,115,232,.3), 0 2px 6px rgba(0,0,0,.5);
    }

    /* ===== MODAL "TIDAK BISA DIGUNAKAN" (+ dipakai ulang untuk modal CRUD) ===== */
    .modal-overlay {
        position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; visibility: hidden; transition: all .2s ease; z-index: 2000; padding: 16px;
    }
    .modal-overlay.active { opacity: 1; visibility: visible; }
    .modal-box {
        background: #fff; width: 100%; max-width: 480px; border-radius: 15px; padding: 22px;
        border: 1px solid var(--line); box-shadow: 0 10px 25px rgba(0,0,0,.1);
        transform: translateY(10px); transition: transform .2s ease; max-height: 90vh; overflow-y: auto;
    }
    .modal-overlay.active .modal-box { transform: translateY(0); }
    .modal-header {
        display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;
        margin-bottom: 14px; border-bottom: 1px solid #edf0f5; padding-bottom: 12px;
    }
    .modal-header h3 { font-size: 16px; font-weight: 800; color: #b91c1c; line-height: 1.4; }
    .modal-close {
        background: #f1f5f9; border: 0; width: 28px; height: 28px; border-radius: 50%;
        cursor: pointer; color: #64748b; font-size: 16px; flex-shrink: 0;
    }
    .ua-intro { font-size: 13px; color: #475569; margin-bottom: 12px; line-height: 1.6; }
    .ua-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .ua-list li { border: 1px solid #f0f2f6; background: #f8fafc; border-radius: 12px; padding: 12px 14px; }
    .ua-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .ua-head strong { font-size: 13px; }
    .ua-detail { margin-top: 8px; font-size: 12px; color: #475569; line-height: 1.6; }
    .ua-detail b { color: var(--text); }
    .modal-footer { margin-top: 16px; display: flex; justify-content: flex-end; gap: 8px; }

    /* ===== MODAL CRUD LOKASI (tambah / edit / detail / hapus) ===== */
    .modal-box.wide { max-width: 640px; }
    .modal-header h3.neutral { color: var(--text); }
    .form-group { margin-bottom: 14px; }
    .form-group label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; }
    .form-control {
        width: 100%; padding: 11px 14px; font-size: 13px; font-family: inherit; color: var(--text);
        background: #fff; border: 1px solid var(--line); border-radius: 10px; outline: none; transition: .2s;
    }
    .form-control:focus { border-color: var(--green); box-shadow: 0 0 0 3px #3d9e7122; }
    .form-control.is-invalid { border-color: #dc2626; }
    textarea.form-control { resize: vertical; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .form-text { color: var(--muted); font-size: 11px; margin-top: 5px; }
    .invalid-feedback { color: #b91c1c; font-size: 11px; margin-top: 4px; }

    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px; }
    .detail-item { border: 1px solid #f0f2f6; background: #f8fafc; border-radius: 12px; padding: 10px 14px; }
    .detail-item.full { grid-column: 1 / -1; }
    .detail-item .d-label { font-size: 10px; font-weight: 800; color: #78869b; text-transform: uppercase; letter-spacing: .5px; }
    .detail-item .d-value { font-size: 13px; color: var(--text); margin-top: 4px; line-height: 1.5; word-break: break-word; }

    .del-warn { margin-top: 10px; font-size: 12px; font-weight: 700; color: #9a3412; background: #ffedd5; border-radius: 10px; padding: 10px 12px; }

    @media (max-width: 900px) {
        .nav-layout { grid-template-columns: 1fr; }
        .map-wrap { order: 1; min-height: 420px; }
        .nav-side { order: 2; border-right: 0; border-top: 1px solid #edf0f5; max-height: none; }
        .form-row, .detail-grid { grid-template-columns: 1fr; }
    }

    /* ===== PENANDA STASIUN BARU DITAMBAH / DIEDIT ===== */
    .station-card.sorot {
        border: 2px solid var(--green);
        box-shadow: 0 0 0 4px #3d9e7133;
        animation: sorotan 1.2s ease-in-out 5;
    }
    .station-card.sorot > .panel-header { background: linear-gradient(90deg, #cdebdc, #ffffff); }
    @keyframes sorotan {
        0%, 100% { box-shadow: 0 0 0 3px #3d9e7133; }
        50%      { box-shadow: 0 0 0 10px #3d9e7155; }
    }
    .badge-baru {
        display: inline-block; margin-left: 10px; padding: 4px 11px; border-radius: 999px;
        background: var(--green); color: #fff; font-size: 11px; font-weight: 700; vertical-align: middle;
        box-shadow: 0 3px 8px #3d9e7155;
    }

    /* ===== TOAST ===== */
    .toast {
        position: fixed; top: 20px; right: 20px; z-index: 3000; max-width: 360px;
        background: #166534; color: #fff; padding: 14px 18px; border-radius: 12px;
        font-size: 13px; font-weight: 600; line-height: 1.5;
        box-shadow: 0 10px 28px rgba(0,0,0,.25);
        opacity: 0; visibility: hidden; transform: translateY(-12px); transition: all .3s ease;
    }
    .toast.show { opacity: 1; visibility: visible; transform: translateY(0); }
    .toast.warn { background: #9a3412; }
</style>
</head>
<body>

    @php
        // Data stasiun untuk JavaScript (hanya yang punya koordinat)
        $stationsData = isset($chargingStations)
            ? $chargingStations->filter(fn($s) => $s->latitude && $s->longitude)->map(function ($s) {

                // Charger yang tidak tersedia + alasan (status & keterangan maintenance yang masih berjalan)
                $masalah = $s->chargers->filter(fn($c) => $c->status !== 'tersedia')->map(function ($c) {
                    $list  = $c->perbaikan;
                    $list  = ($list instanceof \Illuminate\Support\Collection) ? $list : collect($list ? [$list] : []);
                    $aktif = $list->whereIn('status', ['dijadwalkan', 'proses'])->sortByDesc('tgl_jadwal')->first();

                    return [
                        'kode'       => $c->kd_charger,
                        'status'     => $c->status,
                        'jenis'      => $aktif->jenis_maintenance ?? null,
                        'keterangan' => $aktif->keterangan ?? null,
                        'status_mt'  => $aktif->status ?? null,
                        'tgl'        => ($aktif && $aktif->tgl_jadwal) ? \Carbon\Carbon::parse($aktif->tgl_jadwal)->format('d M Y') : null,
                    ];
                })->values();

                return [
                    'id'       => (string) $s->getKey(),
                    'nama'     => $s->nama_st,
                    'alamat'   => $s->alamat,
                    'lat'      => (float) $s->latitude,
                    'lng'      => (float) $s->longitude,
                    'status'   => $s->status ?? 'Aktif',
                    'total'    => $s->chargers->count(),
                    'tersedia' => $s->chargers->where('status', 'tersedia')->count(),
                    'masalah'  => $masalah,
                ];
            })->values()
            : collect();

        // Data SEMUA stasiun (termasuk yang belum punya koordinat) untuk modal detail / edit / hapus
        $crudData = isset($chargingStations)
            ? $chargingStations->map(function ($s) {
                return [
                    'id'       => (string) $s->getKey(),
                    'nama'     => $s->nama_st,
                    'alamat'   => $s->alamat,
                    'lat'      => $s->latitude,
                    'lng'      => $s->longitude,
                    'status'   => strtolower($s->status ?? 'aktif'),
                    'total'    => $s->chargers->count(),
                    'tersedia' => $s->chargers->where('status', 'tersedia')->count(),
                    'chargers' => $s->chargers->map(function ($c) {
                        $tarif = 'Belum diatur';
                        if ($c->tarifs && $c->tarifs->count() > 0) {
                            $t = $c->tarifs->sortByDesc('berlaku_mulai')->first();
                            $tarif = 'Rp ' . number_format($t->harga_per_kWh, 0, ',', '.');
                        }
                        return [
                            'kode'     => $c->kd_charger,
                            'konektor' => $c->konektor ? ($c->konektor->nama_konektor ?? $c->konektor->nm_konektor) : '-',
                            'daya'     => $c->daya_maks,
                            'tarif'    => $tarif,
                            'status'   => $c->status,
                        ];
                    })->values(),
                ];
            })->values()
            : collect();

        // Data lama form jika validasi server gagal (dibuka kembali otomatis oleh JavaScript)
        $oldForm = ($errors->any() && old('_mode'))
            ? [
                'mode'   => old('_mode'),
                'id'     => old('_id'),
                'values' => \Illuminate\Support\Arr::only(old(), ['nama_st', 'alamat', 'latitude', 'longitude', 'status']),
                'errors' => $errors->messages(),
            ]
            : null;
    @endphp

    {{-- Data untuk JavaScript. Dibaca lewat dataset, jadi di dalam <script> tidak ada sintaks Blade. --}}
    <div id="page-data" hidden
         data-stations="{{ json_encode($stationsData) }}"
         data-crud="{{ json_encode($crudData) }}"
         data-url-store="{{ route('operator.station.store') }}"
         data-url-update="{{ route('operator.station.update', ['station' => '__ID__']) }}"
         data-url-destroy="{{ route('operator.station.destroy', ['station' => '__ID__']) }}"
         data-old="{{ json_encode($oldForm) }}"></div>

    <aside class="sidebar">
        <h1>⚡ EVChargeHub</h1>
        <div class="subtitle">Panel Operator</div>
        <nav>
            <a href="{{ url('/operator/dashboard') }}">📊 Dashboard</a>
            <a href="{{ url('/operator/lokasi_stasiun') }}" class="active">📍 Lokasi Stasiun</a>
            <a href="{{ route('operator.charger.index') }}">🔌 Charger</a>
            <a href="{{ url('/operator/keluhan') }}">📝 Keluhan</a>
            <a href="{{ url('/operator/maintenance') }}">📈 Maintenance</a>
        </nav>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h2>Lokasi Stasiun</h2>
                <p>Kelola dan pantau seluruh lokasi stasiun beserta perangkat charger secara menyeluruh.</p>
            </div>
            <div class="actions">
                <button type="button" class="btn btn-light" onclick="bukaForm('create')">➕ Tambah Lokasi</button>
                <a href="{{ route('operator.dashboard') }}" class="btn">← Kembali ke Dashboard</a>
            </div>
        </div>

        <!-- Notifikasi hasil aksi -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                Data lokasi belum dapat disimpan:
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FITUR PENCARIAN LOKASI CHARGER -->
        <div class="search-box">
            <input type="text" id="search-station" autocomplete="off"
                   placeholder="🔍 Cari berdasarkan nama stasiun, alamat, atau kode charger...">
        </div>

        <!-- ===== 1. DAFTAR STASIUN (5 per halaman, diatur oleh JavaScript) ===== -->
        @if(isset($chargingStations) && $chargingStations->count() > 0)
            <div id="station-list" class="station-list">
                @foreach($chargingStations as $station)
                    <section class="station-card dashboard-panel {{ (string) session('sorot') === (string) $station->getKey() ? 'sorot' : '' }}"
                         id="station-{{ $station->getKey() }}"
                         data-name="{{ $station->nama_st }}"
                         data-address="{{ $station->alamat }}"
                         data-codes="{{ $station->chargers->pluck('kd_charger')->implode(' ') }}">

                        <div class="panel-header tinted">
                            <div>
                                <h3 class="section-title">{{ $station->nama_st }}
                                    @if ((string) session('sorot') === (string) $station->getKey())
                                        <span class="badge-baru">✓ Baru disimpan</span>
                                    @endif
                                </h3>
                                <div class="section-subtitle">📍 {{ $station->alamat }}</div>
                            </div>
                            <div class="panel-actions">
                                @php
                                    $statusColor = '';
                                    if(strtolower($station->status ?? '') == 'aktif' || strtolower($station->status ?? '') == 'tersedia') {
                                        $statusColor = 'green';
                                    } elseif(strtolower($station->status ?? '') == 'maintenance' || strtolower($station->status ?? '') == 'perbaikan') {
                                        $statusColor = 'orange';
                                    }
                                @endphp
                                <span class="badge {{ $statusColor }}">Status: {{ ucfirst($station->status ?? 'Aktif') }}</span>
                                <span class="panel-count">Total Unit: {{ $station->chargers->count() }} Charger</span>

                                @if($station->latitude && $station->longitude)
                                    @if($station->chargers->where('status', 'tersedia')->count() > 0)
                                        <button type="button" class="btn btn-sm"
                                                onclick="pilihStasiun('{{ $station->getKey() }}')">
                                            🧭 Rute ke Sini
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-danger"
                                                onclick="pilihStasiun('{{ $station->getKey() }}')">
                                            ⛔ Tidak Tersedia
                                        </button>
                                    @endif
                                @endif

                                <!-- Aksi detail / edit / hapus -->
                                <button type="button" class="btn btn-sm btn-light"
                                        onclick="lihatDetail('{{ $station->getKey() }}')">🔎 Detail</button>
                                <button type="button" class="btn btn-sm btn-light"
                                        onclick="bukaForm('edit', '{{ $station->getKey() }}')">✏️ Edit</button>
                                <button type="button" class="btn btn-sm btn-danger"
                                        onclick="konfirmasiHapus('{{ $station->getKey() }}')">🗑 Hapus</button>
                            </div>
                        </div>

                        <div class="panel-body">
                            <div class="table-title">Daftar Perangkat Charger, Konektor &amp; Tarif</div>
                            @if($station->chargers->count() > 0)
                                <div class="table-responsive">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Kode Charger</th>
                                                <th>Jenis Konektor</th>
                                                <th>Daya Maks</th>
                                                <th>Tarif / kWh</th>
                                                <th>Status Real-Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($station->chargers as $charger)
                                                @php
                                                    $konektorName = $charger->konektor ? ($charger->konektor->nama_konektor ?? $charger->konektor->nm_konektor) : '-';
                                                    $jenisCharging = $charger->konektor ? $charger->konektor->jenis_charging : '-';
                                                    // Ambil tarif terbaru
                                                    $tarifStr = 'Belum diatur';
                                                    if ($charger->tarifs && $charger->tarifs->count() > 0) {
                                                        $latestTarif = $charger->tarifs->sortByDesc('berlaku_mulai')->first();
                                                        $tarifStr = 'Rp ' . number_format($latestTarif->harga_per_kWh, 0, ',', '.');
                                                    }

                                                    // Warna badge status real-time
                                                    $badge = '';
                                                    if ($charger->status === 'tersedia') {
                                                        $badge = 'green';
                                                    } elseif ($charger->status === 'digunakan') {
                                                        $badge = 'blue';
                                                    } elseif ($charger->status === 'error') {
                                                        $badge = 'red';
                                                    } elseif ($charger->status === 'perbaikan') {
                                                        $badge = 'orange';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td><strong>{{ $charger->kd_charger }}</strong></td>
                                                    <td>{{ $konektorName }} <span class="hint">({{ $jenisCharging }})</span></td>
                                                    <td>{{ $charger->daya_maks }} kW</td>
                                                    <td><strong>{{ $tarifStr }}</strong></td>
                                                    <td><span class="badge {{ $badge }}">{{ ucfirst($charger->status) }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="empty-text">Belum ada perangkat charger yang terdaftar di stasiun ini.</p>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>

            <!-- Pesan jika pencarian tidak menemukan hasil -->
            <div class="empty-box" id="noResult" style="display:none">Tidak ada stasiun yang cocok dengan pencarian Anda.</div>

            <!-- Navigasi halaman -->
            <div class="pagination-wrap" id="pagination"></div>
        @else
            <div class="empty-box">Belum ada data lokasi stasiun yang tersedia di database.</div>
        @endif

        <!-- ===== 2. PANEL NAVIGASI (DI BAWAH DAFTAR STASIUN) ===== -->
        <section class="dashboard-panel" id="navPanel">
            <div class="panel-header tinted">
                <div>
                    <h3 class="section-title">🧭 Navigasi ke Stasiun Pengisian</h3>
                    <div class="section-subtitle">Temukan stasiun terdekat dari posisi Anda, pilih tujuan, lalu ikuti rute mobil beserta estimasi waktu tiba.</div>
                </div>
                <div class="panel-actions">
                    <button type="button" class="btn" id="btnLocate">📍 Lokasi Saya</button>
                </div>
            </div>

            <div class="nav-layout">
                <div class="nav-side">
                    <div class="nav-status" id="navStatus">Klik "Lokasi Saya" untuk mencari stasiun terdekat.</div>

                    <!-- Kartu rute terpilih -->
                    <div class="route-card" id="routeCard">
                        <div class="route-dest" id="routeDest">-</div>
                        <div class="route-eta" id="routeEta">-</div>
                        <div class="route-sub" id="routeSub">-</div>
                        <div class="route-btns">
                            <button type="button" class="btn" id="btnStart">▶ Mulai Navigasi</button>
                            <button type="button" class="btn btn-light" id="btnCancel">✕ Batal</button>
                        </div>
                        <ul class="steps" id="routeSteps"></ul>
                    </div>

                    <div class="table-title">Stasiun Terdekat</div>
                    <div id="nearestList"><p class="empty-text">Belum ada data lokasi Anda.</p></div>
                </div>

                <div class="map-wrap">
                    <div id="map"></div>
                    <div class="nav-banner" id="navBanner">
                        <div class="arrow" id="bArrow">↑</div>
                        <div>
                            <div class="b-main" id="bMain">-</div>
                            <div class="b-sub" id="bSub">-</div>
                        </div>
                    </div>
                    <button type="button" class="map-fab" id="btnCenter" title="Pusatkan ke lokasi saya">🎯</button>
                </div>
            </div>
        </section>

    </main>

    <!-- Toast notifikasi -->
    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <!-- ===== MODAL: STASIUN TIDAK BISA DIGUNAKAN ===== -->
    <div class="modal-overlay" id="uaModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="uaTitle">Stasiun sedang tidak bisa digunakan</h3>
                <button type="button" class="modal-close" onclick="tutupTidakTersedia()">×</button>
            </div>
            <div id="uaBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn" onclick="tutupTidakTersedia()">Mengerti</button>
            </div>
        </div>
    </div>

    <!-- ===== MODAL: FORM TAMBAH / EDIT LOKASI ===== -->
    <div class="modal-overlay" id="formModal">
        <div class="modal-box wide">
            <div class="modal-header">
                <h3 class="neutral" id="formTitle">Tambah Lokasi Stasiun</h3>
                <button type="button" class="modal-close" onclick="tutupModal('formModal')">×</button>
            </div>

            <form id="stationForm" action="{{ route('operator.station.store') }}" method="POST" novalidate>
                @csrf
                <input type="hidden" name="_method" id="fMethod" value="PUT" disabled>
                <input type="hidden" name="_mode" id="fMode" value="create">
                <input type="hidden" name="_id" id="fId" value="">

                <div class="form-group">
                    <label for="nama_st">Nama stasiun</label>
                    <input type="text" id="nama_st" name="nama_st" maxlength="100"
                           class="form-control @error('nama_st') is-invalid @enderror"
                           value="{{ old('nama_st') }}" required>
                    @error('nama_st') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"
                              class="form-control @error('alamat') is-invalid @enderror"
                              required>{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="latitude">Latitude</label>
                        <input type="number" id="latitude" name="latitude" step="any" min="-11" max="6"
                               class="form-control @error('latitude') is-invalid @enderror"
                               value="{{ old('latitude') }}" placeholder="-7.795580" required>
                        @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="longitude">Longitude</label>
                        <input type="number" id="longitude" name="longitude" step="any" min="95" max="141"
                               class="form-control @error('longitude') is-invalid @enderror"
                               value="{{ old('longitude') }}" placeholder="110.369490" required>
                        @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-text" style="margin:-6px 0 14px">Koordinat wilayah Indonesia: latitude -11 sampai 6, longitude 95 sampai 141. Dipakai untuk menampilkan lokasi station di peta pengemudi.</div>

                <div class="form-group">
                    <label for="status">Status station</label>
                    <select id="status" name="status"
                            class="form-control @error('status') is-invalid @enderror" required>
                        @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'maintenance' => 'Maintenance'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', 'aktif') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" onclick="tutupModal('formModal')">Batal</button>
                    <button type="submit" class="btn" id="formSubmit">Simpan station</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== MODAL: DETAIL LOKASI ===== -->
    <div class="modal-overlay" id="detailModal">
        <div class="modal-box wide">
            <div class="modal-header">
                <h3 class="neutral" id="detailTitle">Detail Lokasi</h3>
                <button type="button" class="modal-close" onclick="tutupModal('detailModal')">×</button>
            </div>
            <div id="detailBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" id="detailEdit">✏️ Edit</button>
                <button type="button" class="btn" onclick="tutupModal('detailModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ===== MODAL: KONFIRMASI HAPUS ===== -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="deleteTitle">Hapus lokasi stasiun?</h3>
                <button type="button" class="modal-close" onclick="tutupModal('deleteModal')">×</button>
            </div>
            <div id="deleteBody"></div>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" onclick="tutupModal('deleteModal')">Batal</button>
                    <button type="submit" class="btn btn-danger">🗑 Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Leaflet JS untuk Peta -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        /* =====================================================
         *  NAVIGASI ALA GOOGLE MAPS
         *  - Lokasi real-time   : navigator.geolocation.watchPosition
         *  - Stasiun terdekat   : Haversine + OSRM Table (jarak & waktu jalan)
         *  - Rute mobil + ETA   : OSRM Route (profil driving)
         *  - Ikuti rute         : snap ke rute, reroute otomatis, notifikasi belokan
         *  - Stasiun tanpa charger tersedia tidak bisa dipilih (ditampilkan alasannya)
         * ===================================================== */
        const PAGE = document.getElementById('page-data').dataset;
        const STATIONS = JSON.parse(PAGE.stations);
        const OSRM = 'https://router.project-osrm.org';   // server demo; untuk produksi gunakan server OSRM/ORS sendiri

        let map, userMarker, accCircle, routeCasing, routeLine;
        let userPos = null, watchId = null, firstFix = true;
        let selected = null, route = null, pendingId = null;
        let navigating = false, follow = true, lastReroute = 0, lastNearestPos = null, wakeLock = null;
        const stationMarkers = {};

        const $ = id => document.getElementById(id);
        const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

        // Stasiun dianggap tidak bisa digunakan jika tidak ada satu pun charger yang tersedia
        const isDown = s => s.tersedia === 0;

        /* ---------- Toast ---------- */
        function toast(msg, warn) {
            const t = $('toast');
            t.textContent = msg;
            t.className = 'toast show' + (warn ? ' warn' : '');
            clearTimeout(t._timer);
            t._timer = setTimeout(() => t.classList.remove('show'), 7000);
        }

        /* ---------- Helper ---------- */
        function hav4(la1, ln1, la2, ln2) {
            const R = 6371000, r = Math.PI / 180;
            const dLa = (la2 - la1) * r, dLn = (ln2 - ln1) * r;
            const a = Math.sin(dLa / 2) ** 2 + Math.cos(la1 * r) * Math.cos(la2 * r) * Math.sin(dLn / 2) ** 2;
            return 2 * R * Math.asin(Math.sqrt(a));
        }
        const hav = (a, b) => hav4(a.lat, a.lng, b.lat, b.lng);

        function fmtDist(m) {
            return m < 1000 ? Math.round(m) + ' m' : (m / 1000).toFixed(1).replace('.', ',') + ' km';
        }
        function fmtDur(s) {
            const m = Math.max(1, Math.round(s / 60));
            if (m < 60) return m + ' mnt';
            const h = Math.floor(m / 60), mm = m % 60;
            return h + ' jam' + (mm ? ' ' + mm + ' mnt' : '');
        }
        function fmtClock(d) {
            return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':');
        }
        function setStatus(msg, type) {
            const el = $('navStatus');
            el.textContent = msg;
            el.className = 'nav-status' + (type ? ' ' + type : '');
        }

        /* ---------- Peta ---------- */
        map = L.map('map').setView([-7.7956, 110.3695], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        map.on('dragstart', () => { if (navigating) follow = false; });

        function pinIcon(sel, down) {
            return L.divIcon({
                className: '',
                html: '<div class="ev-pin' + (down ? ' down' : '') + (sel ? ' sel' : '') + '"><span>⚡</span></div>',
                iconSize: [30, 30], iconAnchor: [15, 30], popupAnchor: [0, -28]
            });
        }

        STATIONS.forEach(s => {
            const down = isDown(s);
            const m = L.marker([s.lat, s.lng], { icon: pinIcon(false, down) }).addTo(map);
            const tombol = down
                ? '<small style="color:#b91c1c;font-weight:700">⛔ Sedang tidak bisa digunakan</small><br>' +
                  '<button class="btn btn-sm btn-danger" style="margin-top:6px" onclick="pilihStasiun(\'' + esc(s.id) + '\')">Lihat alasan</button>'
                : '<button class="btn btn-sm" style="margin-top:6px" onclick="pilihStasiun(\'' + esc(s.id) + '\')">🧭 Rute ke sini</button>';
            m.bindPopup(
                '<b>' + esc(s.nama) + '</b><br><small>' + esc(s.alamat) + '</small><br>' +
                '<small>' + s.tersedia + ' dari ' + s.total + ' charger tersedia</small><br>' + tombol
            );
            stationMarkers[s.id] = m;
        });
        if (STATIONS.length) {
            map.fitBounds(L.latLngBounds(STATIONS.map(s => [s.lat, s.lng])), { padding: [40, 40], maxZoom: 14 });
        }

        /* ---------- Geolocation (real-time) ---------- */
        function startTracking() {
            if (!navigator.geolocation) {
                setStatus('Browser Anda tidak mendukung geolocation.', 'err');
                return;
            }
            if (watchId !== null) return;
            setStatus('Mencari lokasi Anda...');
            watchId = navigator.geolocation.watchPosition(onPos, onPosError, {
                enableHighAccuracy: true, maximumAge: 1000, timeout: 15000
            });
        }

        function onPosError(err) {
            const msg = {
                1: 'Izin lokasi ditolak. Aktifkan izin lokasi di browser lalu coba lagi.',
                2: 'Lokasi tidak tersedia. Pastikan GPS/Location aktif.',
                3: 'Waktu pencarian lokasi habis. Coba lagi.'
            }[err.code] || 'Gagal mendapatkan lokasi.';
            setStatus(msg + (location.protocol === 'http:' && location.hostname !== 'localhost' ? ' (Geolocation butuh HTTPS atau localhost.)' : ''), 'err');
            if (err.code === 1 || err.code === 2) { stopWatch(); }
        }

        function stopWatch() {
            if (watchId !== null) { navigator.geolocation.clearWatch(watchId); watchId = null; }
            firstFix = true;
        }

        function onPos(p) {
            userPos = { lat: p.coords.latitude, lng: p.coords.longitude, acc: p.coords.accuracy };

            if (!userMarker) {
                userMarker = L.marker([userPos.lat, userPos.lng], {
                    icon: L.divIcon({ className: '', html: '<div class="user-dot"></div>', iconSize: [18, 18], iconAnchor: [9, 9] }),
                    zIndexOffset: 1000
                }).addTo(map).bindPopup('<b>📍 Posisi Anda</b>');
                accCircle = L.circle([userPos.lat, userPos.lng], { radius: userPos.acc, color: '#1a73e8', weight: 1, fillOpacity: .08 }).addTo(map);
            } else {
                userMarker.setLatLng([userPos.lat, userPos.lng]);
                accCircle.setLatLng([userPos.lat, userPos.lng]).setRadius(userPos.acc);
            }

            if (firstFix) {
                firstFix = false;
                setStatus('Lokasi ditemukan (akurasi ±' + Math.round(userPos.acc) + ' m).', 'ok');
                renderNearest();
                if (pendingId) { const id = pendingId; pendingId = null; pilihStasiun(id); }
                else if (STATIONS.length) {
                    const near = STATIONS.slice().sort((a, b) => hav(userPos, a) - hav(userPos, b))[0];
                    map.fitBounds(L.latLngBounds([[userPos.lat, userPos.lng], [near.lat, near.lng]]), { padding: [60, 60], maxZoom: 16 });
                } else { map.setView([userPos.lat, userPos.lng], 15); }
            } else if (!navigating && lastNearestPos && hav(userPos, lastNearestPos) > 300) {
                renderNearest();   // perbarui daftar jika sudah berpindah > 300 m
            }

            if (navigating) {
                updateNavigation();
                if (follow) map.setView([userPos.lat, userPos.lng], Math.max(map.getZoom(), 17), { animate: true });
            }
        }

        /* ---------- Stasiun terdekat ---------- */
        async function renderNearest() {
            if (!userPos || !STATIONS.length) return;
            lastNearestPos = { lat: userPos.lat, lng: userPos.lng };

            const list = STATIONS.map(s => Object.assign({}, s, { jarak: hav(userPos, s) }))
                                 .sort((a, b) => a.jarak - b.jarak).slice(0, 5);
            drawNearest(list);

            // Perbarui dengan jarak & waktu tempuh jalan raya (mobil)
            try {
                const coords = [userPos, ...list].map(p => p.lng + ',' + p.lat).join(';');
                const dest = list.map((_, i) => i + 1).join(';');
                const r = await fetch(OSRM + '/table/v1/driving/' + coords + '?sources=0&destinations=' + dest + '&annotations=duration,distance');
                const d = await r.json();
                if (d.code === 'Ok') {
                    list.forEach((s, i) => { s.durasi = d.durations[0][i]; s.jalan = d.distances[0][i]; });
                    list.sort((a, b) => (a.durasi ?? Infinity) - (b.durasi ?? Infinity));
                    drawNearest(list);
                }
            } catch (e) { /* tetap tampilkan jarak garis lurus */ }
        }

        function drawNearest(list) {
            if (!list.length) { $('nearestList').innerHTML = '<p class="empty-text">Belum ada stasiun dengan koordinat.</p>'; return; }
            $('nearestList').innerHTML = list.map((s, i) => {
                const down = isDown(s);
                const jarak = s.jalan != null ? fmtDist(s.jalan) : '~' + fmtDist(s.jarak) + ' (lurus)';
                const eta = s.durasi != null ? ' · 🚗 ' + fmtDur(s.durasi) : '';
                const badge = s.tersedia > 0 ? 'green' : 'red';
                return '<div class="st-item' + (down ? ' down' : '') + (selected && selected.id === s.id ? ' selected' : '') + '" onclick="pilihStasiun(\'' + esc(s.id) + '\')">' +
                    '<div class="st-name">' + (i + 1) + '. ' + esc(s.nama) + '</div>' +
                    '<div class="st-addr">' + esc(s.alamat) + '</div>' +
                    '<div class="st-meta"><span class="panel-count">' + jarak + eta + '</span>' +
                    '<span class="badge ' + badge + '">' + s.tersedia + '/' + s.total + ' tersedia</span></div>' +
                    (down ? '<div class="st-warn">⛔ Sedang tidak bisa digunakan · klik untuk melihat alasan</div>' : '') +
                    '</div>';
            }).join('');
        }

        /* ---------- Stasiun tidak tersedia: tampilkan alasan ---------- */
        const STATUS_LABEL = { perbaikan: 'Sedang maintenance', error: 'Mengalami error', digunakan: 'Sedang digunakan' };
        const STATUS_BADGE = { perbaikan: 'orange', error: 'red', digunakan: 'blue' };
        const STATUS_TEXT  = {
            perbaikan: 'Charger sedang dalam perawatan.',
            error: 'Charger mengalami gangguan dan menunggu penanganan.',
            digunakan: 'Charger sedang dipakai pengemudi lain.'
        };
        const MT_LABEL = { dijadwalkan: 'Dijadwalkan', proses: 'Dalam proses' };

        function alasanCharger(m) {
            const label = STATUS_LABEL[m.status] || (m.status ? m.status.charAt(0).toUpperCase() + m.status.slice(1) : 'Tidak tersedia');
            const warna = STATUS_BADGE[m.status] || '';
            let detail = STATUS_TEXT[m.status] || 'Charger tidak tersedia saat ini.';

            // Keterangan dari data maintenance yang masih berjalan
            if (m.jenis || m.keterangan) {
                detail += '<br><b>Maintenance:</b> ' +
                    (m.jenis ? esc(m.jenis) : '') +
                    (m.status_mt ? ' · ' + esc(MT_LABEL[m.status_mt] || m.status_mt) : '') +
                    (m.tgl ? ' · jadwal ' + esc(m.tgl) : '') +
                    (m.keterangan ? '<br>' + esc(m.keterangan) : '');
            } else if (m.status === 'perbaikan') {
                detail += '<br><i>Belum ada catatan maintenance.</i>';
            }

            return '<li><div class="ua-head"><strong>' + esc(m.kode) + '</strong>' +
                   '<span class="badge ' + warna + '">' + esc(label) + '</span></div>' +
                   '<div class="ua-detail">' + detail + '</div></li>';
        }

        function tampilkanTidakTersedia(s) {
            $('uaTitle').textContent = '⛔ ' + s.nama + ' sedang tidak bisa digunakan';

            let html;
            if (s.total === 0) {
                html = '<p class="ua-intro">Belum ada charger yang terdaftar di stasiun ini, sehingga rute tidak dapat dipilih.</p>';
            } else {
                html = '<p class="ua-intro">Rute tidak dapat dipilih karena tidak ada charger yang tersedia (0 dari ' + s.total +
                       ' charger). Penyebabnya:</p><ul class="ua-list">' + s.masalah.map(alasanCharger).join('') + '</ul>';
            }
            $('uaBody').innerHTML = html;
            $('uaModal').classList.add('active');
        }

        function tutupTidakTersedia() { $('uaModal').classList.remove('active'); }
        $('uaModal').addEventListener('click', e => { if (e.target.id === 'uaModal') tutupTidakTersedia(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupTidakTersedia(); });

        /* ---------- Pilih stasiun & ambil rute ---------- */
        function pilihStasiun(id) {
            const s = STATIONS.find(x => x.id === String(id));
            if (!s) return;
            map.closePopup();

            // Stasiun tanpa charger tersedia: jangan buat rute, tampilkan alasannya
            if (isDown(s)) {
                tampilkanTidakTersedia(s);
                return;
            }

            $('navPanel').scrollIntoView({ behavior: 'smooth', block: 'start' });

            if (!userPos) {            // belum ada lokasi: minta dulu, rute otomatis diambil setelah lokasi ketemu
                pendingId = s.id;
                startTracking();
                return;
            }
            STATIONS.forEach(x => stationMarkers[x.id].setIcon(pinIcon(x.id === s.id, isDown(x))));
            selected = s;
            if (navigating) stopNavigation(true);
            fetchRoute(userPos, s, false);
            renderNearest();
        }

        async function fetchRoute(from, to, isReroute) {
            setStatus(isReroute ? 'Menghitung ulang rute...' : 'Mencari rute tercepat...');
            try {
                const url = OSRM + '/route/v1/driving/' + from.lng + ',' + from.lat + ';' + to.lng + ',' + to.lat +
                            '?overview=full&geometries=geojson&steps=true';
                const r = await fetch(url);
                const d = await r.json();
                if (d.code !== 'Ok' || !d.routes.length) throw new Error('Rute tidak ditemukan');

                const rt = d.routes[0];
                const coords = rt.geometry.coordinates.map(c => [c[1], c[0]]);
                const cum = [0];
                for (let i = 1; i < coords.length; i++) {
                    cum.push(cum[i - 1] + hav4(coords[i - 1][0], coords[i - 1][1], coords[i][0], coords[i][1]));
                }
                const total = cum[cum.length - 1] || 1;
                const k = total / (rt.distance || total);
                const steps = rt.legs[0].steps;
                let acc = 0;
                const starts = steps.map(s => { const v = acc; acc += s.distance * k; return v; });

                route = { coords, cum, total, distance: rt.distance, duration: rt.duration, steps, starts };
                drawRoute(coords);
                showRouteCard();
                setStatus('Rute ditemukan.', 'ok');
                if (!navigating) map.fitBounds(L.polyline(coords).getBounds(), { padding: [60, 60] });
            } catch (e) {
                setStatus('Gagal mengambil rute: ' + e.message + '. Periksa koneksi internet Anda.', 'err');
            }
        }

        function drawRoute(latlngs) {
            if (routeCasing) map.removeLayer(routeCasing);
            if (routeLine) map.removeLayer(routeLine);
            routeCasing = L.polyline(latlngs, { color: '#fff', weight: 10, opacity: .95 }).addTo(map);
            routeLine = L.polyline(latlngs, { color: '#1a73e8', weight: 6, opacity: .95 }).addTo(map);
        }

        /* ---------- Teks instruksi belokan ---------- */
        function stepInfo(st) {
            const m = st.maneuver || {}, mod = m.modifier || '', type = m.type || '';
            const arrows = { 'left': '↰', 'right': '↱', 'slight left': '↖', 'slight right': '↗', 'sharp left': '↰', 'sharp right': '↱', 'straight': '↑', 'uturn': '↶' };
            const dir = {
                'left': 'kiri', 'right': 'kanan', 'slight left': 'sedikit ke kiri', 'slight right': 'sedikit ke kanan',
                'sharp left': 'tajam ke kiri', 'sharp right': 'tajam ke kanan'
            };
            const jalan = st.name ? ' ke ' + st.name : '';
            let text, icon = arrows[mod] || '↑';

            if (type === 'depart') { text = 'Mulai berkendara' + (st.name ? ' di ' + st.name : ''); icon = '🚗'; }
            else if (type === 'arrive') { text = 'Anda tiba di tujuan'; icon = '🏁'; }
            else if (mod === 'uturn') { text = 'Putar balik' + jalan; }
            else if (type === 'roundabout' || type === 'rotary' || type === 'roundabout turn') {
                text = 'Masuk bundaran' + (m.exit ? ', ambil exit ke-' + m.exit : '') + jalan; icon = '⟳';
            }
            else if (type === 'fork') { text = 'Ambil jalur ' + (mod.includes('left') ? 'kiri' : 'kanan') + jalan; }
            else if (type === 'merge') { text = 'Bergabung ke jalur' + jalan; }
            else if (type === 'on ramp' || type === 'off ramp') { text = 'Ambil jalur ' + (type === 'on ramp' ? 'masuk' : 'keluar') + jalan; }
            else if (type === 'end of road' && dir[mod]) { text = 'Di ujung jalan, belok ' + dir[mod] + jalan; }
            else if (type === 'turn' && dir[mod]) { text = 'Belok ' + dir[mod] + jalan; }
            else if (mod === 'straight' || type === 'continue' || type === 'new name') { text = 'Lanjutkan lurus' + jalan; icon = '↑'; }
            else { text = 'Lanjutkan' + jalan; }
            return { text, icon };
        }

        /* ---------- Kartu rute ---------- */
        function showRouteCard() {
            if (!route || !selected) return;
            const eta = new Date(Date.now() + route.duration * 1000);
            $('routeDest').textContent = 'Menuju ' + selected.nama;
            $('routeEta').textContent = fmtDur(route.duration);
            $('routeSub').textContent = fmtDist(route.distance) + ' · Tiba sekitar ' + fmtClock(eta) + ' (mobil)';
            $('routeSteps').innerHTML = route.steps.map(st => {
                const i = stepInfo(st);
                return '<li><span class="ic">' + i.icon + '</span><span>' + esc(i.text) + '</span><span class="dist">' + (st.distance ? fmtDist(st.distance) : '') + '</span></li>';
            }).join('');
            $('routeCard').classList.add('show');
        }

        /* ---------- Mode navigasi (ikuti rute) ---------- */
        function snapToRoute(pos) {
            const kx = 111320 * Math.cos(pos.lat * Math.PI / 180), ky = 110540;
            let best = { dist: Infinity, idx: 0, along: 0, lat: pos.lat, lng: pos.lng };
            for (let i = 0; i < route.coords.length - 1; i++) {
                const a = route.coords[i], b = route.coords[i + 1];
                const ax = (a[1] - pos.lng) * kx, ay = (a[0] - pos.lat) * ky;
                const bx = (b[1] - pos.lng) * kx, by = (b[0] - pos.lat) * ky;
                const dx = bx - ax, dy = by - ay, len2 = dx * dx + dy * dy;
                let t = len2 ? -(ax * dx + ay * dy) / len2 : 0;
                t = Math.max(0, Math.min(1, t));
                const dist = Math.hypot(ax + t * dx, ay + t * dy);
                if (dist < best.dist) {
                    best = {
                        dist, idx: i,
                        along: route.cum[i] + t * (route.cum[i + 1] - route.cum[i]),
                        lat: a[0] + t * (b[0] - a[0]), lng: a[1] + t * (b[1] - a[1])
                    };
                }
            }
            return best;
        }

        async function startNavigation() {
            if (!route || !userPos) return;
            navigating = true; follow = true;
            $('btnStart').textContent = '⏹ Hentikan';
            $('navBanner').classList.add('show');
            try { if ('wakeLock' in navigator) wakeLock = await navigator.wakeLock.request('screen'); } catch (e) {}
            map.setView([userPos.lat, userPos.lng], 17);
            updateNavigation();
        }

        function stopNavigation(silent) {
            navigating = false;
            $('btnStart').textContent = '▶ Mulai Navigasi';
            $('navBanner').classList.remove('show');
            if (wakeLock) { wakeLock.release().catch(() => {}); wakeLock = null; }
            if (!silent && route) { drawRoute(route.coords); showRouteCard(); }
        }

        function updateNavigation() {
            if (!route || !selected || !userPos) return;

            // Tiba di tujuan
            if (hav(userPos, selected) < 40) {
                stopNavigation(true);
                $('navBanner').classList.add('show');
                $('bArrow').textContent = '🏁';
                $('bMain').textContent = 'Anda telah tiba di ' + selected.nama;
                $('bSub').textContent = 'Navigasi selesai';
                setStatus('Anda telah tiba di tujuan.', 'ok');
                return;
            }

            const snap = snapToRoute(userPos);

            // Keluar jalur > 60 m: hitung ulang rute
            if (snap.dist > 60 && Date.now() - lastReroute > 8000) {
                lastReroute = Date.now();
                $('bArrow').textContent = '⟳';
                $('bMain').textContent = 'Menghitung ulang rute...';
                $('bSub').textContent = 'Anda keluar dari jalur';
                fetchRoute(userPos, selected, true);
                return;
            }

            const remain = Math.max(0, route.total - snap.along);
            const remDur = route.duration * (remain / route.total);
            const eta = new Date(Date.now() + remDur * 1000);

            // Gambar sisa rute saja (bagian yang sudah dilalui dihilangkan)
            const rest = [[snap.lat, snap.lng]].concat(route.coords.slice(snap.idx + 1));
            routeCasing.setLatLngs(rest);
            routeLine.setLatLngs(rest);

            // Belokan berikutnya
            let n = route.steps.length - 1;
            for (let i = 1; i < route.steps.length; i++) {
                if (route.starts[i] > snap.along + 5) { n = i; break; }
            }
            const info = stepInfo(route.steps[n]);
            const dNext = Math.max(0, route.starts[n] - snap.along);
            $('bArrow').textContent = info.icon;
            $('bMain').textContent = (dNext > 15 ? 'Dalam ' + fmtDist(dNext) + ': ' : '') + info.text;
            $('bSub').textContent = fmtDur(remDur) + ' · ' + fmtDist(remain) + ' lagi · Tiba ' + fmtClock(eta);

            $('routeEta').textContent = fmtDur(remDur);
            $('routeSub').textContent = fmtDist(remain) + ' · Tiba sekitar ' + fmtClock(eta) + ' (mobil)';
        }

        function cancelRoute() {
            stopNavigation(true);
            selected = null; route = null;
            if (routeCasing) { map.removeLayer(routeCasing); routeCasing = null; }
            if (routeLine) { map.removeLayer(routeLine); routeLine = null; }
            STATIONS.forEach(x => stationMarkers[x.id].setIcon(pinIcon(false, isDown(x))));
            $('routeCard').classList.remove('show');
            setStatus(userPos ? 'Rute dibatalkan. Pilih stasiun lain.' : 'Klik "Lokasi Saya" untuk mencari stasiun terdekat.');
            if (userPos) renderNearest();
        }

        /* ---------- Tombol ---------- */
        $('btnLocate').addEventListener('click', () => {
            if (watchId === null) startTracking();
            else if (userPos) { follow = true; map.setView([userPos.lat, userPos.lng], Math.max(map.getZoom(), 15)); renderNearest(); }
        });
        $('btnCenter').addEventListener('click', () => {
            if (watchId === null) startTracking();
            else if (userPos) { follow = true; map.setView([userPos.lat, userPos.lng], Math.max(map.getZoom(), 16)); }
        });
        $('btnStart').addEventListener('click', () => { navigating ? stopNavigation(false) : startNavigation(); });
        $('btnCancel').addEventListener('click', cancelRoute);

        /* =====================================================
         *  PENANDA AKSI TERAKHIR (tambah / edit / hapus)
         *  Sebelum form dikirim, aksi disimpan di sessionStorage.
         *  Setelah halaman dimuat ulang, kartu terkait ditandai.
         * ===================================================== */
        const PENDING_KEY = 'evch_pending';
        function simpanAksi(data) {
            try { sessionStorage.setItem(PENDING_KEY, JSON.stringify(Object.assign({ t: Date.now() }, data))); } catch (e) {}
        }
        let PEND = null;
        try {
            PEND = JSON.parse(sessionStorage.getItem(PENDING_KEY) || 'null');
            sessionStorage.removeItem(PENDING_KEY);
        } catch (e) { PEND = null; }

        // Abaikan jika sudah kadaluarsa (> 60 detik) atau validasi server gagal
        const GAGAL_VALIDASI = JSON.parse(PAGE.old) !== null;
        if (PEND && (Date.now() - PEND.t > 60000 || GAGAL_VALIDASI)) PEND = null;

        /* =====================================================
         *  PENCARIAN + PAGINATION DAFTAR STASIUN (5 per halaman)
         *  - Pencarian mencari di SEMUA stasiun, bukan hanya halaman aktif.
         *  - Huruf besar/kecil, tanda hubung, dan spasi ganda diabaikan.
         *  - Yang dicari: nama stasiun, alamat, dan kode charger.
         *  - Tombol pagination SELALU tampil (previous | 1 | 2 | next).
         * ===================================================== */
        const PER_PAGE = 5;
        const cards = Array.from(document.querySelectorAll('.station-card'));
        let filtered = cards.slice();
        let currentPage = 1;

        // Samakan format teks: huruf kecil, tanpa aksen, simbol & spasi ganda jadi satu spasi
        const norm = s => String(s || '')
            .toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, ' ')
            .trim();

        // Teks yang bisa dicari tiap kartu
        cards.forEach(c => {
            c._search = norm(c.dataset.name + ' ' + c.dataset.address + ' ' + c.dataset.codes);
        });

        function applySearch() {
            const tokens = norm($('search-station').value).split(' ').filter(Boolean);
            filtered = tokens.length
                ? cards.filter(c => tokens.every(t => c._search.includes(t)))
                : cards.slice();
            currentPage = 1;
            renderPage();
        }

        function pageNumbers(current, total) {
            // Contoh hasil: [1, '…', 4, 5, 6, '…', 12]
            if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
            const set = new Set([1, total, current - 1, current, current + 1]);
            const nums = [...set].filter(n => n >= 1 && n <= total).sort((a, b) => a - b);
            const out = [];
            nums.forEach((n, i) => {
                if (i && n - nums[i - 1] > 1) out.push('…');
                out.push(n);
            });
            return out;
        }

        function renderPage() {
            if (!cards.length) return;
            const total = filtered.length;
            const pages = Math.max(1, Math.ceil(total / PER_PAGE));
            if (currentPage > pages) currentPage = pages;
            if (currentPage < 1) currentPage = 1;

            const start = (currentPage - 1) * PER_PAGE;
            const visible = filtered.slice(start, start + PER_PAGE);

            cards.forEach(c => { c.style.display = 'none'; });
            visible.forEach(c => { c.style.display = ''; });

            $('noResult').style.display = total === 0 ? '' : 'none';

            const box = $('pagination');
            if (total === 0) { box.innerHTML = ''; return; }

            const first = currentPage === 1;
            const last = currentPage === pages;
            const item = (label, page, cls) =>
                '<li class="' + cls + '"><a href="#" data-page="' + page + '">' + label + '</a></li>';

            // SELALU tampil, walaupun hanya 1 halaman
            box.innerHTML = '<ul class="pagination">' +
                item('previous', currentPage - 1, first ? 'disabled' : '') +
                pageNumbers(currentPage, pages).map(n =>
                    n === '…'
                        ? '<li class="disabled"><a href="#" data-page="0">…</a></li>'
                        : item(n, n, n === currentPage ? 'active' : '')
                ).join('') +
                item('next', currentPage + 1, last ? 'disabled' : '') +
                '</ul>';

            // Pasang klik langsung di setiap tombol
            box.querySelectorAll('ul.pagination a').forEach(a => {
                a.addEventListener('click', ev => {
                    ev.preventDefault();
                    const li = a.parentNode;
                    const n = parseInt(a.getAttribute('data-page'), 10);
                    if (li.classList.contains('disabled') || li.classList.contains('active') || !n) return;
                    goToPage(n);
                });
            });
        }

        function goToPage(n) {
            currentPage = n;
            renderPage();
            $('search-station').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Beri penanda jelas pada satu kartu stasiun
        function sorotKartu(card, label) {
            if (!card) return false;
            $('search-station').value = '';            // reset pencarian supaya kartu pasti terlihat
            filtered = cards.slice();
            currentPage = Math.floor(filtered.indexOf(card) / PER_PAGE) + 1;
            renderPage();

            card.classList.add('sorot');
            const h = card.querySelector('.section-title');
            h.querySelectorAll('.badge-baru').forEach(b => b.remove());
            const b = document.createElement('span');
            b.className = 'badge-baru';
            b.textContent = label;
            h.appendChild(b);

            setTimeout(() => card.scrollIntoView({ behavior: 'smooth', block: 'center' }), 200);
            return true;
        }

        if (cards.length) {
            $('search-station').addEventListener('input', applySearch);
            renderPage();

            // Cari kartu yang perlu ditandai: dari server (session 'sorot') atau dari aksi yang tersimpan di browser
            let target = document.querySelector('.station-card.sorot');
            let label = '✓ Baru disimpan';
            if (PEND && PEND.mode === 'edit')   label = '✓ Baru diperbarui';
            if (PEND && PEND.mode === 'create') label = '✓ Baru ditambahkan';

            if (!target && PEND) {
                if (PEND.mode === 'edit') {
                    target = document.getElementById('station-' + PEND.id);
                } else if (PEND.mode === 'create') {
                    const n = norm(PEND.nama);
                    const cocok = cards.filter(c => norm(c.dataset.name) === n);
                    target = cocok[cocok.length - 1] || null;
                }
            }

            if (target && sorotKartu(target, label)) {
                const nm = target.dataset.name;
                const kata = label.indexOf('ditambahkan') > -1 ? 'ditambahkan' : (label.indexOf('diperbarui') > -1 ? 'diperbarui' : 'disimpan');
                toast('✓ Stasiun "' + nm + '" berhasil ' + kata + '.');
            }
        }

        // Notifikasi setelah hapus
        if (PEND && PEND.mode === 'delete') {
            toast('🗑 Stasiun "' + PEND.nama + '" telah dihapus.', true);
        }

        /* =====================================================
         *  CRUD LOKASI STASIUN (tambah, edit, detail, hapus)
         * ===================================================== */
        const CRUD = JSON.parse(PAGE.crud);
        const URL_STORE   = PAGE.urlStore;
        const URL_UPDATE  = PAGE.urlUpdate;
        const URL_DESTROY = PAGE.urlDestroy;
        const ST_BADGE = { aktif: 'green', tersedia: 'green', maintenance: 'orange', perbaikan: 'orange', nonaktif: '' };
        let deleteName = '';

        const findCrud = id => CRUD.find(x => x.id === String(id));
        function bukaModal(id)  { $(id).classList.add('active'); }
        function tutupModal(id) { $(id).classList.remove('active'); }

        // Tutup modal CRUD saat klik latar / tekan Escape
        ['formModal', 'detailModal', 'deleteModal'].forEach(id => {
            $(id).addEventListener('click', e => { if (e.target.id === id) tutupModal(id); });
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') ['formModal', 'detailModal', 'deleteModal'].forEach(tutupModal);
        });

        // Simpan aksi sebelum form dikirim (dipakai untuk penanda setelah halaman dimuat ulang)
        $('stationForm').addEventListener('submit', () => {
            simpanAksi({ mode: $('fMode').value, id: $('fId').value, nama: $('nama_st').value });
        });
        $('deleteForm').addEventListener('submit', () => {
            simpanAksi({ mode: 'delete', nama: deleteName });
        });

        /* ---------- Tambah / Edit ---------- */
        function bukaForm(mode, id, oldVals) {
            const form = $('stationForm');
            const s = mode === 'edit' ? findCrud(id) : null;
            if (mode === 'edit' && !s) return;

            // Bersihkan penanda error lama
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            $('fMode').value = mode;
            $('fId').value = s ? s.id : '';
            $('fMethod').disabled = mode !== 'edit';
            form.action = mode === 'edit' ? URL_UPDATE.replace('__ID__', encodeURIComponent(s.id)) : URL_STORE;
            $('formTitle').textContent = mode === 'edit' ? '✏️ Edit Lokasi Stasiun' : '➕ Tambah Lokasi Stasiun';
            $('formSubmit').textContent = mode === 'edit' ? 'Simpan perubahan' : 'Simpan station';

            const v = oldVals || {
                nama_st:   s ? s.nama   : '',
                alamat:    s ? s.alamat : '',
                latitude:  s && s.lat !== null ? s.lat : '',
                longitude: s && s.lng !== null ? s.lng : '',
                status:    s ? s.status : 'aktif'
            };
            $('nama_st').value   = v.nama_st   ?? '';
            $('alamat').value    = v.alamat    ?? '';
            $('latitude').value  = v.latitude  ?? '';
            $('longitude').value = v.longitude ?? '';
            $('status').value    = v.status    || 'aktif';

            bukaModal('formModal');
            setTimeout(() => $('nama_st').focus(), 120);
        }

        /* ---------- Detail ---------- */
        function lihatDetail(id) {
            const s = findCrud(id);
            if (!s) return;
            const koordinat = (s.lat !== null && s.lng !== null) ? s.lat + ', ' + s.lng : 'Belum diatur';
            const warna = ST_BADGE[s.status] || '';

            let html =
                '<div class="detail-grid">' +
                    '<div class="detail-item full"><div class="d-label">Nama Stasiun</div><div class="d-value"><strong>' + esc(s.nama) + '</strong></div></div>' +
                    '<div class="detail-item full"><div class="d-label">Alamat</div><div class="d-value">' + esc(s.alamat) + '</div></div>' +
                    '<div class="detail-item"><div class="d-label">Koordinat</div><div class="d-value">' + esc(koordinat) + '</div></div>' +
                    '<div class="detail-item"><div class="d-label">Status</div><div class="d-value"><span class="badge ' + warna + '">' + esc(s.status) + '</span></div></div>' +
                    '<div class="detail-item"><div class="d-label">Total Charger</div><div class="d-value">' + s.total + ' unit</div></div>' +
                    '<div class="detail-item"><div class="d-label">Charger Tersedia</div><div class="d-value">' + s.tersedia + ' dari ' + s.total + '</div></div>' +
                '</div>' +
                '<div class="table-title">Daftar Charger</div>';

            if (s.chargers.length) {
                html += '<div class="table-responsive"><table><thead><tr><th>Kode</th><th>Konektor</th><th>Daya</th><th>Tarif / kWh</th><th>Status</th></tr></thead><tbody>' +
                    s.chargers.map(c => {
                        const b = { tersedia: 'green', digunakan: 'blue', error: 'red', perbaikan: 'orange' }[c.status] || '';
                        return '<tr><td><strong>' + esc(c.kode) + '</strong></td><td>' + esc(c.konektor) + '</td><td>' + esc(c.daya) + ' kW</td>' +
                               '<td>' + esc(c.tarif) + '</td><td><span class="badge ' + b + '">' + esc(c.status) + '</span></td></tr>';
                    }).join('') + '</tbody></table></div>';
            } else {
                html += '<p class="empty-text">Belum ada perangkat charger yang terdaftar di stasiun ini.</p>';
            }

            $('detailTitle').textContent = '🔎 Detail: ' + s.nama;
            $('detailBody').innerHTML = html;
            $('detailEdit').onclick = () => { tutupModal('detailModal'); bukaForm('edit', s.id); };
            bukaModal('detailModal');
        }

        /* ---------- Hapus ---------- */
        function konfirmasiHapus(id) {
            const s = findCrud(id);
            if (!s) return;
            deleteName = s.nama;
            $('deleteTitle').textContent = '🗑 Hapus "' + s.nama + '"?';
            let html = '<p class="ua-intro">Lokasi stasiun ini akan dihapus. Tindakan ini tidak dapat dibatalkan.</p>';
            if (s.total > 0) {
                html += '<div class="del-warn">⚠ Stasiun ini masih memiliki ' + s.total + ' charger terdaftar. ' +
                        'Pastikan data charger terkait sudah dipindahkan atau diperlakukan sesuai aturan sistem sebelum menghapus.</div>';
            }
            $('deleteBody').innerHTML = html;
            $('deleteForm').action = URL_DESTROY.replace('__ID__', encodeURIComponent(s.id));
            bukaModal('deleteModal');
        }

        /* ---------- Buka kembali form jika validasi server gagal ---------- */
        const OLD = JSON.parse(PAGE.old);
        if (OLD) {
            bukaForm(OLD.mode, OLD.id, OLD.values);
            Object.entries(OLD.errors).forEach(([field, msgs]) => {
                const el = $(field);
                if (!el) return;
                el.classList.add('is-invalid');
                const d = document.createElement('div');
                d.className = 'invalid-feedback';
                d.textContent = msgs[0];
                el.insertAdjacentElement('afterend', d);
            });
        }
    </script>
</body>
</html>