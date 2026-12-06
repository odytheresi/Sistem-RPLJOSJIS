<style>
    * {
        box-sizing: border-box;
    }
    .riwayat-container {
        max-width: 1000px;
        margin: 30px auto;
        padding: 20px;
        padding-bottom: 100px;
    }
    .riwayat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 12px;
    }
    .riwayat-header h2 {
        margin: 0;
        color: #1e293b;
        font-size: 25px;
        font-weight: 700;
    }
    .riwayat-header p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
    }
    .btn-kembali {
        background: #f1f5f9;
        color: #334155;
        padding: 10px 16px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
        white-space: nowrap;
    }
    .btn-kembali:hover {
        background: #e2e8f0;
    }
    .riwayat-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        transition: 0.2s;
    }
    .riwayat-card:hover {
        box-shadow: 0 7px 20px rgba(15, 23, 42, 0.08);
        transform: translateY(-2px);
    }
    .riwayat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-bottom: 17px;
        border-bottom: 1px solid #edf0f4;
        margin-bottom: 18px;
    }
    .sesi-title {
        margin: 0;
        color: #1e293b;
        font-size: 17px;
        font-weight: 700;
    }
    .sesi-tanggal {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 5px;
    }
    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
        white-space: nowrap;
    }
    .selesai, .berhasil {
        background: #dcfce7;
        color: #15803d;
    }
    .berlangsung, .menunggu {
        background: #fef3c7;
        color: #a16207;
    }
    .dibatalkan, .gagal {
        background: #fee2e2;
        color: #b91c1c;
    }
    .riwayat-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }
    .info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: #f8fafc;
        border-radius: 10px;
        min-width: 0;
    }
    .info-icon {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf1ff;
        border-radius: 9px;
        font-size: 18px;
    }
    .info-text {
        min-width: 0;
    }
    .info-text small {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-bottom: 4px;
    }
    .info-text strong {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }
    .riwayat-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 15px;
    }
    .summary-item {
        background: #f1f5f9;
        padding: 14px;
        border-radius: 10px;
    }
    .summary-item small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 6px;
    }
    .summary-item strong {
        color: #1e293b;
        font-size: 16px;
    }
    .biaya-box {
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        padding: 16px;
        margin-top: 16px;
    }
    .biaya-box small {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 5px;
    }
    .biaya-box strong {
        color: #1d4ed8;
        font-size: 23px;
        font-weight: 800;
    }
    .status-pembayaran {
        margin-top: 16px;
        padding-top: 15px;
        border-top: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .status-pembayaran strong {
        color: #475569;
        font-size: 13px;
    }
    .riwayat-actions {
        margin-top: 16px;
        display: flex;
        justify-content: flex-end;
    }
    .btn-bukti, .btn-bayar {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }
    .btn-bukti {
        background: #2563eb;
        color: white;
    }
    .btn-bukti:hover {
        background: #1d4ed8;
    }
    .btn-bayar {
        background: #16a34a;
        color: white;
    }
    .btn-bayar:hover {
        background: #15803d;
    }
    .kosong {
        text-align: center;
        background: white;
        padding: 50px 20px;
        border-radius: 15px;
        border: 1px solid #e2e8f0;
        color: #64748b;
    }
    .kosong-icon {
        font-size: 42px;
        margin-bottom: 12px;
    }
    .kosong h3 {
        color: #334155;
        margin: 0 0 8px;
    }
    .kosong p {
        font-size: 13px;
        margin: 0;
    }
    @media (max-width: 600px) {
        .riwayat-container {
            padding: 15px;
            margin-top: 20px;
        }
        .riwayat-header {
            align-items: flex-start;
        }
        .riwayat-header h2 {
            font-size: 21px;
        }
        .riwayat-card {
            padding: 16px;
        }
        .riwayat-card-header {
            align-items: flex-start;
        }
        .riwayat-info {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .riwayat-summary {
            grid-template-columns: 1fr 1fr;
        }
        .status-pembayaran {
            align-items: flex-start;
        }
        .riwayat-actions {
            justify-content: stretch;
        }
        .riwayat-actions a {
            text-align: center;
            width: 100%;
        }
        .btn-kembali {
            padding: 9px 11px;
        }
    }

/* Tab Riwayat */
.tab-menu {
    display: flex;
    gap: 10px;
    margin-bottom: 22px;
    border-bottom: 2px solid #e2e8f0;
}

.tab-btn {
    border: none;
    background: transparent;
    color: #64748b;
    padding: 13px 18px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    margin-bottom: -2px;
}

.tab-btn.active {
    color: #2563eb;
    border-bottom-color: #2563eb;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

/* Card riwayat keluhan */
.keluhan-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 15px;
    padding: 22px;
    margin-bottom: 18px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
}

.keluhan-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
}

.keluhan-tanggal {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 5px;
}

.keluhan-isi {
    background: #f8fafc;
    padding: 15px;
    border-radius: 10px;
    color: #334155;
    font-size: 14px;
    line-height: 1.6;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.keluhan-tanggapan {
    margin-top: 15px;
    background: #eff6ff;
    padding: 15px;
    border-radius: 10px;
    color: #334155;
    font-size: 13px;
    line-height: 1.6;
}
.status.diproses {
    background: #dbeafe;
    color: #1d4ed8;
}
.status.ditolak {
    background: #fee2e2;
    color: #b91c1c;
}
@media (max-width: 600px) {
    .tab-menu {
        gap: 0;
    }
    .tab-btn {
        flex: 1;
        padding: 12px 8px;
        font-size: 12px;
    }
    .keluhan-card {
        padding: 16px;
    }
    .keluhan-header {
        align-items: flex-start;
    }
}

</style>
<div class="riwayat-container">
    <div class="riwayat-header">
        <div>
            <h2>Riwayat Aktivitas</h2>
            <p>Lihat riwayat charging dan keluhan kamu.</p>
        </div>
        <a href="{{ route('pengemudi.dashboard') }}" class="btn-kembali">
            ← Kembali
        </a>
    </div>
    <div class="tab-menu">
        <button type="button" class="tab-btn active" onclick="bukaTab('charging', this)">
            ⚡ Riwayat Charging
        </button>
        <button type="button" class="tab-btn" onclick="bukaTab('keluhan', this)">
            📋 Riwayat Keluhan
        </button>
    </div>
    
    {{-- TAB RIWAYAT CHARGING --}}
    <div id="tab-charging" class="tab-content active">
        @forelse ($riwayat as $item)
            <div class="riwayat-card">
                <div class="riwayat-card-header">
                    <div>
                        <h3 class="sesi-title">
                            Sesi Charging #{{ $item->id_sesi }}
                        </h3>
                        <div class="sesi-tanggal">
                            📅 {{ \Carbon\Carbon::parse($item->wkt_mulai)->format('d M Y, H:i') }}
                        </div>
                    </div>
                    <span class="status {{ $item->status }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>
                <div class="riwayat-info">
                    <div class="info-item">
                        <div class="info-icon">🚗</div>
                        <div class="info-text">
                            <small>Kendaraan</small>
                            <strong>
                                {{ $item->merk }} {{ $item->model }}
                                ({{ $item->no_plat }})
                            </strong>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div class="info-text">
                            <small>Stasiun Charging</small>
                            <strong>{{ $item->nama_st }}</strong>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">⚡</div>
                        <div class="info-text">
                            <small>Charger</small>
                            <strong>{{ $item->kd_charger }}</strong>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">🔋</div>
                        <div class="info-text">
                            <small>Energi Digunakan</small>
                            <strong>
                                {{ number_format($item->energi_pakai, 2, ',', '.') }} kWh
                            </strong>
                        </div>
                    </div>
                </div>
                <div class="riwayat-summary">
                    <div class="summary-item">
                        <small>⏱ Durasi Charging</small>
                        <strong>{{ $item->durasi ?? 0 }} menit</strong>
                    </div>
                    <div class="summary-item">
                        <small>💳 Status Pembayaran</small>
                        <strong>
                            <span class="status {{ $item->status_byr ?? 'menunggu' }}">
                                {{ ucfirst($item->status_byr ?? 'Belum ada transaksi') }}
                            </span>
                        </strong>
                    </div>
                </div>
                <div class="biaya-box">
                    <small>Total Biaya Charging</small>
                    <strong>
                        Rp {{ number_format($item->total_bayar ?? 0, 0, ',', '.') }}
                    </strong>
                </div>
                {{-- Tombol pembayaran --}}
                @if ($item->status_byr == 'menunggu' && $item->id_transaksi)
                    <div class="riwayat-actions">
                        <a href="{{ route('pengemudi.pembayaran.index') }}"
                        class="btn-bayar">
                            Bayar Sekarang →
                        </a>
                    </div>
                {{-- Tombol bukti pembayaran --}}
                @elseif ($item->status_byr == 'berhasil' && $item->id_transaksi)
                    <div class="riwayat-actions">
                        <a href="{{ route('pengemudi.pembayaran.bukti', ['id' => $item->id_transaksi]) }}"
                        class="btn-bukti">
                            Lihat Bukti Pembayaran →
                        </a>
                    </div>
                @endif
            </div>
        @empty
            <div class="kosong">
                <div class="kosong-icon">⚡</div>
                <h3>Belum Ada Riwayat Charging</h3>
                <p>Riwayat sesi charging kamu akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
    {{-- TAB RIWAYAT KELUHAN --}}
    <div id="tab-keluhan" class="tab-content">
        @forelse ($keluhan as $item)
            <div class="keluhan-card">
                <div class="keluhan-header">
                    <div>
                        <h3 class="sesi-title">
                            Keluhan #{{ $item->id_keluhan }}
                        </h3>
                        <div class="keluhan-tanggal">
                            📅
                            {{ \Carbon\Carbon::parse($item->waktu_kirim)->format('d M Y, H:i') }}
                        </div>
                    </div>
                    <span class="status {{ $item->status }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>
                <div class="keluhan-isi">
                    {{ $item->isi_pengaduan }}
                </div>
                <div class="keluhan-tanggapan">
                    <strong>💬 Tanggapan Operator</strong>
                    <div style="margin-top:8px;">
                        {{ $item->tanggapan ?? 'Belum ada tanggapan dari Operator.' }}
                    </div>
                </div>
            </div>
        @empty
            <div class="kosong">
                <div class="kosong-icon">📋</div>
                <h3>Belum Ada Riwayat Keluhan</h3>
                <p>Keluhan yang kamu kirim akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
<script>
    function bukaTab(tab, tombol) {
        document.querySelectorAll('.tab-content').forEach(function(item) {
            item.classList.remove('active');
        });
        document.querySelectorAll('.tab-btn').forEach(function(item) {
            item.classList.remove('active');
        });
        document.getElementById('tab-' + tab).classList.add('active');
        tombol.classList.add('active');
    }
</script>
@include('pengemudi.partials.bottom-nav')
