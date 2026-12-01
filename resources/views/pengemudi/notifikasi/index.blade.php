
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Pengemudi</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            margin: 0;
            background: #f4f7f5;
            color: #26352d;
        }
        .container {
            max-width: 700px;
            margin: auto;
            padding: 25px 18px;
        }
        .header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        .back {
            text-decoration: none;
            font-size: 25px;
            color: #27865b;
        }
        h2 {
            margin: 0;
            font-size: 22px;
        }
        .info {
            color: #777;
            font-size: 13px;
            margin-top: 6px;
        }
        .btn-read {
            border: none;
            background: #27865b;
            color: white;
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 15px;
        }
        .notif {
            background: white;
            padding: 17px;
            border-radius: 12px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px #00000008;
            border-left: 4px solid #27865b;
        }
        .notif.belum-dibaca {
            background: #eaf6ef;
            border-left-color: #e6a23c;
        }
        .notif h3 {
            margin: 0 0 8px;
            font-size: 16px;
        }
        .notif p {
            margin: 0 0 10px;
            color: #555;
            line-height: 1.5;
        }
        .waktu {
            color: #888;
            font-size: 12px;
        }
        .btn-baca {
            display: inline-block;
            margin-top: 12px;
            color: #27865b;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }
        .kosong {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 12px;
            color: #777;
        }
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
<div class="container">
    <div class="header">
        <a href="{{ route('pengemudi.dashboard') }}" class="back">←</a>
        <div>
            <h2>Notifikasi</h2>
            <div class="info">
                {{ $jumlahBelumDibaca }} notifikasi belum dibaca
            </div>
        </div>
    </div>
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    @if($jumlahBelumDibaca > 0)
        <form action="{{ route('pengemudi.notifikasi.baca-semua') }}"
              method="POST">
            @csrf
            <button type="submit" class="btn-read">
                Tandai Semua Dibaca
            </button>
        </form>
    @endif
    @forelse($notifikasi as $item)
        <div class="notif {{ !$item->status_baca ? 'belum-dibaca' : '' }}">
            <h3>{{ $item->judul }}</h3>

            <p>{{ $item->isi }}</p>

            <div class="waktu">
                {{ $item->waktu?->format('d M Y, H:i') }}
            </div>
            @if(!$item->status_baca)
                <form action="{{ route('pengemudi.notifikasi.baca', $item->id_notif) }}"
                      method="POST">
                    @csrf
                    <button type="submit" class="btn-baca">
                        Tandai Sudah Dibaca
                    </button>
                </form>
            @endif
        </div>
    @empty
        <div class="kosong">
            <div style="font-size:35px;">🔔</div>
            <p>Belum ada notifikasi.</p>
        </div>
    @endforelse
    {{ $notifikasi->links() }}

</div>
</body>
</html>
