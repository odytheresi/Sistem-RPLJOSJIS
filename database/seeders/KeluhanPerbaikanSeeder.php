<?php

namespace Database\Seeders;

use App\Models\Charger;
use App\Models\ChargingStation;
use App\Models\Keluhan;
use App\Models\Pengemudi;
use App\Models\Perbaikan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

class KeluhanPerbaikanSeeder extends Seeder
{
    public function run(): void
    {
        $pengemudi = Pengemudi::orderBy('id_pengemudi')->get();

        if ($pengemudi->isEmpty()) {
            $this->command?->warn('Tabel pengemudi masih kosong. Jalankan PengemudiSeeder terlebih dahulu.');

            return;
        }

        $this->seedKeluhan($pengemudi);
        $this->seedMaintenanceTanpaKeluhan();

        $this->command?->info('Seeder keluhan dan maintenance selesai.');
    }

    private function seedKeluhan(Collection $pengemudi): void
    {
        foreach ($this->dataKeluhan() as $index => $row) {
            $station = ChargingStation::where('nama_st', $row['station'])->first();

            if (! $station) {
                $this->command?->warn("Stasiun {$row['station']} tidak ditemukan, dilewati.");

                continue;
            }

            $charger = $this->cariCharger($station, $row['charger']);

            if (! $charger) {
                $this->command?->warn("Charger {$row['charger']} tidak ditemukan di {$station->nama_st}, dilewati.");

                continue;
            }

            $isi = str_replace(
                ['{charger}', '{station}'],
                [$charger->kd_charger, $station->nama_st],
                $row['isi']
            );

            $waktu = now()->subDays($row['days_ago']);

            $keluhan = Keluhan::firstOrCreate(
                [
                    'id_station' => $station->id_station,
                    'isi_keluhan' => $isi,
                ],
                [
                    'id_pengemudi' => $pengemudi[$index % $pengemudi->count()]->id_pengemudi,
                    'id_charger' => $charger->id_charger,
                    'status' => $row['status'],
                ]
            );

            if ($keluhan->wasRecentlyCreated) {
                $keluhan->forceFill([
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                    'balasan' => $row['balasan'] ?? null,
                    'dibalas_at' => isset($row['balasan']) ? $waktu->copy()->addHours(4) : null,
                ])->save();
            }

            if (empty($row['maintenance'])) {
                continue;
            }

            $maintenance = $row['maintenance'];
            $tglJadwal = $waktu->copy()->addDays($maintenance['jadwal_hari'] ?? 1);
            $tglSelesai = $maintenance['status'] === 'selesai'
                ? $tglJadwal->copy()->addDays($maintenance['selesai_hari'] ?? 1)
                : null;

            $perbaikan = Perbaikan::firstOrCreate(
                [
                    'id_keluhan' => $keluhan->id_keluhan,
                    'jenis_maintenance' => $maintenance['jenis'],
                ],
                [
                    'id_charger' => $charger->id_charger,
                    'tgl_jadwal' => $tglJadwal,
                    'keterangan' => $maintenance['keterangan'] ?? null,
                    'status' => $maintenance['status'],
                    'tgl_selesai' => $tglSelesai,
                ]
            );

            if ($perbaikan->wasRecentlyCreated) {
                $perbaikan->forceFill([
                    'created_at' => $waktu->copy()->addHours(1),
                    'updated_at' => $tglSelesai ?? $tglJadwal,
                ])->save();
            }
        }
    }

    private function seedMaintenanceTanpaKeluhan(): void
    {
        foreach ($this->dataMaintenance() as $row) {
            $station = ChargingStation::where('nama_st', $row['station'])->first();

            if (! $station) {
                $this->command?->warn("Stasiun {$row['station']} tidak ditemukan, dilewati.");

                continue;
            }

            $charger = $this->cariCharger($station, $row['charger']);

            if (! $charger) {
                $this->command?->warn("Charger {$row['charger']} tidak ditemukan di {$station->nama_st}, dilewati.");

                continue;
            }

            $tglJadwal = now()->addDays($row['jadwal_hari']);
            $tglSelesai = $row['status'] === 'selesai'
                ? $tglJadwal->copy()->addHours(4)
                : null;

            Perbaikan::firstOrCreate(
                [
                    'id_charger' => $charger->id_charger,
                    'id_keluhan' => null,
                    'jenis_maintenance' => $row['jenis'],
                ],
                [
                    'tgl_jadwal' => $tglJadwal,
                    'keterangan' => $row['keterangan'],
                    'status' => $row['status'],
                    'tgl_selesai' => $tglSelesai,
                ]
            );
        }
    }

    private function cariCharger(ChargingStation $station, string $kode): ?Charger
    {
        return Charger::where('id_station', $station->id_station)
            ->where('kd_charger', $kode)
            ->first();
    }

    private function dataKeluhan(): array
    {
        return [
            [
                'station' => 'SPKLU Malioboro Plaza',
                'charger' => 'MLB-01',
                'days_ago' => 14,
                'status' => 'selesai',
                'isi' => 'Charger {charger} di {station} berhenti mengisi daya setelah beberapa menit. Layar menampilkan pesan gangguan.',
                'balasan' => 'Terima kasih atas laporannya. Tim teknisi sudah mengganti konektor dan menguji ulang charger. Charger sudah kembali normal.',
                'maintenance' => [
                    'jenis' => 'Perbaikan konektor',
                    'status' => 'selesai',
                    'keterangan' => 'Konektor CCS2 diganti dan charger diuji ulang. Tidak ada gangguan setelah pengujian.',
                    'jadwal_hari' => 1,
                    'selesai_hari' => 3,
                ],
            ],
            [
                'station' => 'SPKLU Tugu Station',
                'charger' => 'TGU-02',
                'days_ago' => 7,
                'status' => 'diproses',
                'isi' => 'Layar charger {charger} di {station} mati dan tidak bisa digunakan untuk memulai pengisian.',
                'balasan' => 'Laporan Anda sudah kami terima. Penggantian modul layar sedang dijadwalkan oleh tim teknisi.',
                'maintenance' => [
                    'jenis' => 'Penggantian modul layar',
                    'status' => 'proses',
                    'keterangan' => 'Modul layar dalam proses penggantian. Charger sementara tidak dapat digunakan.',
                    'jadwal_hari' => 1,
                ],
            ],
            [
                'station' => 'SPKLU Jogja City Mall',
                'charger' => 'JCM-03',
                'days_ago' => 2,
                'status' => 'menunggu',
                'isi' => 'Charger {charger} di {station} tidak mengeluarkan daya walaupun aplikasi menunjukkan status tersedia.',
                'balasan' => null,
            ],
            [
                'station' => 'SPKLU Kampus UGM',
                'charger' => 'UGM-01',
                'days_ago' => 2,
                'status' => 'diproses',
                'isi' => 'Daya pengisian di charger {charger} {station} naik-turun dan sering terputus sendiri.',
                'balasan' => 'Terima kasih atas laporannya. Kami sudah menjadwalkan pemeriksaan menyeluruh pada unit tersebut.',
                'maintenance' => [
                    'jenis' => 'Pemeriksaan rutin',
                    'status' => 'dijadwalkan',
                    'keterangan' => 'Pemeriksaan menyeluruh setelah laporan daya tidak stabil.',
                    'jadwal_hari' => 3,
                ],
            ],
            [
                'station' => 'Charging Station Malioboro Mall',
                'charger' => 'YGY-MLB-DC03',
                'days_ago' => 20,
                'status' => 'selesai',
                'isi' => 'Tarif yang muncul di aplikasi untuk {station} berbeda dengan yang tertulis di layar charger {charger}.',
                'balasan' => 'Terima kasih atas laporannya. Kami sudah menyelaraskan tarif pada aplikasi dan layar charger. Selisih pembayaran akan dikembalikan.',
                'maintenance' => [
                    'jenis' => 'Kalibrasi daya',
                    'status' => 'selesai',
                    'keterangan' => 'Kalibrasi ulang meteran daya dan sinkronisasi tarif dengan aplikasi.',
                    'jadwal_hari' => 1,
                    'selesai_hari' => 2,
                ],
            ],
            [
                'station' => 'Charging Station Ambarrukmo Plaza',
                'charger' => 'SLM-AMB-DC03',
                'days_ago' => 1,
                'status' => 'menunggu',
                'isi' => 'Charger {charger} di {station} tercatat sedang digunakan, tetapi tidak ada kendaraan yang terlihat di area pengisian.',
                'balasan' => null,
            ],
            [
                'station' => 'Charging Station Hartono Mall Yogyakarta',
                'charger' => 'SLM-HTN-DC03',
                'days_ago' => 5,
                'status' => 'ditolak',
                'isi' => 'Area pengisian di {station} kotor dan kabel charger {charger} tertinggal di lantai.',
                'balasan' => 'Terima kasih atas laporannya. Setelah pengecekan, area sudah dibersihkan oleh petugas dan kabel sudah dirapikan.',
                'maintenance' => [
                    'jenis' => 'Pembersihan unit',
                    'status' => 'dibatalkan',
                    'keterangan' => 'Dibatalkan karena kebersihan area sudah ditangani petugas saat verifikasi lapangan.',
                    'jadwal_hari' => 1,
                ],
            ],
            [
                'station' => 'SPKLU Bandara Internasional Yogyakarta (YIA)',
                'charger' => 'KLP-YIA-DC01',
                'days_ago' => 4,
                'status' => 'diproses',
                'isi' => 'Kabel konektor pada charger {charger} di {station} terkelupas dan perlu segera diperiksa.',
                'balasan' => 'Terima kasih atas laporannya. Tim teknisi sedang memeriksa kabel konektor dan menyiapkan penggantian.',
                'maintenance' => [
                    'jenis' => 'Perbaikan kabel konektor',
                    'status' => 'proses',
                    'keterangan' => 'Kabel konektor diperiksa dan diganti agar aman digunakan.',
                    'jadwal_hari' => 1,
                ],
            ],
            [
                'station' => 'Charging Station Kawasan Candi Prambanan',
                'charger' => 'SLM-PRB-DC03',
                'days_ago' => 15,
                'status' => 'selesai',
                'isi' => 'Charger {charger} di {station} menampilkan status perbaikan, tetapi tidak ada informasi kapan selesai.',
                'balasan' => 'Terima kasih atas laporannya. Perbaikan sudah selesai dan charger kembali tersedia.',
                'maintenance' => [
                    'jenis' => 'Perbaikan konektor',
                    'status' => 'selesai',
                    'keterangan' => 'Konektor dan modul daya diperbaiki, charger diuji dan kembali beroperasi.',
                    'jadwal_hari' => 1,
                    'selesai_hari' => 2,
                ],
            ],
            [
                'station' => 'Charging Station Wisata Kaliurang',
                'charger' => 'SLM-KLU-AC01',
                'days_ago' => 3,
                'status' => 'ditolak',
                'isi' => 'Aplikasi menampilkan charger tersedia di {station}, tetapi saat tiba charger {charger} dalam kondisi error.',
                'balasan' => 'Mohon maaf atas ketidaknyamanannya. Status charger di aplikasi sudah kami perbarui dan akan segera diperbaiki.',
            ],
        ];
    }

    private function dataMaintenance(): array
    {
        return [
            [
                'station' => 'SPKLU Tugu Station',
                'charger' => 'TGU-01',
                'jenis' => 'Pemeriksaan rutin',
                'status' => 'dijadwalkan',
                'keterangan' => 'Pemeriksaan berkala bulanan: kebersihan unit, kabel, dan sistem pendingin.',
                'jadwal_hari' => 3,
            ],
            [
                'station' => 'Charging Station Malioboro Mall',
                'charger' => 'YGY-MLB-AC01',
                'jenis' => 'Pembersihan unit',
                'status' => 'selesai',
                'keterangan' => 'Pembersihan debu pada unit charger dan pengecekan kabel konektor.',
                'jadwal_hari' => -5,
            ],
        ];
    }
}
