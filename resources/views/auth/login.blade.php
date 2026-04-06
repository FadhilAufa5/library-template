<x-layout.app title="Masuk — PustakaDigital">
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-indigo-50 to-sky-50 px-4 py-12">

        {{-- Decorative blobs --}}
        <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-400/10 rounded-full blur-3xl pointer-events-none -z-0">
        </div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-blue-400/10 rounded-full blur-3xl pointer-events-none -z-0">
        </div>

        <div class="relative z-10 w-full max-w-md">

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
                <p class="text-sm text-slate-500">Masuk ke akun anggota kamu</p>
            </div>

            {{-- Card --}}
            <div
                class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-2xl shadow-slate-200/60 border border-white">

                {{-- Error --}}
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 mb-5 text-sm text-red-600">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="login-form">
                    @csrf

                    {{-- Username --}}
                    <div class="mb-4">
                        <label for="login-username"
                            class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Username</label>
                        <input id="login-username" type="text" name="username" value="{{ old('username') }}" required
                            autofocus placeholder="Masukkan username kamu"
                            class="w-full px-4 py-3 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none font-sans
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all duration-150 bg-slate-50 focus:bg-white">
                    </div>

                    {{-- Password --}}
                    <div class="mb-6">
                        <label for="login-password"
                            class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">Password</label>
                        <input id="login-password" type="password" name="password" required placeholder="••••••••"
                            class="w-full px-4 py-3 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none font-sans
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all duration-150 bg-slate-50 focus:bg-white">
                    </div>

                    <button type="submit" id="login-submit"
                        class="w-full py-3 gradient-brand text-white font-bold text-[0.9375rem] rounded-xl border-0 cursor-pointer
                                   shadow-lg shadow-indigo-400/30 hover:shadow-indigo-500/40 hover:-translate-y-0.5 transition-all duration-200">
                        Masuk
                    </button>
                </form>

                <p class="text-center mt-5 text-[0.8125rem] text-slate-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                        class="text-indigo-600 font-semibold hover:text-indigo-700 transition-colors">Daftar
                        sekarang</a>
                </p>
            </div>
        </div>
    </div>
</x-layout.app>