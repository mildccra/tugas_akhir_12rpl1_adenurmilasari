<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPEKEL - Input Penilaian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4 mb-5">
        <div class="card shadow-sm col-md-8 mx-auto">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Form Penilaian Kebersihan Kelas</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('penilaian.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Kelas</label>
                        <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $item)
                                <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <hr>
                    <h6>Input Skor Kriteria (1-100)</h6>
                    
                    @foreach($kriteria as $k)
                    <div class="mb-3">
                        <label class="form-label">{{ $k->nama_kriteria }} (Bobot: {{ $k->bobot }}%)</label>
                        <input type="number" name="skor[]" class="form-control" min="0" max="100" placeholder="0-100" required>
                        <input type="hidden" name="kriteria_id[]" value="{{ $k->id }}">
                    </div>
                    @endforeach

                    <hr>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Unggah Foto Bukti Kebersihan</label>
                        <input type="file" name="foto_bukti" class="form-control @error('foto_bukti') is-invalid @enderror" accept="image/*" required>
                        <small class="text-muted">Format: JPG, JPEG, PNG (Maks 2MB)</small>
                        @error('foto_bukti') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success py-2">Simpan Penilaian</button>
                        <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>