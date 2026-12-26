<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $riwayat = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat'
        ])
        ->where('id_pasien', Auth::id())
        ->latest()
        ->get();

        return view('pasien.riwayat.index', compact('riwayat'));
    }

    public function show($id)
    {
        // Ambil pendaftaran milik pasien yang sedang login
        $pendaftaran = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat'
        ])
        ->where('id_pasien', Auth::id())
        ->findOrFail($id);

        // Ambil data pemeriksaan terbaru
        $periksa = $pendaftaran->periksas
            ->sortByDesc('tgl_periksa')
            ->first();

        // Halaman detail hanya dapat dibuka jika sudah diperiksa
        abort_if(!$periksa, 404);

        return view('pasien.riwayat.detail', compact(
            'pendaftaran',
            'periksa'
        ));
    }
}