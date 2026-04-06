<x-layout.app title="Daftar — PustakaDigital">
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-indigo-50 to-sky-50 px-4 py-12">

        <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-400/10 rounded-full blur-3xl pointer-events-none -z-0">
        </div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-blue-400/10 rounded-full blur-3xl pointer-events-none -z-0">
        </div>

        <div class="relative z-10 w-full max-w-lg">

            {{-- Logo --}}
            <div class="text-center mb-8">
                <a href="/" class="inline-flex items-center gap-2.5 no-underline mb-3">
                    <div
                        class="w-10 h-10 gradient-brand rounded-xl flex items-center justify-center shadow-lg shadow-indigo-300/30">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold text-slate-900 tracking-tight">A'<span
                            class="text-blue-500">Library</span></span>
                </a>
                <p class="text-sm text-slate-500">Buat akun anggota baru</p>
            </div>

            {{-- Card --}}
            <div
                class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-2xl shadow-slate-200/60 border border-white">

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 mb-5">
                        <ul class="text-sm text-red-600 list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="register-form">
                    @csrf

                    {{-- Row: Nama + Kelas --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="reg-nama"
                                class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                            <input id="reg-nama" type="text" name="nama" value="{{ old('nama') }}" required
                                placeholder="John Doe"
                                class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                                          focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
                        </div>
                        <div>
                            <label for="reg-kelas"
                                class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Kelas</label>
                            <input id="reg-kelas" type="text" name="kelas" value="{{ old('kelas') }}" required
                                placeholder="XII RPL 1"
                                class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                                          focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
                        </div>
                    </div>

                    {{-- Username --}}
                    <div class="mb-4">
                        <label for="reg-username"
                            class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Username</label>
                        <input id="reg-username" type="text" name="username" value="{{ old('username') }}" required
                            placeholder="john_doe"
                            class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="reg-email" class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Alamat
                            Email</label>
                        <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required
                            placeholder="john@email.com"
                            class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
                    </div>

                    {{-- No Telepon --}}
                    <div class="mb-4">
                        <label for="reg-telp" class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Nomor
                            Telepon</label>
                        <input id="reg-telp" type="tel" name="no_telepon" value="{{ old('no_telepon') }}" required
                            placeholder="08xxxxxxxxxx"
                            class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
                    </div>

                    {{-- Row: Password + Konfirmasi --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="reg-password"
                                class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Password</label>
                            <input id="reg-password" type="password" name="password" required
                                placeholder="Min. 6 karakter"
                                class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                                          focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
                        </div>
                        <div>
                            <label for="reg-password-confirm"
                                class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Konfirmasi
                                Password</label>
                            <input id="reg-password-confirm" type="password" name="password_confirmation" required
                                placeholder="Ulangi password"
                                class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                                          focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
                        </div>
                    </div>

                    <button type="submit" id="register-submit"
                        class="w-full py-3 gradient-brand text-white font-bold text-[0.9375rem] rounded-xl border-0 cursor-pointer
                                   shadow-lg shadow-indigo-400/30 hover:shadow-indigo-500/40 hover:-translate-y-0.5 transition-all duration-200">
                        Buat Akun
                    </button>
                </form>

                <p class="text-center mt-5 text-[0.8125rem] text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                        class="text-indigo-600 font-semibold hover:text-indigo-700 transition-colors">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</x-layout.app>