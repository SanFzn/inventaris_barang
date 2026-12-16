<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ Auth::user()->isAdmin() ? 'Kelola Aset' : 'Daftar Aset' }} | Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/assets.css') }}">
</head>
<body class="container-fluid" data-user-role="{{ Auth::user()->role }}">
    @include('partials.navbar')

    <div class="row">
        @include('partials.sidebar')

        <main class="col-md-9 col-lg-10 px-0">
            <div class="p-4 p-lg-5">
                @include('assets.partials.header')
                @include('assets.partials.flash-messages')
                @include('assets.partials.card')
            </div>
        </main>
    </div>

    @if (Auth::user()->isAdmin())
        @include('assets.partials.create-modal')
        @include('assets.partials.edit-modals')
        @include('assets.partials.delete-modal')
    @else
        <div class="modal fade" id="detailAssetModal" tabindex="-1" aria-labelledby="detailAssetModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content detail-asset-modal border-0 shadow">
                    <div class="modal-header">
                        <h2 class="modal-title h5 fw-bold" id="detailAssetModalLabel"><i class="bi bi-info-circle me-2 text-info"></i>Detail Barang</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 detail-asset-layout">
                            <div class="col-md-5">
                                <div class="detail-asset-image-frame">
                                    <img id="detailAssetImage" src="" alt="QR Barang" class="detail-asset-image detail-asset-image--qr">
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="detail-asset-heading">
                                    <span id="detailAssetStatus" class="badge bg-success px-2 py-1"></span>
                                    <h3 id="detailAssetName" class="h4 fw-bold mb-2"></h3>
                                    <p id="detailAssetCode" class="text-muted mb-3"></p>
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
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Pinjam Barang untuk Karyawan --}}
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
                                <label class="form-label">Barang</label>
                                <input type="text" id="borrowAssetName" class="form-control bg-light" readonly>
                                <input type="hidden" name="id_barang" id="borrowAssetId">
                            </div>
                            <div class="mb-3">
                                <label for="borrowStartDate" class="form-label">Tanggal pinjam</label>
                                <input id="borrowStartDate" name="tgl_pinjam" type="datetime-local" class="form-control" value="{{ old('tgl_pinjam', now()->format('Y-m-d\TH:i')) }}" required>
                                @error('tgl_pinjam')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="borrowReturnDate" class="form-label">Rencana tanggal kembali</label>
                                <input id="borrowReturnDate" name="tgl_kembali" type="datetime-local" class="form-control" value="{{ old('tgl_kembali') }}" required>
                                @error('tgl_kembali')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div>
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
                            <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Kirim Pengajuan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>
    <script src="{{ asset('js/assets.js') }}"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>
