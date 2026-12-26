
<x-layouts.app title="Detail Pemeriksaan">

    <div class="mb-6">
        <a href="{{ route('pasien.riwayat.index') }}"
            class="btn btn-sm btn-ghost mb-3">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <h1 class="text-2xl font-bold text-slate-800">
            Detail Pemeriksaan
        </h1>
        <p class="text-sm text-slate-500">
            Informasi hasil pemeriksaan pasien.
        </p>
    </div>

    {{-- Informasi Pendaftaran --}}
    <div class="card bg-base-100 shadow-sm border border-slate-200 mb-5">
        <div class="card-body">

            <h2 class="text-lg font-bold mb-4">
                Informasi Pendaftaran
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <p class="text-sm text-slate-500">Nama Poli</p>
                    <p class="font-semibold">
                        {{ $pendaftaran->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Nama Dokter</p>
                    <p class="font-semibold">
                        {{ $pendaftaran->jadwalPeriksa?->dokter?->nama ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Nomor Antrean</p>
                    <p class="font-semibold">
                        {{ $pendaftaran->no_antrian }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Hari Jadwal</p>
                    <p class="font-semibold">
                        {{ $pendaftaran->jadwalPeriksa?->hari ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Tanggal Pemeriksaan</p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d-m-Y H:i') }}
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- Catatan Dokter --}}
    <div class="card bg-base-100 shadow-sm border border-slate-200 mb-5">
        <div class="card-body">

            <h2 class="text-lg font-bold mb-3">
                Catatan Dokter
            </h2>

            <div class="bg-slate-50 p-4 rounded-lg">
                {{ $periksa->catatan ?: 'Tidak ada catatan dokter.' }}
            </div>

        </div>
    </div>

    {{-- Daftar Obat --}}
    <div class="card bg-base-100 shadow-sm border border-slate-200 mb-5">
        <div class="card-body">

            <h2 class="text-lg font-bold mb-4">
                Daftar Obat
            </h2>

            <div class="overflow-x-auto">
                <table class="table w-full">

                    <thead>
                        <tr class="bg-slate-100">
                            <th>No</th>
                            <th>Nama Obat</th>
                            <th>Kemasan</th>
                            <th>Harga</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($periksa->detailPeriksas as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $detail->obat?->nama_obat ?? '-' }}
                                </td>

                                <td>
                                    {{ $detail->obat?->kemasan ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-slate-500">
                                    Tidak ada obat yang diberikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- Total Biaya --}}
    <div class="card bg-base-100 shadow-sm border border-slate-200">
        <div class="card-body">

            <h2 class="text-lg font-bold">
                Total Biaya Pemeriksaan
            </h2>

            <p class="text-3xl font-bold text-blue-600">
                Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
            </p>

        </div>
    </div>

</x-layouts.app>
