
<x-layouts.app title="Profile">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Profile Saya
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Informasi akun dan pengaturan keamanan.
        </p>
    </div>

    {{-- INFORMASI PENGGUNA --}}
    <div class="card bg-base-100 shadow-sm border border-slate-200 mb-6">
        <div class="card-body">

            <h2 class="text-lg font-bold text-slate-800 mb-4">
                Informasi Akun
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-sm text-slate-500">Nama</p>
                    <p class="font-semibold text-slate-800">
                        {{ auth()->user()->nama }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Email</p>
                    <p class="font-semibold text-slate-800">
                        {{ auth()->user()->email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Role</p>
                    <span class="badge badge-primary">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

            </div>

        </div>
    </div>

    {{-- FORM GANTI PASSWORD --}}
    <div class="card bg-base-100 shadow-sm border border-slate-200">
        <div class="card-body">

            <h2 class="text-lg font-bold text-slate-800">
                Ganti Password
            </h2>

            <p class="text-sm text-slate-500 mb-4">
                Masukkan password lama dan password baru Anda.
            </p>

            <form action="{{ route('profile.password.update') }}"
                method="POST">

                @csrf
                @method('PUT')

                {{-- PASSWORD LAMA --}}
                <div class="mb-5">

                    <label class="block text-sm font-semibold mb-2">
                        Password Lama
                    </label>

                    <input
                        type="password"
                        name="current_password"
                        class="input input-bordered w-full @error('current_password') input-error @enderror"
                        placeholder="Masukkan password lama"
                        autocomplete="current-password"
                    >

                    @error('current_password')
                        <p class="text-sm text-red-500 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- PASSWORD BARU --}}
                <div class="mb-5">

                    <label class="block text-sm font-semibold mb-2">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="input input-bordered w-full @error('password') input-error @enderror"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
                    >

                    @error('password')
                        <p class="text-sm text-red-500 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- KONFIRMASI PASSWORD BARU --}}
                <div class="mb-6">

                    <label class="block text-sm font-semibold mb-2">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="input input-bordered w-full"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                    >

                </div>

                {{-- TOMBOL SIMPAN --}}
                <div class="flex justify-end">

                    <button type="submit"
                        class="px-6 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl font-semibold text-sm transition">

                        <i class="fas fa-lock mr-2"></i>
                        Simpan Password

                    </button>

                </div>

            </form>

        </div>
    </div>

</x-layouts.app>
