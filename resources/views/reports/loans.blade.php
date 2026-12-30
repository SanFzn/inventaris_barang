<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Peminjaman | Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        @media print {
            @page { size: landscape; margin: 10mm; }
            .no-print, .sidebar, .topbar, header, aside { display: none !important; }
            .container-fluid, .container-fluid > .row { display: block !important; height: auto !important; }
            main { width: 100% !important; max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
            .table-responsive { overflow: visible !important; }
            .report-table { font-size: 9pt; }
            .report-table th, .report-table td { padding: 4px; }
            a { color: inherit; text-decoration: none; }
        }
    </style>
</head>
<body class="container-fluid">
    @include('partials.navbar')

    <div class="row">
        @include('partials.sidebar')

        <main class="col-md-9 col-lg-10 px-0">
            <div class="p-4 p-lg-5">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Laporan Peminjaman Barang</h1>
                        <p class="text-muted mb-0">Daftar peminjam, barang, status, dan bukti pengembalian.</p>
                    </div>
                    <button type="button" class="btn btn-primary no-print" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i>Cetak / Simpan
                    </button>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger no-print" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="GET" action="{{ route('reports.loans') }}" class="card content-card mb-4 no-print">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">
                            <div class="col-lg-4">
                                <label for="reportSearch" class="form-label">Peminjam atau barang</label>
                                <input id="reportSearch" type="search" name="q" class="form-control"
                                    value="{{ $filters['q'] ?? '' }}" placeholder="Nama, email, kode, atau nama barang">
                            </div>
                            <div class="col-sm-6 col-lg-2">
                                <label for="reportStatus" class="form-label">Status</label>
                                <select id="reportStatus" name="status_pinjam" class="form-select">
                                    <option value="">Semua status</option>
                                    @foreach (['menunggu' => 'Menunggu', 'dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'ditolak' => 'Ditolak'] as $value => $label)
                                        <option value="{{ $value }}" {{ ($filters['status_pinjam'] ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6 col-lg-2">
                                <label for="reportFrom" class="form-label">Tanggal mulai</label>
                                <input id="reportFrom" type="date" name="tanggal_mulai" class="form-control" value="{{ $filters['tanggal_mulai'] ?? '' }}">
                            </div>
                            <div class="col-sm-6 col-lg-2">
                                <label for="reportTo" class="form-label">Tanggal sampai</label>
                                <input id="reportTo" type="date" name="tanggal_sampai" class="form-control" value="{{ $filters['tanggal_sampai'] ?? '' }}">
                            </div>
                            <div class="col-sm-6 col-lg-2 d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                                <a href="{{ route('reports.loans') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>

                <section class="card content-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h2 class="h5 fw-bold mb-1">Riwayat Peminjaman</h2>
                                <p class="text-muted small mb-0">{{ $peminjamans->count() }} data ditemukan</p>
                            </div>
                            <small class="text-muted">Dicetak {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle report-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>Peminjam</th>
                                        <th>Barang</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Kembali / Rencana</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                        <th>Lokasi Pengembalian</th>
                                        <th>Bukti Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($peminjamans as $index => $peminjaman)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ $peminjaman->user->name ?? 'Pengguna tidak ditemukan' }}</div>
                                                <small class="text-muted">{{ $peminjaman->user->email ?? '-' }}</small>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $peminjaman->barang->nama_barang ?? 'Barang tidak ditemukan' }}</div>
                                                <small class="text-muted">{{ $peminjaman->barang->kode_barang ?? '-' }}</small>
                                                @if ($peminjaman->barang && $peminjaman->barang->kategori)
                                                    <small class="text-muted d-block">{{ $peminjaman->barang->kategori->nama_kategori }}</small>
                                                @endif
                                            </td>
                                            <td>{{ optional($peminjaman->tgl_pinjam)->format('d M Y, H:i') }}</td>
                                            <td>
                                                @if ($peminjaman->tgl_kembali)
                                                    {{ $peminjaman->status_pinjam === 'dikembalikan'
                                                        ? $peminjaman->tgl_kembali->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                                                        : $peminjaman->tgl_kembali->format('d M Y, H:i') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ ucfirst($peminjaman->status_pinjam) }}</td>
                                            <td>{{ $peminjaman->keterangan ?: '-' }}</td>
                                            <td>{{ $peminjaman->lokasi_pengembalian ?: '-' }}</td>
                                            <td>
                                                @if ($peminjaman->foto_pengembalian)
                                                    <a href="{{ route('loans.return-photo', $peminjaman->id_pinjam) }}" target="_blank" rel="noopener">
                                                        Lihat foto
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">Tidak ada data peminjaman untuk filter ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>
</body>
</html>
