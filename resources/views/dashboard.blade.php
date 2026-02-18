<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIPEKEL - SMKN 1 Maja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <span class="navbar-brand mb-0 h1">SIPEKEL SMKN 1 MAJA</span>
            <div class="d-flex text-white">
                <small>{{ date('l, d F Y') }}</small>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card bg-success text-white shadow">
                    <div class="card-body text-center p-4">
                        <h4 class="card-title">🏆 KELAS TERBERSIH PEKAN INI 🏆</h4>
                        @if($kelasTerbersih)
                            <h2 class="display-4 fw-bold">{{ $kelasTerbersih->kelas->nama_kelas }}</h2>
                            <p class="mb-0 fs-5">Dengan Total Skor: <strong>{{ $kelasTerbersih->total_skor }}</strong></p>
                        @else
                            <p class="mb-0">Belum ada data penilaian pekan ini.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white fw-bold d-flex justify-content-between">
                        <span>Grafik Skor Kebersihan Per Kelas</span>
                        <span class="badge bg-primary">Live Data</span>
                    </div>
                    <div class="card-body">
                        <canvas id="chartKebersihan"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item active fw-bold border-0">Menu Navigasi & Laporan</div>
                        
                        <a href="{{ route('penilaian.create') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <span>➕ Input Penilaian</span>
                            <span class="badge bg-secondary rounded-pill">Baru</span>
                        </a>

                        <a href="{{ route('penilaian.cetak') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center bg-danger text-white">
                            <span>📄 Export PDF (Kesiswaan)</span>
                            <i class="bi bi-download"></i>
                        </a>

                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center bg-success text-white">
                            <span>📊 Export Excel</span>
                        </a>
                    </div>
                </div>
                
                <div class="mt-3">
                    <div class="alert alert-info shadow-sm" style="font-size: 0.85rem;">
                        <strong>Info:</strong> Data di atas diperbarui secara otomatis berdasarkan input harian tim penilai.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('chartKebersihan');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!}, // Mengambil nama kelas dari DashboardController
                datasets: [{
                    label: 'Total Skor',
                    data: {!! json_encode($dataSkor) !!}, // Mengambil data skor dari database
                    backgroundColor: 'rgba(13, 110, 253, 0.5)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { 
                        beginAtZero: true, 
                        max: 100,
                        title: { display: true, text: 'Skor (0-100)' }
                    }
                }
            }
        });
    </script>
</body>
</html>