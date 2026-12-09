<section class="row g-4 stats-grid-4 mb-4" id="inventaris">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Aset Aktif Saya</p><h3 class="fw-bold mb-0">{{ $userAktif }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-box-seam fs-5"></i></div>
            </div>
            @if ($userAktif > 0)
                <small class="text-success mt-3"><i class="bi bi-arrow-up"></i> Sedang digunakan</small>
            @else
                <small class="text-muted mt-3"><i class="bi bi-dash"></i> Belum ada aset dipinjam</small>
            @endif
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Menunggu Admin</p><h3 class="fw-bold mb-0">{{ $userMenunggu }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-hourglass-split fs-5"></i></div>
            </div>
            @if ($userMenunggu > 0)
                <small class="text-warning mt-3"><i class="bi bi-clock"></i> Menunggu persetujuan</small>
            @else
                <small class="text-muted mt-3"><i class="bi bi-dash"></i> Tidak ada pengajuan</small>
            @endif
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Status Terlambat</p><h3 class="fw-bold mb-0">{{ $userTerlambat }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-exclamation-triangle-fill fs-5"></i></div>
            </div>
            @if ($userTerlambat > 0)
                <small class="text-danger mt-3"><i class="bi bi-arrow-up"></i> Perlu segera dikembalikan</small>
            @else
                <small class="text-success mt-3"><i class="bi bi-check-circle"></i> Tidak ada keterlambatan</small>
            @endif
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100 p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-2">Riwayat Selesai</p><h3 class="fw-bold mb-0">{{ $userSelesai }}</h3></div>
                <div class="stat-icon rounded-3 d-flex align-items-center justify-content-center"><i class="bi bi-check-circle fs-5"></i></div>
            </div>
            @if ($userSelesai > 0)
                <small class="text-primary mt-3"><i class="bi bi-check2"></i> Total dikembalikan</small>
            @else
                <small class="text-muted mt-3"><i class="bi bi-dash"></i> Belum ada riwayat</small>
            @endif
        </div>
    </div>
</section>

<section class="mb-4" id="peminjaman-saya">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Peminjaman Saya</h2>
            <p class="text-muted small mb-0">Tandai barang setelah diserahkan kembali.</p>
        </div>
    </div>
    <div class="card content-card">
        <div class="card-body p-0">
            @forelse ($peminjamanAktif as $peminjaman)
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom p-3 p-md-4">
                    <div>
                        <div class="fw-semibold">{{ $peminjaman->barang->nama_barang ?? 'Barang tidak ditemukan' }}</div>
                        <small class="text-muted">
                            {{ $peminjaman->barang->kode_barang ?? '-' }}
                            @if ($peminjaman->tgl_kembali)
                                · Rencana kembali {{ $peminjaman->tgl_kembali->format('d M Y, H:i') }}
                            @endif
                        </small>
                    </div>
                    <form method="POST" action="{{ route('loans.return', $peminjaman->id_pinjam) }}" id="returnForm-{{ $peminjaman->id_pinjam }}">
                        @csrf
                        <button type="button" class="btn btn-sm btn-outline-success text-nowrap btn-confirm-return"
                            data-form-id="returnForm-{{ $peminjaman->id_pinjam }}"
                            data-barang-name="{{ $peminjaman->barang->nama_barang ?? 'Barang' }}">
                            <i class="bi bi-box-arrow-in-down me-1"></i>Tandai Dikembalikan
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-4 text-muted">Tidak ada barang yang sedang Anda pinjam.</div>
            @endforelse
        </div>
    </div>
</section>
