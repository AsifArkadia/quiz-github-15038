<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Obat;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

// Export classes
use App\Exports\DokterExport;
use App\Exports\PasienExport;
use App\Exports\ObatExport;

class ExportController extends Controller
{
    // =========================
    // EXPORT DOKTER
    // =========================

    public function dokterExcel()
    {
        return Excel::download(
            new DokterExport,
            'data-dokter.xlsx'
        );
    }

    public function dokterPdf()
    {
        $dokters = User::where('role', 'dokter')
            ->with('poli')
            ->orderBy('nama')
            ->get();

        $pdf = Pdf::loadView(
            'admin.export.dokter',
            compact('dokters')
        );

        return $pdf->setPaper('a4', 'landscape')
            ->download('data-dokter.pdf');
    }

    // =========================
    // EXPORT PASIEN
    // =========================

    public function pasienExcel()
    {
        return Excel::download(
            new PasienExport,
            'data-pasien.xlsx'
        );
    }

    public function pasienPdf()
    {
        $pasiens = User::where('role', 'pasien')
            ->orderBy('nama')
            ->get();

        $pdf = Pdf::loadView(
            'admin.export.pasien',
            compact('pasiens')
        );

        return $pdf->setPaper('a4', 'landscape')
            ->download('data-pasien.pdf');
    }

    // =========================
    // EXPORT OBAT
    // =========================

    public function obatExcel()
    {
        return Excel::download(
            new ObatExport,
            'data-obat.xlsx'
        );
    }

    public function obatPdf()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        $pdf = Pdf::loadView(
            'admin.export.obat',
            compact('obats')
        );

        return $pdf->setPaper('a4', 'landscape')
            ->download('data-obat.pdf');
    }
}
