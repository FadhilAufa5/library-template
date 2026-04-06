<x-layout.dashboard title="Beranda">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">📚</div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight leading-none">{{ $stats['aktif'] }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">Sedang Dipinjam</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">✅</div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight leading-none">{{ $stats['dikembalikan'] }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">Sudah Dikembalikan</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">❤️</div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900 tracking-tight leading-none">{{ $stats['favorit'] }}</div>
                <div class="text-xs text-slate-500 font-medium mt-1">Buku Favorit</div>
            </div>
        </div>

    </div>

    {{-- Pinjaman Aktif --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-900">📖 Pinjaman Aktif</h2>
            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg text-xs font-semibold text-white gradient-brand hover:opacity-90 hover:-translate-y-px transition-all" id="btn-pinjam-baru">
                + Pinjam Buku
            </a>
        </div>

        @if($pinjamAktif->isEmpty())
            <div class="text-center py-10 px-6 text-slate-400">
                <div class="text-4xl mb-2">📭</div>
                <p class="text-sm">Tidak ada pinjaman aktif. <a href="{{ route('catalog') }}" class="text-indigo-500 font-semibold hover:text-indigo-600">Pinjam buku sekarang</a></p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <thead>
                        <tr class="border-b-2 border-slate-100">
                            <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">ID</th>
                            <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">Judul Buku</th>
                            <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">Tgl Pinjam</th>
                            <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">Tgl Kembali</th>
                            <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">Status</th>
                            <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pinjamAktif as $p)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/60 transition-colors" id="borrow-row-{{ $p->id }}">
                                <td class="px-6 py-3.5 text-slate-400 font-semibold text-xs">#{{ $p->book_id }}</td>
                                <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $p->book->judul }}</td>
                                <td class="px-6 py-3.5 text-slate-500">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                                <td class="px-6 py-3.5 text-slate-500">{{ $p->tanggal_kembali->format('d M Y') }}</td>
                                <td class="px-6 py-3.5">
                                    @if($p->status === 'terlambat')
                                        <span class="inline-block bg-red-50 text-red-500 text-[0.7rem] font-semibold px-2.5 py-0.5 rounded-full">Terlambat</span>
                                    @else
                                        <span class="inline-block bg-blue-50 text-blue-500 text-[0.7rem] font-semibold px-2.5 py-0.5 rounded-full">Dipinjam</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5">
                                    <form method="POST" action="{{ route('return', $p->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('Kembalikan buku ini?')"
                                                class="px-3 py-1.5 bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-lg text-xs font-semibold hover:bg-emerald-100 transition-colors cursor-pointer">
                                            Kembalikan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Riwayat --}}
    @if($riwayat->isNotEmpty())
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-900">🗂️ Riwayat Peminjaman</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-100">
                        <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">Judul</th>
                        <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">Dikembalikan</th>
                        <th class="text-left px-6 py-3 text-[0.72rem] uppercase tracking-wider text-slate-400 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $r)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $r->book->judul }}</td>
                            <td class="px-6 py-3.5 text-slate-500">{{ $r->dikembalikan_pada?->format('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-3.5">
                                @if($r->dikembalikan_pada && $r->dikembalikan_pada->gt($r->tanggal_kembali))
                                    <span class="inline-block bg-amber-50 text-amber-600 text-[0.7rem] font-semibold px-2.5 py-0.5 rounded-full">Terlambat</span>
                                @else
                                    <span class="inline-block bg-emerald-50 text-emerald-600 text-[0.7rem] font-semibold px-2.5 py-0.5 rounded-full">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</x-layout.dashboard>
