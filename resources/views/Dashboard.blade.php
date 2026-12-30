<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/assets.css') }}">
</head>
<body class="container-fluid" data-page="dashboard">
        @include('partials.navbar')

        <div class="row">
            @include('partials.sidebar')

            <main class="col-md-9 col-lg-10 px-0">
                <div class="p-4 p-lg-5">
                    @if (session('success'))
                        <div id="loginAlert" class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <section class="welcome-panel rounded-3 p-4 p-lg-4 mb-4">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h2 class="fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}.</h2>
                                @if (Auth::user()->isSuperAdmin())
                                    <p class="mb-0 text-white-50">Kelola pengguna, aset, persetujuan, dan seluruh aktivitas inventaris.</p>
                                @elseif (Auth::user()->role === 'admin')
                                    <p class="mb-0 text-white-50">Kelola aset, persetujuan peminjaman, dan aktivitas inventaris harian.</p>
                                @else
                                    <p class="mb-0 text-white-50">Lihat aset tersedia dan pantau pengajuan serta peminjaman Anda.</p>
                                @endif
                            </div>
                        </div>
                    </section>

                    @if (Auth::user()->isAdmin())
                        @include('dashboard.admin')
                    @else
                        @include('dashboard.user')
                    @endif

                    @if (Auth::user()->isAdmin())
                        <section class="dashboard-quick-actions-panel mb-4">
                            <div class="card content-card">
                                <div class="card-body p-4">
                                    <h2 class="h5 fw-bold mb-1">Aksi Cepat</h2>
                                    <p class="small text-muted mb-4">Akses cepat ke fitur utama</p>
                                    <div class="quick-actions">
                                        <a class="quick-action" href="#newAssetModal" data-bs-toggle="modal">
                                            <i class="bi bi-plus-circle"></i>
                                            <span class="small fw-semibold">Tambah Aset</span>
                                        </a>
                                        <a class="quick-action" href="#scanQrModal" data-bs-toggle="modal">
                                            <i class="bi bi-qr-code-scan"></i>
                                            <span class="small fw-semibold">Pindai QR</span>
                                        </a>
                                        <a class="quick-action" href="{{ route('qr.labels') }}">
                                            <i class="bi bi-printer"></i>
                                            <span class="small fw-semibold">Cetak Label QR</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </section>
                    @endif

                    <section class="row g-4" id="laporan">
                        <div class="col-12">
                            <div class="card content-card h-100">
                                <div class="card-body p-4">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                                        <div>
                                            <h2 class="h5 fw-bold mb-1">Aset Terbaru</h2>
                                            <p class="text-muted small mb-0">Pantau aset yang baru ditambahkan.</p>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <form method="GET" action="{{ route('dashboard') }}" class="d-flex align-items-center gap-1 m-0">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                                                    <input type="search" name="q" class="form-control bg-light border-start-0" placeholder="Cari aset..." value="{{ request('q') }}" style="min-width: 160px; max-width: 220px;">
                                                </div>
                                                @if(request()->filled('q'))
                                                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light" title="Reset pencarian"><i class="bi bi-x-lg"></i></a>
                                                @endif
                                            </form>
                                            <a class="btn btn-sm btn-outline-primary text-nowrap" href="{{ route('assets.index') }}">Lihat semua</a>
                                        </div>
                                    </div>

                                    <div class="row g-3 g-lg-4">
                                        @forelse($barangTerbaru as $barang)
                                            <div class="col-12 col-sm-6 col-lg-4">
                                                <div class="card h-100 asset-card border-0 shadow-sm overflow-hidden" style="background: #ffffff; border: 1px solid #edf2f7 !important;">
                                                    {{-- Foto Aset & Status Overlay --}}
                                                    <div class="asset-card-img-wrapper position-relative">
                                                        <img src="{{ $barang->image_url }}" alt="{{ $barang->nama_barang }}" class="asset-card-img" data-fallback-src="{{ asset('images/asset-placeholder.svg') }}" loading="lazy">
                                                        <div class="position-absolute top-0 start-0 w-100 p-2.5 d-flex justify-content-between align-items-center">
                                                            <span class="badge bg-dark bg-opacity-75 text-white font-monospace backdrop-blur px-2 py-1 shadow-sm">
                                                                <i class="bi bi-upc me-1"></i>{{ $barang->kode_barang }}
                                                            </span>
                                                            @if ($barang->status === 'tersedia')
                                                                <span class="badge bg-success shadow-sm px-2 py-1">
                                                                    <i class="bi bi-check-circle-fill me-1"></i>Tersedia
                                                                </span>
                                                            @elseif ($barang->status === 'dipinjam')
                                                                <span class="badge bg-warning text-dark shadow-sm px-2 py-1">
                                                                    <i class="bi bi-clock-fill me-1"></i>Dipinjam
                                                                </span>
                                                            @else
                                                                <span class="badge bg-secondary shadow-sm px-2 py-1">
                                                                    {{ ucfirst($barang->status) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    {{-- Body Info --}}
                                                    <div class="card-body p-3 d-flex flex-column">
                                                        <h3 class="h6 fw-bold text-dark mb-1 text-truncate" title="{{ $barang->nama_barang }}">
                                                            {{ $barang->nama_barang }}
                                                        </h3>

                                                        <div class="d-flex align-items-center gap-2 text-muted small mb-2 flex-wrap" style="font-size: 0.8rem;">
                                                            <span class="d-inline-flex align-items-center gap-1 text-truncate">
                                                                <i class="bi bi-tag text-primary"></i> {{ $barang->kategori->nama_kategori ?? 'Umum' }}
                                                            </span>
                                                            <span>•</span>
                                                            <span class="d-inline-flex align-items-center gap-1 text-truncate">
                                                                <i class="bi bi-geo-alt text-danger"></i> {{ $barang->lokasi->nama_lokasi ?? 'Kantor' }}
                                                            </span>
                                                        </div>

                                                        @if ($barang->spesifikasi)
                                                            <p class="text-muted small mb-3 text-truncate-2" style="font-size: 0.8rem; min-height: 2.4em;" title="{{ $barang->spesifikasi }}">
                                                                {{ $barang->spesifikasi }}
                                                            </p>
                                                        @else
                                                            <p class="text-muted small mb-3 fst-italic" style="font-size: 0.8rem; min-height: 2.4em;">
                                                                Tidak ada spesifikasi khusus.
                                                            </p>
                                                        @endif

                                                        {{-- Actions --}}
                                                        <div class="d-flex align-items-center gap-2 mt-auto pt-2 border-top border-light">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary px-2.5 btn-detail-asset"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#detailAssetModal"
                                                                data-barang-name="{{ $barang->nama_barang }}"
                                                                data-barang-kode="{{ $barang->kode_barang }}"
                                                                data-barang-kategori="{{ $barang->kategori->nama_kategori ?? '-' }}"
                                                                data-barang-lokasi="{{ $barang->lokasi->nama_lokasi ?? '-' }}"
                                                                data-barang-status="{{ $barang->status }}"
                                                                data-barang-tgl="{{ $barang->tgl_pembelian ? $barang->tgl_pembelian->format('d M Y') : '-' }}"
                                                                data-barang-harga="{{ $barang->harga ? 'Rp ' . number_format($barang->harga, 0, ',', '.') : '-' }}"
                                                                data-barang-spec="{{ $barang->spesifikasi }}"
                                                                data-barang-image="{{ $barang->image_url }}"
                                                                data-barang-id="{{ $barang->id_barang }}"
                                                                title="Lihat Detail">
                                                                <i class="bi bi-eye me-1"></i>Detail
                                                            </button>

                                                            @if (Auth::user()->isAdmin())
                                                                <a href="{{ route('qr.labels', ['kode_barang' => $barang->kode_barang]) }}" class="btn btn-sm btn-outline-primary flex-grow-1 text-nowrap">
                                                                    <i class="bi bi-printer me-1"></i>Label QR
                                                                </a>
                                                            @else
                                                                @if ($barang->status === 'tersedia')
                                                                    <button type="button" class="btn btn-sm btn-primary flex-grow-1 text-nowrap btn-borrow-asset"
                                                                        data-barang-id="{{ $barang->id_barang }}">
                                                                        <i class="bi bi-box-arrow-up-right me-1"></i>Pinjam
                                                                    </button>
                                                                @else
                                                                    <button type="button" class="btn btn-sm btn-light text-muted flex-grow-1 text-nowrap" disabled>
                                                                        <i class="bi bi-lock me-1"></i>{{ ucfirst($barang->status) }}
                                                                    </button>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="col-12 text-center py-5 text-muted">
                                                <i class="bi bi-inbox display-5 d-block mb-3"></i>
                                                <p class="mb-0">Belum ada aset yang ditambahkan.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </div>

        @if (Auth::user()->isAdmin())
            <div class="tablet-quick-actions dropup">
                <button class="quick-actions-fab-button" type="button" id="tabletQuickActionsToggle"
                    data-bs-toggle="dropdown" aria-expanded="false" aria-label="Buka aksi cepat" title="Aksi cepat">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="tabletQuickActionsToggle">
                    <a class="dropdown-item" href="#newAssetModal" data-bs-toggle="modal">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Aset
                    </a>
                    <a class="dropdown-item" href="#scanQrModal" data-bs-toggle="modal">
                        <i class="bi bi-qr-code-scan me-2"></i>Pindai QR
                    </a>
                    <a class="dropdown-item" href="{{ route('qr.labels') }}">
                        <i class="bi bi-printer me-2"></i>Cetak Label QR
                    </a>
                </div>
            </div>
        @endif

        <div class="mobile-primary-action">
            @if (Auth::user()->isAdmin())
                <button class="quick-actions-fab-button" type="button" data-bs-toggle="modal"
                    data-bs-target="#newAssetModal" aria-label="Tambah barang" title="Tambah barang">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                </button>
            @else
                <button class="quick-actions-fab-button" type="button" data-bs-toggle="modal"
                    data-bs-target="#borrowAssetModal" aria-label="Pinjam barang" title="Pinjam barang">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                </button>
            @endif
        </div>

    <div class="modal fade" id="borrowAssetModal" tabindex="-1" aria-labelledby="borrowAssetModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="borrowAssetModalLabel"><i class="bi bi-box-arrow-up-right me-2 text-primary"></i>Pinjam Barang</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="POST" action="{{ route('loans.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="borrowAsset" class="form-label">Barang</label>
                            <select id="borrowAsset" name="id_barang" class="form-select" required>
                                <option value="">Pilih barang tersedia</option>
                                @forelse ($barangUntukDipinjam as $barang)
                                    <option value="{{ $barang->id_barang }}">{{ $barang->kode_barang }} - {{ $barang->nama_barang }}</option>
                                @empty
                                    <option value="" disabled>Tidak ada barang tersedia</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="borrowStartDate" class="form-label">Tanggal pinjam</label>
                            <input id="borrowStartDate" name="tgl_pinjam" type="datetime-local" class="form-control" value="{{ old('tgl_pinjam', now()->format('Y-m-d\TH:i')) }}" required>
                            @error('tgl_pinjam')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="borrowReturnDate" class="form-label">Rencana tanggal kembali</label>
                            <input id="borrowReturnDate" name="tgl_kembali" type="datetime-local" class="form-control" value="{{ old('tgl_kembali') }}">
                            @error('tgl_kembali')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="borrowNote" class="form-label">Keterangan</label>
                            <textarea id="borrowNote" name="keterangan" class="form-control loan-note-input" rows="3" placeholder="Jelaskan keperluan peminjaman (minimal 5 kata)" required>{{ old('keterangan') }}</textarea>
                            <div class="form-text d-flex justify-content-between">
                                <span>Jelaskan keperluan peminjaman dengan minimal 5 kata.</span>
                                <span class="word-counter text-danger small fw-semibold">0 / 5 kata</span>
                            </div>
                            @error('keterangan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" {{ $barangUntukDipinjam->isEmpty() ? 'disabled' : '' }}><i class="bi bi-send me-1"></i>Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Detail Barang --}}
    <div class="modal fade" id="detailAssetModal" tabindex="-1" aria-labelledby="detailAssetModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content detail-asset-modal border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="detailAssetModalLabel"><i class="bi bi-info-circle me-2 text-primary"></i>Detail Barang</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 detail-asset-layout">
                        <div class="col-md-5">
                            <div class="detail-asset-image-frame">
                                <img id="detailAssetImage" src="" alt="Foto Barang" class="detail-asset-image">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="detail-asset-heading">
                                <span id="detailAssetStatus" class="badge bg-success px-2 py-1"></span>
                                <h3 id="detailAssetName" class="h4 fw-bold mb-2"></h3>
                                <p id="detailAssetCode" class="text-muted mb-3 font-monospace small"></p>
                            </div>
                            <div class="detail-asset-meta">
                                <div class="detail-asset-meta-item">
                                    <i class="bi bi-tag text-primary"></i>
                                    <div><span class="detail-asset-meta-label">Kategori</span><span id="detailAssetCategory" class="detail-asset-meta-value"></span></div>
                                </div>
                                <div class="detail-asset-meta-item">
                                    <i class="bi bi-geo-alt text-danger"></i>
                                    <div><span class="detail-asset-meta-label">Lokasi</span><span id="detailAssetLocation" class="detail-asset-meta-value"></span></div>
                                </div>
                                <div class="detail-asset-meta-item">
                                    <i class="bi bi-calendar3 text-success"></i>
                                    <div><span class="detail-asset-meta-label">Tanggal pembelian</span><span id="detailAssetTanggal" class="detail-asset-meta-value"></span></div>
                                </div>
                                <div class="detail-asset-meta-item">
                                    <i class="bi bi-cash-coin text-warning"></i>
                                    <div><span class="detail-asset-meta-label">Harga</span><span id="detailAssetPrice" class="detail-asset-meta-value"></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="detail-asset-specification">
                                <h4 class="detail-asset-specification-title"><i class="bi bi-card-text me-2"></i>Spesifikasi</h4>
                                <p id="detailAssetSpec" class="mb-0 text-secondary"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    @if (!Auth::user()->isAdmin())
                        <button type="button" class="btn btn-primary d-none" id="detailModalBorrowBtn">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Pinjam Barang Ini
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Pengembalian --}}
    <div class="modal fade" id="confirmReturnModal" tabindex="-1" aria-labelledby="confirmReturnModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="confirmReturnModalLabel"><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Pengembalian Barang</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="confirmReturnForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Lengkapi bukti pengembalian <strong id="confirmReturnItemName"></strong>.</p>
                        <div class="mb-3">
                            <label for="returnLocation" class="form-label">Lokasi penyimpanan barang</label>
                            <textarea id="returnLocation" name="lokasi_pengembalian" class="form-control" rows="3" maxlength="1000" required>{{ old('lokasi_pengembalian') }}</textarea>
                            @error('lokasi_pengembalian')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="returnPhoto" class="form-label">Foto barang</label>
                            <input id="returnPhoto" name="foto_pengembalian" type="file" class="form-control" accept="image/jpeg,image/png,image/webp" capture="environment" required>
                            <div class="form-text">JPG, PNG, atau WebP; maksimal 2 MB. Waktu pengembalian dicatat otomatis dalam WIB.</div>
                            @error('foto_pengembalian')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Kirim Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="scanQrModal" tabindex="-1" aria-labelledby="scanQrModalLabel" aria-hidden="true" data-lookup-url="{{ route('qr.lookup') }}">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="scanQrModalLabel"><i class="bi bi-qr-code-scan me-2 text-primary"></i>Pindai dan Lacak QR</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <div id="dashboard-qr-reader"></div>
                    <div id="dashboard-scan-status" class="alert alert-secondary d-none mt-3" role="status"></div>
                    <section id="dashboard-scan-result" class="d-none mt-3 text-start" aria-live="polite" aria-label="Detail barang hasil pemindaian">
                        <div class="border rounded-3 bg-white p-3 shadow-sm">
                            <div class="d-flex align-items-start gap-3">
                                <img id="dashboard-scan-image" class="dashboard-scan-image" alt="">
                                <div class="dashboard-scan-asset-heading">
                                    <span id="dashboard-scan-asset-status" class="badge mb-2"></span>
                                    <h3 id="dashboard-scan-name" class="h6 fw-bold mb-1"></h3>
                                    <p id="dashboard-scan-code" class="small text-muted mb-0"></p>
                                </div>
                            </div>
                            <div class="dashboard-scan-meta mt-3">
                                <div class="dashboard-scan-meta-item">
                                    <span class="dashboard-scan-meta-label">Kategori</span>
                                    <span id="dashboard-scan-category" class="dashboard-scan-meta-value"></span>
                                </div>
                                <div class="dashboard-scan-meta-item">
                                    <span class="dashboard-scan-meta-label">Lokasi</span>
                                    <span id="dashboard-scan-location" class="dashboard-scan-meta-value"></span>
                                </div>
                                <div class="dashboard-scan-meta-item">
                                    <span class="dashboard-scan-meta-label">Tanggal pembelian</span>
                                    <span id="dashboard-scan-date" class="dashboard-scan-meta-value"></span>
                                </div>
                                <div class="dashboard-scan-meta-item">
                                    <span class="dashboard-scan-meta-label">Harga</span>
                                    <span id="dashboard-scan-price" class="dashboard-scan-meta-value"></span>
                                </div>
                            </div>
                            <div class="dashboard-scan-specification mt-3">
                                <span class="dashboard-scan-meta-label">Spesifikasi</span>
                                <p id="dashboard-scan-specification" class="dashboard-scan-meta-value mb-0"></p>
                            </div>
                        </div>
                    </section>
                    <input type="file" id="dashboard-photo-input" accept="image/*" capture="environment" class="d-none">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" id="dashboard-photo-button"><i class="bi bi-image me-1"></i>Foto</button>
                    <button type="button" class="btn btn-primary" id="dashboard-camera-button"><i class="bi bi-camera me-1"></i>Buka Kamera</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="newAssetModal" tabindex="-1" aria-labelledby="newAssetModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="newAssetModalLabel"><i class="bi bi-box-seam me-2 text-primary"></i>Tambah Aset Baru</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="kode_barang" class="form-label">Kode aset</label>
                                <input id="kode_barang" name="kode_barang" class="form-control" value="{{ old('kode_barang') }}" readonly required>
                                <div class="form-text">
                                    Kode dibuat otomatis dari nama aset.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="nama_barang" class="form-label">Nama aset</label>
                                <input id="nama_barang" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="assetCategory" class="form-label">Kategori</label>
                                <select class="form-select" id="assetCategory" name="id_kategori" required>
                                    <option value="">Pilih kategori</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id_kategori }}">{{ $kategori->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="assetLocation" class="form-label">Lokasi</label>
                                <select class="form-select" id="assetLocation" name="id_lokasi" required>
                                    <option value="">Pilih lokasi</option>
                                    @foreach ($lokasis as $lokasi)
                                        <option value="{{ $lokasi->id_lokasi }}">{{ $lokasi->nama_lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tgl_pembelian" class="form-label">Tanggal pembelian</label>
                                <input id="tgl_pembelian" name="tgl_pembelian" type="date" class="form-control" value="{{ old('tgl_pembelian') }}" required>
                            </div>
                            <div class="col-12">
                                <label for="dashboardAssetImage" class="form-label">Foto aset</label>
                                <input id="dashboardAssetImage" name="gambar" type="file" class="form-control @error('gambar') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB.</div>
                                @error('gambar')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="harga" class="form-label">Harga</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input id="harga" type="text" class="form-control harga-input" value="{{ old('harga') ? number_format(old('harga'), 0, ',', '.') : '' }}" placeholder="Masukkan harga" required>
                                    <input type="hidden" name="harga" class="harga-raw-input" value="{{ old('harga', 0) }}">
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="assetDescription" class="form-label fw-semibold">Deskripsi / Spesifikasi <span class="text-danger">*</span></label>
                            <textarea class="form-control asset-desc-input" id="assetDescription" name="spesifikasi" rows="4" placeholder="Tuliskan deskripsi barang minimal 5 kata..." required></textarea>
                            <div class="form-text d-flex justify-content-between align-items-center mt-1">
                                <span class="text-muted small">Deskripsi barang minimal 5 kata.</span>
                                <span class="word-counter text-danger small fw-semibold">0 / 5 kata</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Aset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>
    <script src="{{ asset('js/assets.js') }}"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>

</body>
</html>