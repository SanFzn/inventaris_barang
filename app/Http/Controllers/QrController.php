<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Services\QrCodeService;
use Illuminate\Http\Request;

class QrController extends Controller
{
    protected QrCodeService $qrCodeService;

    public function __construct(QrCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Generate QR code image
     * 
     * @param string $code Kode barang/QR yang akan di-generate
     * @return \Illuminate\Http\Response QR code image
     */
    public function generate(string $code)
    {
        $qrImage = $this->qrCodeService->generateQrImage($code);

        return response($qrImage, 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=31536000');
    }

    public function lookup(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100'],
        ]);

        $barang = Barang::with(['kategori', 'lokasi'])
            ->where('kode_barang', trim($validated['code']))
            ->first();

        if (!$barang) {
            return response()->json(['message' => 'Barang dengan kode QR tersebut tidak ditemukan.'], 404);
        }

        return response()->json([
            'nama_barang' => $barang->nama_barang,
            'kode_barang' => $barang->kode_barang,
            'kategori' => $barang->kategori->nama_kategori ?? 'Tanpa kategori',
            'lokasi' => $barang->lokasi->nama_lokasi ?? 'Tanpa lokasi',
            'status' => $barang->status,
            'tanggal_pembelian' => $barang->tgl_pembelian ? $barang->tgl_pembelian->format('d M Y') : '-',
            'harga' => $barang->harga !== null ? 'Rp ' . number_format($barang->harga, 0, ',', '.') : '-',
            'spesifikasi' => $barang->spesifikasi ?: 'Tidak ada spesifikasi khusus.',
            'gambar' => $barang->image_url,
        ]);
    }
}
