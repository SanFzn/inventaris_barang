<div class="modal fade" id="addAssetModal" tabindex="-1" aria-labelledby="addAssetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h2 class="modal-title h5" id="addAssetModalLabel"><i class="bi bi-box-seam me-2 text-primary"></i>Tambah Aset</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <form method="POST" action="{{ route('assets.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-body"><div class="row g-3">
                <div class="col-md-6"><label for="kode_barang" class="form-label">Kode aset</label><input id="kode_barang" name="kode_barang" class="form-control" value="{{ old('kode_barang') }}" readonly required><div class="form-text">Kode dibuat otomatis dari nama aset.</div></div>
                <div class="col-md-6"><label for="nama_barang" class="form-label">Nama aset</label><input id="nama_barang" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" required></div>
                <div class="col-md-6"><label for="id_kategori" class="form-label">Kategori</label><select id="id_kategori" name="id_kategori" class="form-select" required><option value="">Pilih kategori</option>@foreach ($kategoris as $kategori)<option value="{{ $kategori->id_kategori }}" {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>@endforeach</select></div>
                <div class="col-md-6"><label for="id_lokasi" class="form-label">Lokasi</label><select id="id_lokasi" name="id_lokasi" class="form-select" required><option value="">Pilih lokasi</option>@foreach ($lokasis as $lokasi)<option value="{{ $lokasi->id_lokasi }}" {{ old('id_lokasi') == $lokasi->id_lokasi ? 'selected' : '' }}>{{ $lokasi->nama_lokasi }}</option>@endforeach</select></div>
                <div class="col-md-6"><label for="tgl_pembelian" class="form-label">Tanggal pembelian</label><input id="tgl_pembelian" name="tgl_pembelian" type="date" class="form-control" value="{{ old('tgl_pembelian') }}" required></div>
                <div class="col-12"><label for="gambar" class="form-label">Foto aset</label><input id="gambar" name="gambar" type="file" class="form-control @error('gambar') is-invalid @enderror" accept="image/jpeg,image/png,image/webp"><div class="form-text">Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB.</div>@error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6">
                    <label for="harga" class="form-label">Harga</label>
                    <div class="input-group">
                        <small class="input-group-text">Rp</small>
                        <input id="harga" type="text" class="form-control harga-input" value="{{ old('harga') ? 'Rp ' . number_format(old('harga'), 0, ',', '.') : '' }}" placeholder="Masukkan harga" required>
                        <input type="hidden" name="harga" class="harga-raw-input" value="{{ old('harga', 0) }}">
                    </div>
                </div>
                <div class="col-12">
                    <label for="spesifikasi" class="form-label fw-semibold">Deskripsi / Spesifikasi <span class="text-danger">*</span></label>
                    <textarea id="spesifikasi" name="spesifikasi" class="form-control asset-desc-input @error('spesifikasi') is-invalid @enderror" rows="4" placeholder="Tuliskan deskripsi barang minimal 5 kata..." required>{{ old('spesifikasi') }}</textarea>
                    <div class="form-text d-flex justify-content-between align-items-center mt-1">
                        <span class="text-muted small">Deskripsi barang minimal 5 kata.</span>
                        <span class="word-counter text-danger small fw-semibold">0 / 5 kata</span>
                    </div>
                    @error('spesifikasi')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div></div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Aset</button></div>
        </form>
    </div></div>
</div>