<x-layout.dashboard title="Kelola Buku">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Daftar Buku</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Kelola master data buku, ketersediaan stok, dan sampul.</p>
        </div>
        <button onclick="openModal('addBookModal')" class="inline-flex justify-center items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 hover:-translate-y-px transition-all focus:ring-4 focus:ring-indigo-100 w-full sm:w-auto">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Buku Baru
        </button>
    </div>

    {{-- Tabel Buku --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b-2 border-slate-100">
                        <th class="text-left px-4 sm:px-6 py-4 text-[0.72rem] uppercase tracking-wider text-slate-500 font-extrabold min-w-[280px]">Buku</th>
                        <th class="text-left px-4 sm:px-6 py-4 text-[0.72rem] uppercase tracking-wider text-slate-500 font-extrabold whitespace-nowrap">Kategori/Genre</th>
                        <th class="text-center px-4 sm:px-6 py-4 text-[0.72rem] uppercase tracking-wider text-slate-500 font-extrabold whitespace-nowrap">Status Stok</th>
                        <th class="text-right px-4 sm:px-6 py-4 text-[0.72rem] uppercase tracking-wider text-slate-500 font-extrabold whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($books as $book)
                        <tr class="hover:bg-slate-50/60 transition-colors group">
                            <td class="px-4 sm:px-6 py-4">
                                <div class="flex items-center gap-4">
                                    @if($book->image)
                                        <div class="w-12 h-16 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0 relative shadow-sm group-hover:shadow-md transition-all">
                                            <img src="{{ Storage::url($book->image) }}" alt="Sampul {{ $book->judul }}" class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="w-12 h-16 rounded-lg flex items-center justify-center flex-shrink-0 bg-{{ $book->color ?? 'indigo' }}-100 text-{{ $book->color ?? 'indigo' }}-600 font-extrabold text-xl shadow-sm border border-{{ $book->color ?? 'indigo' }}-200 group-hover:shadow-md transition-all">
                                            {{ strtoupper(substr($book->judul, 0, 1)) }}
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <div class="font-extrabold text-slate-900 group-hover:text-indigo-600 transition-colors text-base">{{ $book->judul }}</div>
                                        <div class="text-xs text-slate-500 font-medium truncate max-w-xs mt-1">{{ $book->penulis }}</div>
                                        @if($book->penerbit)
                                            <div class="text-[0.65rem] text-slate-400 font-medium mt-0.5">{{ $book->penerbit }} • {{ $book->tahun_terbit }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[0.7rem] font-bold tracking-wide uppercase bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ $book->genre }}
                                </span>
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                @if($book->stok > 0)
                                    <div class="inline-flex items-center justify-center min-w-[2.5rem] px-2.5 py-1.5 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm">
                                        {{ $book->stok }} Tersedia
                                    </div>
                                @else
                                    <div class="inline-flex items-center justify-center min-w-[2.5rem] px-2.5 py-1.5 rounded-lg text-xs font-bold bg-red-50 text-red-600 border border-red-200 shadow-sm">
                                        Habis
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2 text-slate-400">
                                    <button onclick='openEditModal(@json($book))' class="p-2 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" title="Edit">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </button>
                                    
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini? Semua data pinjaman terkait mungkin akan terblokir.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all" title="Hapus">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                                <line x1="14" y1="11" x2="14" y2="17"></line>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 mb-4 shadow-sm">
                                    <span class="text-2xl">📚</span>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 mb-1 tracking-tight">Katalog masih kosong</h3>
                                <p class="text-sm text-slate-500 mb-6 font-medium">Buku pertama di perpustakaan sangat dinantikan!</p>
                                <button onclick="openModal('addBookModal')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-indigo-700 bg-white border border-indigo-200 hover:bg-indigo-50 hover:shadow-sm transition-all focus:ring-4 focus:ring-indigo-100">
                                    Tambah Buku Sekarang
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($books->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $books->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Tambah Buku --}}
    <div id="addBookModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" id="addBookModalOverlay" onclick="closeModal('addBookModal')"></div>
        
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0 py-10">
                <div id="addBookModalPanel" class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-4xl opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95 duration-300 border border-slate-200">
                    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="px-6 pb-6 pt-5 sm:p-8 sm:pb-6">
                            <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100">
                                <div>
                                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight" id="modal-title">Tambah Buku Baru</h3>
                                    <p class="text-sm font-medium text-slate-500 mt-1">Lengkapi form di bawah ini untuk menambahkan buku ke perpustakaan.</p>
                                </div>
                                <button type="button" onclick="closeModal('addBookModal')" class="text-slate-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-xl transition-all focus:outline-none focus:ring-2 focus:ring-red-200">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                                {{-- Image Upload Section --}}
                                <div class="lg:col-span-4 flex flex-col pt-1">
                                    <label class="block text-xs font-extrabold tracking-widest text-slate-600 uppercase mb-3">Sampul Buku</label>
                                    <div class="relative group h-64 lg:h-80 w-full rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 hover:bg-indigo-50/50 hover:border-indigo-400 transition-all flex flex-col items-center justify-center overflow-hidden cursor-pointer" onclick="document.getElementById('add_image').click()">
                                        
                                        <div id="add_image_placeholder" class="text-center p-6 transition-all group-hover:scale-105">
                                            <div class="w-14 h-14 bg-white rounded-full shadow-sm border border-slate-200 flex items-center justify-center mx-auto mb-4 text-indigo-500 group-hover:text-indigo-600 group-hover:shadow-md transition-all">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm font-bold text-slate-700">Pilih Sampul</p>
                                            <p class="text-xs font-medium text-slate-500 mt-1">JPEG, PNG, JPG<br>(Max 2MB)</p>
                                        </div>
                                        
                                        <img id="add_image_preview" src="" class="hidden absolute inset-0 w-full h-full object-cover">
                                        
                                        <div id="add_image_overlay" class="hidden absolute inset-0 bg-slate-900/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <div class="text-white text-sm font-bold bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm">Ganti Gambar</div>
                                        </div>
                                        
                                        <input type="file" name="image" id="add_image" class="hidden" accept="image/*" onchange="previewImage(this, 'add_image_preview', 'add_image_placeholder', 'add_image_overlay')">
                                    </div>
                                </div>
                                
                                {{-- Form Fields Section --}}
                                <div class="lg:col-span-8 space-y-5">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label for="judul" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Judul Buku <span class="text-red-500">*</span></label>
                                            <input type="text" name="judul" id="judul" required class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 placeholder:font-normal ring-offset-0" placeholder="Contoh: Laskar Pelangi">
                                        </div>
                                        
                                        <div>
                                            <label for="penulis" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Penulis <span class="text-red-500">*</span></label>
                                            <input type="text" name="penulis" id="penulis" required class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 placeholder:font-normal" placeholder="Contoh: Andrea Hirata">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label for="genre" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Genre <span class="text-red-500">*</span></label>
                                            <input type="text" name="genre" id="genre" required class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 placeholder:font-normal" placeholder="Contoh: Fiksi">
                                        </div>
                                        
                                        <div>
                                            <label for="penerbit" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Penerbit</label>
                                            <input type="text" name="penerbit" id="penerbit" class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 placeholder:font-normal" placeholder="Contoh: Bentang Pustaka">
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                                        <div>
                                            <label for="tahun_terbit" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Tahun Terbit</label>
                                            <input type="number" name="tahun_terbit" id="tahun_terbit" min="1800" max="{{ date('Y') }}" class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 placeholder:font-normal" placeholder="2005">
                                        </div>
                                        <div>
                                            <label for="jumlah_halaman" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Jml Halaman</label>
                                            <input type="number" name="jumlah_halaman" id="jumlah_halaman" min="1" class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 placeholder:font-normal" placeholder="529">
                                        </div>
                                        <div class="col-span-2 md:col-span-1">
                                            <label for="stok" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Stok Tersedia <span class="text-red-500">*</span></label>
                                            <input type="number" name="stok" id="stok" min="0" required class="block w-full rounded-xl border-emerald-200 bg-emerald-50/50 px-4 py-3 text-sm font-bold text-emerald-900 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/20 transition-all placeholder:text-slate-400 placeholder:font-normal" value="1">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="deskripsi" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Sinopsis / Deskripsi</label>
                                        <textarea name="deskripsi" id="deskripsi" rows="3" class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all placeholder:text-slate-400 placeholder:font-normal resize-none" placeholder="Tuliskan sinopsis yang menarik tentang buku ini..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-50 px-6 py-5 sm:flex sm:flex-row-reverse sm:px-8 border-t border-slate-200 rounded-b-3xl">
                            <button type="submit" class="inline-flex w-full justify-center items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-indigo-700 hover:shadow-indigo-500/30 hover:shadow-lg hover:-translate-y-px transition-all focus:ring-4 focus:ring-indigo-500/30 sm:ml-3 sm:w-auto">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Buku
                            </button>
                            <button type="button" onclick="closeModal('addBookModal')" class="mt-3 inline-flex w-full justify-center items-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-slate-700 shadow-sm border border-slate-300 hover:bg-slate-50 hover:text-slate-900 sm:mt-0 sm:w-auto transition-all">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{-- Modal Edit Buku --}}
    <div id="editBookModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" id="editBookModalOverlay" onclick="closeModal('editBookModal')"></div>
        
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0 py-10">
                <div id="editBookModalPanel" class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-4xl opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95 duration-300 border border-slate-200">
                    <form id="editBookForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="px-6 pb-6 pt-5 sm:p-8 sm:pb-6">
                            <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100">
                                <div>
                                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight" id="modal-title">Edit Buku</h3>
                                    <p class="text-sm font-medium text-slate-500 mt-1">Ubah properti dari buku ini.</p>
                                </div>
                                <button type="button" onclick="closeModal('editBookModal')" class="text-slate-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-xl transition-all focus:outline-none focus:ring-2 focus:ring-red-200">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                                {{-- Image Upload Section --}}
                                <div class="lg:col-span-4 flex flex-col pt-1">
                                    <label class="block text-xs font-extrabold tracking-widest text-slate-600 uppercase mb-3">Sampul Buku</label>
                                    <div class="relative group h-64 lg:h-80 w-full rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 hover:bg-indigo-50/50 hover:border-indigo-400 transition-all flex flex-col items-center justify-center overflow-hidden cursor-pointer" onclick="document.getElementById('edit_image').click()">
                                        
                                        <div id="edit_image_placeholder" class="text-center p-6 transition-all group-hover:scale-105">
                                            <div class="w-14 h-14 bg-white rounded-full shadow-sm border border-slate-200 flex items-center justify-center mx-auto mb-4 text-indigo-500 group-hover:text-indigo-600 group-hover:shadow-md transition-all">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm font-bold text-slate-700">Ubah Sampul</p>
                                        </div>
                                        
                                        <img id="edit_image_preview" src="" class="hidden absolute inset-0 w-full h-full object-cover">
                                        
                                        <div id="edit_image_overlay" class="hidden absolute inset-0 bg-slate-900/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <div class="text-white text-sm font-bold bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm">Ganti Gambar</div>
                                        </div>
                                        
                                        <input type="file" name="image" id="edit_image" class="hidden" accept="image/*" onchange="previewImage(this, 'edit_image_preview', 'edit_image_placeholder', 'edit_image_overlay')">
                                    </div>
                                </div>
                                
                                {{-- Form Fields Section --}}
                                <div class="lg:col-span-8 space-y-5">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label for="edit_judul" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Judul Buku <span class="text-red-500">*</span></label>
                                            <input type="text" name="judul" id="edit_judul" required class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                        </div>
                                        
                                        <div>
                                            <label for="edit_penulis" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Penulis <span class="text-red-500">*</span></label>
                                            <input type="text" name="penulis" id="edit_penulis" required class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label for="edit_genre" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Genre <span class="text-red-500">*</span></label>
                                            <input type="text" name="genre" id="edit_genre" required class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                        </div>
                                        
                                        <div>
                                            <label for="edit_penerbit" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Penerbit</label>
                                            <input type="text" name="penerbit" id="edit_penerbit" class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                                        <div>
                                            <label for="edit_tahun_terbit" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Tahun Terbit</label>
                                            <input type="number" name="tahun_terbit" id="edit_tahun_terbit" min="1800" max="{{ date('Y') }}" class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                        </div>
                                        <div>
                                            <label for="edit_jumlah_halaman" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Jml Halaman</label>
                                            <input type="number" name="jumlah_halaman" id="edit_jumlah_halaman" min="1" class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                        </div>
                                        <div class="col-span-2 md:col-span-1">
                                            <label for="edit_stok" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Stok Tersedia <span class="text-red-500">*</span></label>
                                            <input type="number" name="stok" id="edit_stok" min="0" required class="block w-full rounded-xl border-amber-200 bg-amber-50/50 px-4 py-3 text-sm font-bold text-amber-900 focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-500/20 transition-all">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="edit_deskripsi" class="block text-[0.7rem] font-extrabold tracking-widest text-slate-600 uppercase mb-2">Sinopsis / Deskripsi</label>
                                        <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all resize-none"></textarea>
                                    </div>
                                    
                                    <input type="hidden" name="color" id="edit_color">
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-50 px-6 py-5 sm:flex sm:flex-row-reverse sm:px-8 border-t border-slate-200 rounded-b-3xl">
                            <button type="submit" class="inline-flex w-full justify-center items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-indigo-700 hover:shadow-indigo-500/30 hover:shadow-lg hover:-translate-y-px transition-all focus:ring-4 focus:ring-indigo-500/30 sm:ml-3 sm:w-auto">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Perubahan
                            </button>
                            <button type="button" onclick="closeModal('editBookModal')" class="mt-3 inline-flex w-full justify-center items-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-slate-700 shadow-sm border border-slate-300 hover:bg-slate-50 hover:text-slate-900 sm:mt-0 sm:w-auto transition-all">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    {{-- Script untuk Modal & Upload Gambar --}}
    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            const overlay = document.getElementById(id + 'Overlay');
            const panel = document.getElementById(id + 'Panel');
            
            modal.classList.remove('hidden');
            
            // Trigger reflow
            void modal.offsetWidth;
            
            overlay.classList.remove('opacity-0');
            overlay.classList.add('opacity-100');
            
            panel.classList.remove('opacity-0', 'translate-y-8', 'sm:translate-y-0', 'sm:scale-95');
            panel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
            
            // Auto focus
            const autoFocusInput = panel.querySelector('input[type="text"]');
            if(autoFocusInput) {
                setTimeout(() => autoFocusInput.focus(), 300);
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            const overlay = document.getElementById(id + 'Overlay');
            const panel = document.getElementById(id + 'Panel');
            
            overlay.classList.remove('opacity-100');
            overlay.classList.add('opacity-0');
            
            panel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
            panel.classList.add('opacity-0', 'translate-y-8', 'sm:translate-y-0', 'sm:scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                
                // Jika ini modal add, reset form khusus image preview
                if(id === 'addBookModal') {
                    document.getElementById('add_image_preview').classList.add('hidden');
                    document.getElementById('add_image_overlay').classList.add('hidden');
                    document.getElementById('add_image_placeholder').classList.remove('hidden');
                }
            }, 300); // Wait for transition
        }

        function openEditModal(book) {
            // Set form action URl
            const form = document.getElementById('editBookForm');
            form.action = `/dashboard/books/${book.id}`;
            
            // Populate fields
            document.getElementById('edit_judul').value = book.judul || '';
            document.getElementById('edit_penulis').value = book.penulis || '';
            document.getElementById('edit_genre').value = book.genre || '';
            document.getElementById('edit_penerbit').value = book.penerbit || '';
            document.getElementById('edit_tahun_terbit').value = book.tahun_terbit || '';
            document.getElementById('edit_stok').value = book.stok || '0';
            document.getElementById('edit_jumlah_halaman').value = book.jumlah_halaman || '';
            document.getElementById('edit_deskripsi').value = book.deskripsi || '';
            document.getElementById('edit_color').value = book.color || '';
            
            // Display Image if exists
            const preview = document.getElementById('edit_image_preview');
            const placeholder = document.getElementById('edit_image_placeholder');
            const overlay = document.getElementById('edit_image_overlay');
            
            if (book.image) {
                preview.src = `/storage/${book.image}`;
                preview.classList.remove('hidden');
                overlay.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                preview.src = '';
                preview.classList.add('hidden');
                overlay.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
            
            openModal('editBookModal');
        }
        
        function previewImage(input, previewId, placeholderId, overlayId) {
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById(placeholderId);
            const overlay = document.getElementById(overlayId);
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    overlay.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-layout.dashboard>
