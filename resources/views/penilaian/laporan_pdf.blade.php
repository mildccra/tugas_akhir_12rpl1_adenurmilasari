<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kebersihan SMKN 1 Maja</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; font-size: 12px; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .img-bukti { width: 80px; height: auto; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0;">LAPORAN KEBERSIHAN KELAS</h2>
        <h3 style="margin: 5px 0;">SMKN 1 MAJA</h3>
        <p style="font-size: 12px;">Dicetak pada: {{ date('d-m-Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Input</th>
                <th>Nama Kelas</th>
                <th>Skor Akhir</th>
                <th>Foto Bukti (Bab 5.3)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $key => $p)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $p->tanggal_input }}</td> <td>{{ $p->kelas->nama_kelas }}</td> <td style="font-weight: bold;">{{ $p->total_skor }}</td> <td>
                    @if($p->foto_bukti)
                        {{-- Gunakan public_path agar DOMPDF bisa membaca file dari storage lokal --}}
                        <img src="{{ public_path('storage/bukti/' . $p->foto_bukti) }}" class="img-bukti">
                    @else
                        <span style="color: red;">Tidak ada foto</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>