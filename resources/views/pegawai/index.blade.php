@extends('layouts.app')

@section('title', 'Data Pegawai ASN')
@section('header_title', 'Master Data Pegawai ASN BPVP Kendari')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{
    createModalOpen: false,
    editModalOpen: false,
    viewModalOpen: false,
    currentPegawai: { id: null, nip: '', nama: '', jabatan: '', unit_kerja: 'BPVP KENDARI', standar_kompetensi_jabatan: '' },
    openEdit(pegawai) {
        this.currentPegawai = Object.assign({}, pegawai);
        this.editModalOpen = true;
    },
    openView(pegawai) {
        this.currentPegawai = Object.assign({}, pegawai);
        this.viewModalOpen = true;
    }
}">

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pegawai ASN</span>
                <div class="text-blue-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalCount }}</p>
                <p class="text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">Unit Kerja BPVP Kendari</p>
            </div>
        </div>
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Sudah Dimonev</span>
                <div class="text-emerald-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 tracking-tight">{{ $assessedCount }}</p>
                <p class="text-[11px] sm:text-xs text-emerald-600 font-semibold mt-0.5">{{ round(($assessedCount / max(1, $totalCount)) * 100, 1) }}% Memiliki Rekam Gap</p>
            </div>
        </div>
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Menunggu Pemantauan</span>
                <div class="text-amber-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-600 tracking-tight">{{ $totalCount - $assessedCount }}</p>
                <p class="text-[11px] sm:text-xs text-amber-600 font-semibold mt-0.5">Perlu Asesmen Kesenjangan</p>
            </div>
        </div>
    </div>

    @if(auth()->check() && auth()->user()->isPegawai())
    <div class="p-3.5 sm:p-4 rounded-2xl bg-sky-50 border border-sky-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sky-950 shadow-2xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-[#091E3A] text-white flex items-center justify-center shrink-0 shadow-xs">
                <svg class="w-4 h-4 stroke-[2.2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                </svg>
            </div>
            <div>
                <h4 class="text-xs sm:text-sm font-bold text-[#091E3A]">Profil Pegawai ASN ({{ auth()->user()->name }})</h4>
                <p class="text-[11px] text-sky-700">Data resmi kepegawaian ASN di lingkungan Balai Pelatihan Vokasi dan Produktivitas Kendari.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all bg-[#091E3A] text-white shadow-sm hover:bg-[#0e2c54]">
                Dashboard
            </a>
        </div>
    </div>
    @endif
    <div class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_2px_12px_rgba(0,0,0,0.04)] p-3 sm:p-4">
        <form method="GET" action="{{ route('pegawai.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
            <div class="flex-1 flex flex-wrap lg:flex-nowrap items-center gap-2 min-w-0">
                <div class="relative flex-1 min-w-[170px] max-w-[240px]">
                    <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari Nama / NIP..." 
                        class="w-full pl-8 pr-2.5 py-2 text-[11.5px] font-medium bg-slate-50/70 hover:bg-slate-100/50 focus:bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all text-slate-800 placeholder-slate-400"
                    >
                </div>
                <div class="relative w-auto min-w-[160px] max-w-[210px] shrink-0">
                    <select 
                        name="jabatan" 
                        onchange="this.form.submit()"
                        class="w-full pl-2.5 pr-7 py-2 text-[11.5px] font-semibold text-slate-700 bg-slate-50/70 hover:bg-slate-100/50 focus:bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all cursor-pointer truncate"
                    >
                        <option value="all">Semua Jabatan (22)</option>
                        @foreach($allJabatans as $jabatan)
                        <option value="{{ $jabatan }}" {{ request('jabatan') === $jabatan ? 'selected' : '' }}>
                            {{ $jabatan }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="relative w-auto min-w-[130px] max-w-[155px] shrink-0">
                    <select 
                        name="status_analisis" 
                        onchange="this.form.submit()"
                        class="w-full pl-2.5 pr-7 py-2 text-[11.5px] font-semibold text-slate-700 bg-slate-50/70 hover:bg-slate-100/50 focus:bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all cursor-pointer truncate"
                    >
                        <option value="">Status Monev (Semua)</option>
                        <option value="sudah" {{ request('status_analisis') === 'sudah' ? 'selected' : '' }}>Sudah Dimonev</option>
                        <option value="belum" {{ request('status_analisis') === 'belum' ? 'selected' : '' }}>Belum Dimonev</option>
                    </select>
                </div>

                <!-- Reset Filter Badge Button -->
                @if(request('search') || request('jabatan') || request('status_analisis'))
                <a 
                    href="{{ route('pegawai.index') }}" 
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[11px] font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100/80 border border-rose-200/80 rounded-xl transition-all shrink-0 cursor-pointer shadow-2xs"
                    title="Hapus filter"
                >
                    <svg class="w-3 h-3 stroke-[2.2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    <span>Reset</span>
                </a>
                @endif
            </div>

            <!-- Action Button: Tambah Pegawai (Admin only) -->
            @if(auth()->check() && auth()->user()->isAdmin())
            <div class="shrink-0 flex items-center justify-end">
                <button 
                    type="button"
                    @click="createModalOpen = true"
                    class="h-[38px] px-3.5 whitespace-nowrap inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#091E3A] hover:bg-[#0e2c54] active:scale-[0.98] text-white text-[11.5px] font-bold shadow-md shadow-[#091E3A]/20 transition-all shrink-0 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <span>Tambah ASN Baru</span>
                </button>
            </div>
            @endif
        </form>
    </div>

    <!-- Pegawai Table (Fully scrollable horizontally on mobile/tablet) -->
    <div class="rounded-2xl bg-white shadow-[0_2px_12px_rgba(0,0,0,0.04)] border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-4 pl-4 sm:pl-6 pr-3">No</th>
                        <th class="py-4 px-3">Pegawai / NIP</th>
                        <th class="py-4 px-3">Jabatan & Unit Kerja</th>
                        <th class="py-4 px-3">Standar Kompetensi Jabatan (SKJ)</th>
                        <th class="py-4 px-3">Status Monev</th>
                        <th class="py-4 pl-3 pr-4 sm:pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($pegawais as $index => $pegawai)
                    <tr class="{{ auth()->check() && auth()->user()->nip === $pegawai->nip ? 'bg-sky-50/50' : 'hover:bg-slate-50/60' }} transition-colors group">
                        <td class="py-4 pl-4 sm:pl-6 pr-3 text-slate-400 font-mono text-[11px]">
                            {{ $pegawais->firstItem() + $index }}
                        </td>
                        <td class="py-4 px-3">
                            <div class="flex items-center gap-3">
                                <!-- Clean Avatar -->
                                <div class="w-9 h-9 rounded-xl {{ auth()->check() && auth()->user()->nip === $pegawai->nip ? 'bg-[#091E3A] text-white ring-2 ring-sky-400' : 'bg-slate-100 text-slate-800 ring-1 ring-slate-200' }} font-bold flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($pegawai->nama, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $pegawai->nama }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono">{{ $pegawai->nip }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-3">
                            <p class="font-semibold text-slate-800">{{ $pegawai->jabatan }}</p>
                            <span class="text-[10px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">{{ $pegawai->unit_kerja }}</span>
                        </td>
                        <td class="py-4 px-3">
                            <p class="text-slate-600 line-clamp-2 max-w-[280px]" title="{{ $pegawai->standar_kompetensi_jabatan }}">
                                {{ $pegawai->standar_kompetensi_jabatan ?? 'Belum ada standar khusus' }}
                            </p>
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            @if($pegawai->analisisKesenjangan->count() > 0)
                            <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                                <span>{{ $pegawai->analisisKesenjangan->count() }} Asesmen</span>
                            </div>
                            @else
                            <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="8" y1="12" x2="16" y2="12" />
                                </svg>
                                <span>Belum Dimonev</span>
                            </div>
                            @endif
                        </td>
                        <td class="py-4 pl-3 pr-4 sm:pr-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <!-- Peningkatan Kompetensi ASN Button (Admin) -->
                                @if(auth()->check() && auth()->user()->isAdmin())
                                <a 
                                    href="{{ route('dashboard', ['nip' => $pegawai->nip]) }}" 
                                    class="p-1.5 text-emerald-600 hover:text-emerald-800 transition-colors" 
                                    title="Peningkatan Kompetensi & Verifikasi SKJ ASN"
                                >
                                    <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                        <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                    </svg>
                                </a>
                                @endif

                                <!-- Input Monev Button (Pure icon) -->
                                <a 
                                    href="{{ route('analisis.index') }}?nip={{ $pegawai->nip }}" 
                                    class="p-1.5 text-indigo-600 hover:text-indigo-800 transition-colors" 
                                    title="Monev Kesenjangan"
                                >
                                    <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                </a>

                                <!-- View Profil Pegawai Button (Pure SVG icon) -->
                                <button 
                                    type="button"
                                    @click="openView({{ json_encode($pegawai) }})"
                                    class="p-1.5 text-slate-400 hover:text-sky-600 transition-colors cursor-pointer" 
                                    title="Lihat Profil Lengkap ASN"
                                >
                                    <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>

                                @if(auth()->check() && auth()->user()->isAdmin())
                                <!-- Edit Pegawai Button (Pure icon) -->
                                <button 
                                    @click="openEdit({{ json_encode($pegawai) }})"
                                    class="p-1.5 text-slate-400 hover:text-indigo-600 transition-colors" 
                                    title="Edit Data"
                                >
                                    <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </button>

                                <!-- Delete Pegawai (Pure icon) -->
                                <form method="POST" action="{{ route('pegawai.destroy', $pegawai->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ASN ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition-colors" title="Hapus">
                                        <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            Tidak ada data ASN yang sesuai dengan pencarian.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 sm:px-6 py-4 bg-slate-50/70 border-t border-slate-100">
            {{ $pegawais->links() }}
        </div>
    </div>

    <!-- Modal: Tambah ASN Baru (Responsive) -->
    <div 
        x-show="createModalOpen" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4"
        style="display: none;"
    >
        <div 
            @click.away="createModalOpen = false" 
            class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-7 shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto"
        >
            <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Tambah Data ASN Baru</h3>
                <button @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('pegawai.store') }}" class="mt-4 space-y-3 sm:space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nomor Induk Pegawai (NIP) *</label>
                    <input type="text" name="nip" required placeholder="Contoh: 198309062006041007" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap & Gelar *</label>
                    <input type="text" name="nama" required placeholder="Contoh: Dr. Nama Pegawai, S.T., M.M." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jabatan *</label>
                    <input type="text" name="jabatan" required placeholder="Contoh: INSTRUKTUR AHLI MADYA" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Unit Kerja *</label>
                    <input type="text" name="unit_kerja" value="BPVP KENDARI" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Standar Kompetensi Jabatan (SKJ)</label>
                    <textarea name="standar_kompetensi_jabatan" rows="3" placeholder="Uraian kompetensi yang dipersyaratkan..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 sm:pt-4 border-t border-slate-100">
                    <button type="button" @click="createModalOpen = false" class="px-4 py-2.5 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-all shadow-xs">Simpan ASN</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Pegawai (Responsive) -->
    <div 
        x-show="editModalOpen" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4"
        style="display: none;"
    >
        <div 
            @click.away="editModalOpen = false" 
            class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-7 shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto"
        >
            <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Perbarui Data ASN</h3>
                <button @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form :action="'{{ url('pegawai') }}/' + currentPegawai.id" method="POST" class="mt-4 space-y-3 sm:space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nomor Induk Pegawai (NIP) *</label>
                    <input type="text" name="nip" x-model="currentPegawai.nip" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap & Gelar *</label>
                    <input type="text" name="nama" x-model="currentPegawai.nama" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jabatan *</label>
                    <input type="text" name="jabatan" x-model="currentPegawai.jabatan" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Unit Kerja *</label>
                    <input type="text" name="unit_kerja" x-model="currentPegawai.unit_kerja" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Standar Kompetensi Jabatan (SKJ)</label>
                    <textarea name="standar_kompetensi_jabatan" x-model="currentPegawai.standar_kompetensi_jabatan" rows="3" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 sm:pt-4 border-t border-slate-100">
                    <button type="button" @click="editModalOpen = false" class="px-4 py-2.5 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-all shadow-xs">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: View Detail Profil ASN (Read-Only) -->
    <div 
        x-show="viewModalOpen" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
        style="display: none;"
    >
        <div 
            @click.away="viewModalOpen = false" 
            class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl border border-slate-100 max-h-[92vh] overflow-y-auto text-xs"
        >
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="space-y-1">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-sky-50 text-[11px] font-bold text-sky-800">
                        <span>Biodata Master Aparatur</span>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900" x-text="currentPegawai.nama"></h3>
                    <p class="text-xs text-slate-400 font-mono" x-text="'NIP: ' + currentPegawai.nip"></p>
                </div>
                <button 
                    type="button" 
                    @click="viewModalOpen = false" 
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                >
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <!-- Profile Details Grid -->
            <div class="mt-4 space-y-3.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-2xl border border-slate-100 bg-slate-50/60 space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Jabatan Aparatur</span>
                        <p class="text-xs font-bold text-slate-800" x-text="currentPegawai.jabatan || '-'"></p>
                    </div>

                    <div class="p-3.5 rounded-2xl border border-slate-100 bg-slate-50/60 space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Unit Kerja</span>
                        <p class="text-xs font-bold text-slate-800" x-text="currentPegawai.unit_kerja || 'BPVP KENDARI'"></p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl border border-slate-100 bg-white space-y-1.5">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Standar Kompetensi Jabatan (SKJ)</span>
                    <p class="text-xs text-slate-700 leading-relaxed" x-text="currentPegawai.standar_kompetensi_jabatan || 'Standar kompetensi jabatan belum diinputkan.'"></p>
                </div>

                <!-- Quick Action Link to Monev -->
                <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-indigo-950 block">Rapor Kesenjangan &amp; Akselerasi 20 JP</span>
                        <span class="text-[11px] text-indigo-700">Periksa rekam kesenjangan kompetensi ASN ini</span>
                    </div>
                    <a 
                        :href="'{{ route('analisis.index') }}?nip=' + encodeURIComponent(currentPegawai.nip)"
                        class="px-3.5 py-1.5 rounded-xl bg-[#091E3A] hover:bg-[#0e2c54] text-white text-xs font-bold transition-all shadow-xs shrink-0 flex items-center gap-1.5"
                    >
                        <span>Buka Monev</span>
                        <svg class="w-3.5 h-3.5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] text-slate-400">siPEKA BPVP Kendari</span>
                <div class="flex items-center gap-2">
                    <button 
                        type="button" 
                        @click="viewModalOpen = false" 
                        class="px-4 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-bold transition-colors cursor-pointer"
                    >
                        Tutup
                    </button>
                    @if(auth()->check() && auth()->user()->isAdmin())
                    <button 
                        type="button" 
                        @click="viewModalOpen = false; openEdit(currentPegawai)" 
                        class="px-4 py-2 rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 font-bold transition-colors shadow-xs cursor-pointer flex items-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        <span>Edit Pegawai</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
