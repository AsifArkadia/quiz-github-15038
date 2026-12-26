
<x-layouts.app title="Riwayat Pendaftaran Poli">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Daftar seluruh pendaftaran poli Anda.
        </p>
    </div>

    <div class="card bg-base-100 shadow-sm border border-slate-200">
        <div class="card-body">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    <thead>
                        <tr class="bg-slate-100 text-slate-700">
                            <th>No</th>
                            <th>Nama Poli</th>
                            <th>Nama Dokter</th>
                            <th>Tanggal Jadwal</th>
                            <th>No. Antrean</th>
                            <th>Status Pemeriksaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($riwayat as $item)
                            @php
                                $periksa = $item->periksas->first();
                                $jadwal = $item->jadwalPeriksa;
                                $dokter = $jadwal?->dokter;
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $dokter?->poli?->nama_poli ?? '-' }}
                                </td>

                                <td>
                                    {{ $dokter?->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $jadwal?->hari ?? '-' }}
                                    <br>
                                    <span class="text-xs text-slate-500">
                                        {{ $jadwal?->jam_mulai }} -
                                        {{ $jadwal?->jam_selesai }}
                                    </span>
                                </td>

                                <td>
                                    <span class="font-bold">
                                        {{ $item->no_antrian }}
                                    </span>
                                </td>

                                <td>
                                    @if ($periksa)
                                        <span class="badge badge-success text-white">
                                            Sudah Diperiksa
                                        </span>
                                    @else
                                        <span class="badge badge-warning">
                                            Belum Diperiksa
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($periksa)
                                        <a href="{{ route('pasien.riwayat.show', $item->id) }}"
                                            class="btn btn-sm bg-blue-600 hover:bg-blue-700 text-white border-none">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-sm">
                                            Belum tersedia
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-8 text-slate-500">
                                    Anda belum memiliki riwayat pendaftaran poli.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-layouts.app>
