<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Edit Kendaraan</title>
    @include('pengemudi.partials.phone-style')
    <style>
        .phone *{box-sizing:border-box}
        .phone .hero{height:auto !important;min-height:0 !important;padding-bottom:22px !important}
        .phone .body{margin-top:0 !important;padding-top:16px !important}
        .hero .sub{margin:8px 0 0;font-size:12.5px;line-height:1.5;opacity:.92}
        .phone p{font-size:13px;line-height:1.5}

        .top-row{display:flex;align-items:center;gap:12px}
        .back-btn{width:40px;height:40px;border-radius:14px;background:rgba(255,255,255,.2);color:#fff;display:grid;place-items:center;flex-shrink:0}
        .back-btn:hover{background:rgba(255,255,255,.32)}
        .back-btn svg{width:20px;height:20px}

        .form-card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:16px;box-shadow:0 4px 14px rgba(22,39,72,.05)}
        .field{margin-bottom:14px}
        .judul{display:block;margin-bottom:8px;font-size:13px;font-weight:700}
        .field input{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:14px;background:#fff;font:inherit;font-size:14px;color:inherit}
        .field input:focus{outline:none;border-color:var(--green)}
        .error{color:#b42318;font-size:12.5px;margin-top:6px}
        .help{color:var(--muted);margin:0 0 8px}

        .connector-option{display:flex;align-items:center;gap:12px;padding:12px 14px;margin-bottom:8px;border:2px solid var(--line);border-radius:16px;background:#fff;transition:.2s}
        .connector-option:hover{border-color:var(--green)}
        .connector-option:has(input:checked){border-color:var(--green);background:var(--green-soft)}
        .connector-option input{width:20px;height:20px;flex-shrink:0;accent-color:var(--green);margin:0}
        .connector-option label{flex:1;margin:0;font-size:13.5px;font-weight:600;cursor:pointer}

        .aksi{display:flex;flex-direction:column;gap:10px;margin-top:18px}
        .button{display:block;width:100%;padding:14px;border:0;border-radius:16px;text-align:center;font:inherit;font-size:15px;font-weight:700;cursor:pointer}
        .save{color:#fff;background:linear-gradient(135deg,var(--green),var(--green-deep));box-shadow:0 10px 22px rgba(61,158,113,.3)}
        .back{background:#fff;border:1px solid var(--line);color:var(--green-dark)}
    </style>
</head>
<body class="in-phone">
<div class="phone">
    <div class="screen">

        <!-- HEADER -->
        <div class="hero">
            <div class="hero-top">
                <div class="top-row">
                    <a href="{{ route('pengemudi.kendaraan.index') }}" class="back-btn" title="Kembali" aria-label="Kembali">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                    </a>
                    <div>
                        <small>Sistem Manajemen Charging EV</small>
                        <h1>Edit Kendaraan 🚗</h1>
                    </div>
                </div>
            </div>
            <p class="sub">Perbarui data kendaraan dan tipe konektornya.</p>
        </div>

                <div class="body">
            <form action="{{ route('pengemudi.kendaraan.update', $kendaraan->id_kendaraan) }}"
                  method="POST">
                @csrf
                @method('PUT')
                <div class="form-card">

                    <div class="field">
                        <label class="judul">Nomor Plat</label>
                        <input type="text" name="no_plat"
                               value="{{ old('no_plat', $kendaraan->no_plat) }}"
                               maxlength="15" required>
                        @error('no_plat')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="judul">Merk Kendaraan</label>
                        <input type="text" name="merk"
                               value="{{ old('merk', $kendaraan->merk) }}"
                               maxlength="50" required>
                        @error('merk')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="judul">Model Kendaraan</label>
                        <input type="text" name="model"
                               value="{{ old('model', $kendaraan->model) }}"
                               maxlength="50" required>
                        @error('model')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="judul">Kapasitas Baterai (kWh)</label>
                        <p class="help">Isi antara {{ config('ev.baterai_min', 1) }} sampai {{ config('ev.baterai_maks', 250) }} kWh.</p>
                        <input type="number" name="kapasitas_baterai"
                               value="{{ old('kapasitas_baterai', $kendaraan->kapasitas_baterai) }}"
                               min="{{ config('ev.baterai_min', 1) }}" max="{{ config('ev.baterai_maks', 250) }}" step="0.01" required>
                        @error('kapasitas_baterai')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field" style="margin-bottom:0">
                        <label class="judul">Tipe Konektor Kendaraan <span style="color:#b42318">*</span></label>
                        <p class="help">Wajib pilih minimal 1 dan maksimal {{ config('ev.konektor_maks', 2) }} tipe konektor yang didukung kendaraan kamu.</p>
                        @foreach ($tipeKonektors as $konektor)
                            <div class="connector-option">
                                <input type="checkbox"
                                       id="konektor_{{ $konektor->id_konektor }}"
                                       name="tipe_konektor[]"
                                       value="{{ $konektor->id_konektor }}"
                                       {{ in_array(
                                           (string) $konektor->id_konektor,
                                           array_map('strval', old(
                                               'tipe_konektor',
                                               $kendaraan->tipeKonektors->pluck('id_konektor')->toArray()
                                           ))
                                       ) ? 'checked' : '' }}>
                                <label for="konektor_{{ $konektor->id_konektor }}">
                                    {{ $konektor->nama_konektor }}
                                    ({{ $konektor->jenis_charging }})
                                </label>
                            </div>
                        @endforeach
                        @error('tipe_konektor')
                            <div class="error">{{ $message }}</div>
                        @enderror
                        @error('tipe_konektor.*')
                            <div class="error">{{ $message }}</div>
                        @enderror
                        <p class="konektor-info" id="infoKonektor"></p>
                        <div class="field-error" id="pesanKonektor"></div>
                    </div>
                </div>

                <div class="aksi">
                    <button type="submit" class="button save">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('pengemudi.kendaraan.index') }}" class="button back">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@include('kendaraan._script-konektor')
</body>
</html>