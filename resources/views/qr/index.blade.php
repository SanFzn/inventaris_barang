<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pindai QR | Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/qr.css') }}">
</head>
<body class="container-fluid" data-lookup-url="{{ route('qr.lookup') }}">
    @include('partials.navbar')

    <div class="row">
        @include('partials.sidebar')

        <main class="col-md-9 col-lg-10 px-0">
            <div class="p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Pindai dan Lacak QR</h1>
                        <p class="text-muted mb-0">Gunakan kamera untuk menemukan detail aset.</p>
                    </div>
                </div>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div id="qr-reader" class="mb-3"></div>
                        <div id="scan-status" class="alert alert-secondary d-none" role="status"></div>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button type="button" class="btn btn-primary" id="start-camera">
                                <i class="bi bi-camera me-1"></i>Buka Kamera
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="scan-photo">
                                <i class="bi bi-image me-1"></i>Pilih Foto
                            </button>
                            <input type="file" id="photo-input" accept="image/*" capture="environment" class="d-none">
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="modal fade" id="scanResultModal" tabindex="-1" aria-labelledby="scanResultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content detail-asset-modal border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="scanResultModalLabel"><i class="bi bi-info-circle me-2 text-primary"></i>Detail Barang</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 detail-asset-layout">
                        <div class="col-md-5">
                            <div class="detail-asset-image-frame">
                                <img id="scanAssetImage" src="" alt="" class="detail-asset-image">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="detail-asset-heading">
                                <span id="scanAssetStatus" class="badge px-2 py-1"></span>
                                <h3 id="scanAssetName" class="h4 fw-bold mb-2"></h3>
                                <p id="scanAssetCode" class="text-muted mb-3 font-monospace small"></p>
                            </div>
                            <div class="detail-asset-meta">
                                <div class="detail-asset-meta-item">
                                    <i class="bi bi-tag text-primary"></i>
                                    <div><span class="detail-asset-meta-label">Kategori</span><span id="scanAssetCategory" class="detail-asset-meta-value"></span></div>
                                </div>
                                <div class="detail-asset-meta-item">
                                    <i class="bi bi-geo-alt text-danger"></i>
                                    <div><span class="detail-asset-meta-label">Lokasi</span><span id="scanAssetLocation" class="detail-asset-meta-value"></span></div>
                                </div>
                                <div class="detail-asset-meta-item">
                                    <i class="bi bi-calendar3 text-success"></i>
                                    <div><span class="detail-asset-meta-label">Tanggal pembelian</span><span id="scanAssetDate" class="detail-asset-meta-value"></span></div>
                                </div>
                                <div class="detail-asset-meta-item">
                                    <i class="bi bi-cash-coin text-warning"></i>
                                    <div><span class="detail-asset-meta-label">Harga</span><span id="scanAssetPrice" class="detail-asset-meta-value"></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="detail-asset-specification">
                                <h4 class="detail-asset-specification-title"><i class="bi bi-card-text me-2"></i>Spesifikasi</h4>
                                <p id="scanAssetSpecification" class="mb-0 text-secondary"></p>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>
    <script src="{{ asset('js/qr-scan.js') }}"></script>
</body>
</html>
