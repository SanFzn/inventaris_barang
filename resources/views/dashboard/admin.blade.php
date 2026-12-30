@if (($pendingApprovalsCount ?? 0) > 0)
    <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-between p-3 p-md-4 mb-4 rounded-3" role="alert">
        <div class="d-flex align-items-center gap-3 mb-3 mb-md-0">
            <div class="rounded-circle bg-warning bg-opacity-25 text-dark d-flex align-items-center justify-content-center flex-shrink-0" style="width: 46px; height: 46px;">
                <i class="bi bi-bell-fill fs-5 text-warning"></i>
            </div>
            <div>
                <h3 class="h6 fw-bold mb-1 text-dark">Pemberitahuan Peminjaman Barang!</h3>
                <p class="mb-0 text-muted small">
                    Ada <strong>{{ $pendingApprovalsCount }}</strong> pengajuan peminjaman barang baru dari karyawan yang menunggu persetujuan Anda.
                </p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('approvals.index') }}" class="btn btn-warning btn-sm text-dark fw-bold px-3 py-2 shadow-sm text-nowrap">
                <i class="bi bi-clipboard-check me-1"></i> Tinjau Pengajuan
            </a>
            <button type="button" class="btn-close ms-2 position-static" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
@endif

<section class="row g-4 stats-grid mb-4" id="inventaris">
    <div class="col-sm-6 col-xl">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Total Barang</p><h3 class="fw-bold mb-0">{{ $totalBarang }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-box-seam fs-5"></i></div>
            </div>
            @if ($totalBarang > 0)
                <small class="text-primary mt-3"><i class="bi bi-boxes"></i> Keseluruhan aset terdata</small>
            @else
                <small class="text-muted mt-3"><i class="bi bi-dash"></i> Belum ada data</small>
            @endif
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Tersedia</p><h3 class="fw-bold mb-0">{{ $barangTersedia }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-check-circle fs-5"></i></div>
            </div>
            @if ($barangTersedia > 0)
                <small class="text-success mt-3"><i class="bi bi-arrow-up"></i> Siap digunakan</small>
            @else
                <small class="text-muted mt-3"><i class="bi bi-dash"></i> Tidak ada barang tersedia</small>
            @endif
        </div>
    </div>
    <div class="col-sm-6 col-xl" id="peminjaman">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Dipinjam</p><h3 class="fw-bold mb-0">{{ $barangDipinjam }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-arrow-left-right fs-5"></i></div>
            </div>
            @if ($barangDipinjam > 0)
                <small class="text-primary mt-3"><i class="bi bi-arrow-left-right"></i> Sedang dipinjam</small>
            @else
                <small class="text-muted mt-3"><i class="bi bi-dash"></i> Tidak ada peminjaman aktif</small>
            @endif
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Perlu Perbaikan</p><h3 class="fw-bold mb-0">{{ $barangRusak }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-tools fs-5"></i></div>
            </div>
            @if ($barangRusak > 0)
                <small class="text-warning mt-3"><i class="bi bi-exclamation-triangle"></i> Butuh perbaikan/servis</small>
            @else
                <small class="text-success mt-3"><i class="bi bi-check-circle"></i> Semua kondisi terpantau</small>
            @endif
        </div>
    </div>
    <div class="col-sm-6 col-xl" id="peminjaman-terlambat">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Peminjaman Terlambat</p><h3 class="fw-bold mb-0">{{ $peminjamanTerlambat }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-exclamation-triangle-fill fs-5"></i></div>
            </div>
            @if ($peminjamanTerlambat > 0)
                <small class="text-danger mt-3"><i class="bi bi-arrow-up"></i> Perlu tindakan langsung</small>
            @else
                <small class="text-success mt-3"><i class="bi bi-check-circle"></i> Tidak ada keterlambatan</small>
            @endif
        </div>
    </div>
</section>

<section class="mb-4">
    <div class="card content-card">
        <div class="card-body p-4">
            <div class="mb-3">
                <h2 class="h5 fw-bold mb-1">Pengembalian Terbaru</h2>
                <p class="text-muted small mb-0">Foto, lokasi penyimpanan, dan waktu barang dikembalikan.</p>
            </div>
            @forelse ($pengembalianTerbaru as $peminjaman)
                <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 border-top py-3">
                    <a href="{{ route('loans.return-photo', $peminjaman->id_pinjam) }}" target="_blank" rel="noopener">
                        <img src="{{ route('loans.return-photo', $peminjaman->id_pinjam) }}"
                            alt="Foto pengembalian {{ $peminjaman->barang->nama_barang ?? 'barang' }}"
                            class="rounded object-fit-cover"
                            style="width: 80px; height: 80px; object-fit: cover;">
                    </a>
                    <div>
                        <div class="fw-semibold">{{ $peminjaman->barang->nama_barang ?? 'Barang tidak ditemukan' }}</div>
                        <small class="text-muted d-block">Dikembalikan oleh {{ $peminjaman->user->name ?? 'Karyawan tidak ditemukan' }}</small>
                        <small class="text-muted d-block">
                            {{ $peminjaman->tgl_kembali ? $peminjaman->tgl_kembali->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '-' }}
                            &middot; {{ $peminjaman->lokasi_pengembalian ?: 'Lokasi tidak tersedia' }}
                        </small>
                    </div>
                </div>
            @empty
                <p class="text-muted border-top pt-3 mb-0">Belum ada pengembalian dengan bukti foto.</p>
            @endforelse
        </div>
    </div>
</section>
