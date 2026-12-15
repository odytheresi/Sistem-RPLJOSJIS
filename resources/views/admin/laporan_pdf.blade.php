<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan EV ChargeHub</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #172033; }
        h1 { font-size: 16px; margin: 0; color: #2f7d59; }
        h3 { font-size: 12px; margin: 16px 0 6px; color: #133968; }
        .periode { margin: 4px 0 12px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #94a3b8; padding: 5px 6px; text-align: left; vertical-align: top; word-wrap: break-word; }
        th { background-color: #e0f1e8; font-weight: bold; }
        tr { page-break-inside: avoid; }
        .kanan { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan EV ChargeHub</h1>
    <div class="periode">
        Periode: {{ $periode['dari'] }} s/d {{ $periode['sampai'] }} &bull; Dicetak: {{ now()->format('d-m-Y H:i') }}
    </div>

    <h3>Ringkasan</h3>
    <table>
        <tbody>
            <tr><th>Total Transaksi Berhasil</th><td class="kanan">{{ number_format($total_transaksi ?? 0, 0, ',', '.') }}</td></tr>
            <tr><th>Total Pendapatan</th><td class="kanan">Rp {{ number_format($total_pendapatan ?? 0, 0, ',', '.') }}</td></tr>
            <tr><th>Laporan Kerusakan</th><td class="kanan">{{ count($kerusakan ?? []) }}</td></tr>
            <tr><th>Total Aktivitas</th><td class="kanan">{{ number_format($total_aktivitas ?? 0, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <h3>Sesi Charging per Bulan</h3>
    <table>
        <thead><tr><th>Bulan</th><th class="kanan">Jumlah Sesi</th><th class="kanan">Energi (kWh)</th></tr></thead>
        <tbody>
            @forelse ($sesi_per_bulan as $r)
                <tr>
                    <td>{{ data_get($r, 'bulan') }}</td>
                    <td class="kanan">{{ data_get($r, 'jumlah_sesi') }}</td>
                    <td class="kanan">{{ number_format((float) data_get($r, 'total_kwh'), 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Pendapatan per Stasiun</h3>
    <table>
        <thead><tr><th>Stasiun</th><th class="kanan">Transaksi</th><th class="kanan">Pendapatan</th></tr></thead>
        <tbody>
            @forelse ($pendapatan_per_stasiun as $r)
                <tr>
                    <td>{{ data_get($r, 'stasiun') }}</td>
                    <td class="kanan">{{ data_get($r, 'jumlah_transaksi') }}</td>
                    <td class="kanan">Rp {{ number_format((float) data_get($r, 'total_pendapatan'), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Riwayat Kerusakan Charger</h3>
    <table>
        <thead>
            <tr>
                <th>Stasiun</th><th>Charger</th><th>Deskripsi</th>
                <th>Dilaporkan</th><th>Selesai</th><th>Status</th><th class="kanan">Durasi (jam)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kerusakan as $r)
                <tr>
                    <td>{{ data_get($r, 'stasiun') }}</td>
                    <td>{{ data_get($r, 'charger') }}</td>
                    <td>{{ data_get($r, 'deskripsi') ?: '-' }}</td>
                    <td>{{ data_get($r, 'waktu_lapor') ?? '-' }}</td>
                    <td>{{ data_get($r, 'waktu_selesai') ?? '-' }}</td>
                    <td>{{ data_get($r, 'status') ?? '-' }}</td>
                    <td class="kanan">{{ data_get($r, 'durasi_jam') }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Aktivitas per Jenis</h3>
    <table>
        <thead><tr><th>Aktivitas</th><th class="kanan">Jumlah</th></tr></thead>
        <tbody>
            @forelse ($per_aktivitas as $r)
                <tr><td>{{ data_get($r, 'aktivitas') }}</td><td class="kanan">{{ data_get($r, 'total') }}</td></tr>
            @empty
                <tr><td colspan="2">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>User Teraktif</h3>
    <table>
        <thead><tr><th>User</th><th class="kanan">Jumlah</th></tr></thead>
        <tbody>
            @forelse ($user_teraktif as $r)
                <tr><td>{{ data_get($r, 'user.identifier') ?? data_get($r, 'id_user') ?? '-' }}</td><td class="kanan">{{ data_get($r, 'total') }}</td></tr>
            @empty
                <tr><td colspan="2">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Aktivitas per Hari</h3>
    <table>
        <thead><tr><th>Tanggal</th><th class="kanan">Jumlah</th></tr></thead>
        <tbody>
            @forelse ($per_hari as $r)
                <tr><td>{{ data_get($r, 'tanggal') }}</td><td class="kanan">{{ data_get($r, 'total') }}</td></tr>
            @empty
                <tr><td colspan="2">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>