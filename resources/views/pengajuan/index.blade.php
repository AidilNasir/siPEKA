@extends('layouts.app')

@section('title', $isAdmin ? 'Verifikasi Pengajuan JP' : 'Pengajuan Klaim JP Saya')
@section('header_title', $isAdmin ? 'Verifikasi Klaim Realisasi 20 JP Pegawai' : 'Portal Pengajuan & Klaim Realisasi Jam Pelajaran (JP)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{
    showSubmitModal: false,
    showApproveModal: false,
    showRejectModal: false,
    activeItem: { id: null, nama: '', nip: '', pelatihan: '', jp: 0 },
    rejectNote: '',
    openApprove(item) {
        this.activeItem = item;
        this.showApproveModal = true;
    },
    openReject(item) {
        this.activeItem = item;
        this.rejectNote = '';
        this.showRejectModal = true;
    }
}">

    <!-- Top Executive Header Banner -->
    <div class="rounded-3xl bg-gradient-to-r from-[#091E3A] via-[#0d2a4f] to-[#12396b] text-white p-6 sm:p-8 shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight">
                    {{ $isAdmin ? 'Verifikasi & Validasi Realisasi JP ASN' : 'Klaim & Pengajuan Sertifikat Pelatihan' }}
                </h2>
                <p class="text-xs sm:text-sm text-sky-100/80 max-w-2xl leading-relaxed">
                    {{ $isAdmin 
                        ? 'Tinjau bukti sertifikat pelatihan yang diajukan oleh pegawai. Persetujuan otomatis menambahkan jam pelajaran pada rekam monev kesenjangan kompetensi.' 
                        : 'Unggah bukti sertifikat bimtek, webinar, workshop, atau pelatihan mandiri Anda untuk diverifikasi oleh tim kepegawaian.' }}
                </p>
            </div>

            <!-- Action Button for Pegawai or Admin -->
            <div class="shrink-0">
                <button 
                    type="button"
                    @click="showSubmitModal = true"
                    class="w-full sm:w-auto px-5 py-3 rounded-2xl bg-white text-[#091E3A] hover:bg-sky-50 font-bold text-xs sm:text-sm transition-all shadow-lg shadow-black/10 flex items-center justify-center gap-2.5 active:scale-[0.98] cursor-pointer"
                >
                    <svg class="w-4 h-4 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <span>{{ $isAdmin ? 'Input Klaim JP Pegawai' : 'Ajukan Klaim Sertifikat JP' }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Summary Metrics Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
        <!-- Card 1: Menunggu Verifikasi -->
        <div class="rounded-2xl bg-white p-4.5 sm:p-5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Menunggu Verifikasi</span>
                <div class="text-amber-500 shrink-0">
                    <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="2.5" class="opacity-20" />
                        <path d="M12 3a9 9 0 0 1 9 9" stroke-width="2.5" stroke-linecap="round" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-500 tracking-tight">{{ $pendingCount }}</p>
                <p class="text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">Perlu ditinjau</p>
            </div>
        </div>

        <!-- Card 2: Klaim Disetujui -->
        <div class="rounded-2xl bg-white p-4.5 sm:p-5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Klaim Disetujui</span>
                <div class="text-emerald-600 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 tracking-tight">{{ $approvedCount }}</p>
                <p class="text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">Tervalidasi resmi</p>
            </div>
        </div>

        <!-- Card 3: Total JP Diterima -->
        <div class="rounded-2xl bg-white p-4.5 sm:p-5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Total JP Diterima</span>
                <div class="text-indigo-600 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalJpApproved }} <span class="text-sm font-bold text-slate-400">JP</span></p>
                <p class="text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">Realisasi kumulatif</p>
            </div>
        </div>

        <!-- Card 4: Klaim Ditolak -->
        <div class="rounded-2xl bg-white p-4.5 sm:p-5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Klaim Ditolak</span>
                <div class="text-rose-600 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-rose-600 tracking-tight">{{ $rejectedCount }}</p>
                <p class="text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">Bukti belum sesuai</p>
            </div>
        </div>
    </div>

    @if($isAdmin)
    <!-- ================= ADMIN SECTION 1: MENUNGGU VERIFIKASI ================= -->
    <div class="rounded-3xl bg-white border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-xs">
                    {{ $pendingCount }}
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Antrean Klaim JP Menunggu Verifikasi</h3>
                    <p class="text-xs text-slate-400">Verifikasi keabsahan sertifikat dan jam pelajaran yang diajukan oleh pegawai</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 pl-4 sm:pl-6 pr-3">Pegawai ASN</th>
                        <th class="py-3.5 px-3">Nama Pelatihan &amp; Penyelenggara</th>
                        <th class="py-3.5 px-3 text-center">JP Diajukan</th>
                        <th class="py-3.5 px-3">Bukti Sertifikat</th>
                        <th class="py-3.5 px-3">Tgl Pengajuan</th>
                        <th class="py-3.5 pl-3 pr-4 sm:pr-6 text-right">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pendingList as $item)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-4 pl-4 sm:pl-6 pr-3 whitespace-nowrap">
                            <p class="font-bold text-slate-900 text-xs sm:text-sm">{{ $item->pegawai->nama ?? $item->nip }}</p>
                            <p class="text-[11px] text-slate-400 font-mono">{{ $item->nip }}</p>
                            <span class="text-[10px] text-slate-500 font-medium">{{ $item->pegawai->jabatan ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-3">
                            <p class="font-bold text-slate-900 leading-snug">{{ $item->nama_pelatihan }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Penyelenggara: <span class="font-medium text-slate-700">{{ $item->penyelenggara ?: 'Mandiri / Pusdiklat' }}</span>
                            </p>
                            @if($item->catatan_pegawai)
                            <p class="text-[11px] text-slate-400 italic mt-1 bg-slate-50 p-1.5 rounded-lg border border-slate-100">
                                "{{ $item->catatan_pegawai }}"
                            </p>
                            @endif
                        </td>
                        <td class="py-4 px-3 text-center whitespace-nowrap">
                            <span class="font-extrabold text-amber-600 text-xs sm:text-sm">
                                +{{ $item->jumlah_jp }} JP
                            </span>
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            @if($item->file_sertifikat)
                            <a 
                                href="{{ route('pengajuan.sertifikat', $item->id) }}" 
                                target="_blank"
                                class="inline-flex items-center gap-1.5 text-indigo-600 hover:text-indigo-800 font-bold text-xs hover:underline transition-colors"
                            >
                                <svg class="w-4 h-4 stroke-[2.2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                </svg>
                                <span>Lihat Sertifikat</span>
                            </a>
                            @else
                            <span class="text-slate-400 italic text-xs">Tidak ada lampiran</span>
                            @endif
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap text-slate-500">
                            {{ $item->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="py-4 pl-3 pr-4 sm:pr-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <button 
                                    type="button"
                                    @click="openApprove({
                                        id: {{ $item->id }},
                                        nama: '{{ addslashes($item->pegawai->nama ?? $item->nip) }}',
                                        nip: '{{ $item->nip }}',
                                        pelatihan: '{{ addslashes($item->nama_pelatihan) }}',
                                        jp: {{ $item->jumlah_jp }}
                                    })"
                                    class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-xs active:scale-[0.98]"
                                >
                                    Setujui
                                </button>
                                <button 
                                    type="button"
                                    @click="openReject({
                                        id: {{ $item->id }},
                                        nama: '{{ addslashes($item->pegawai->nama ?? $item->nip) }}',
                                        nip: '{{ $item->nip }}',
                                        pelatihan: '{{ addslashes($item->nama_pelatihan) }}',
                                        jp: {{ $item->jumlah_jp }}
                                    })"
                                    class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition-all active:scale-[0.98]"
                                >
                                    Tolak
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="max-w-xs mx-auto space-y-1">
                                <svg class="w-8 h-8 text-slate-300 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                                <p class="text-sm font-semibold text-slate-700">Tidak ada antrean klaim</p>
                                <p class="text-xs text-slate-400">Seluruh pengajuan JP telah selesai diverifikasi.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= ADMIN SECTION 2: RIWAYAT VERIFIKASI ================= -->
    <div class="rounded-3xl bg-white border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Riwayat Verifikasi Pengajuan JP</h3>
                <p class="text-xs text-slate-400">Rekam jejak pengajuan yang telah disetujui atau ditolak</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 pl-4 sm:pl-6 pr-3">Pegawai</th>
                        <th class="py-3.5 px-3">Nama Pelatihan</th>
                        <th class="py-3.5 px-3 text-center">JP</th>
                        <th class="py-3.5 px-3">Status</th>
                        <th class="py-3.5 px-3">Catatan Verifikator</th>
                        <th class="py-3.5 pl-3 pr-4 sm:pr-6 text-right">Waktu Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($historyList as $item)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 pl-4 sm:pl-6 pr-3 whitespace-nowrap">
                            <p class="font-bold text-slate-900">{{ $item->pegawai->nama ?? $item->nip }}</p>
                            <p class="text-[11px] text-slate-400 font-mono">{{ $item->nip }}</p>
                        </td>
                        <td class="py-3.5 px-3">
                            <p class="font-semibold text-slate-800">{{ $item->nama_pelatihan }}</p>
                            <p class="text-[11px] text-slate-400">{{ $item->penyelenggara ?: '-' }}</p>
                        </td>
                        <td class="py-3.5 px-3 text-center font-bold text-slate-900 whitespace-nowrap">
                            {{ $item->jumlah_jp }} JP
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 text-xs font-bold {{ $item->status === 'Disetujui' ? 'text-emerald-600' : 'text-rose-600' }}">
                                @if($item->status === 'Disetujui')
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                @endif
                                <span>{{ $item->status }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 max-w-[260px]">
                            <p class="text-[11px] text-slate-600 truncate" title="{{ $item->catatan_verifikator }}">
                                {{ $item->catatan_verifikator ?: '-' }}
                            </p>
                        </td>
                        <td class="py-3.5 pl-3 pr-4 sm:pr-6 text-right whitespace-nowrap text-slate-400 text-[11px]">
                            {{ $item->verified_at ? $item->verified_at->format('d M Y, H:i') : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            Belum ada riwayat verifikasi sebelumnya.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($historyList->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $historyList->links() }}
        </div>
        @endif
    </div>

    @else
    <!-- ================= PEGAWAI SECTION: RIWAYAT KLAIM SAYA ================= -->
    <div class="rounded-3xl bg-white border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">Riwayat Pengajuan &amp; Klaim JP</h3>
                <p class="text-xs text-slate-400">Pantau status persetujuan sertifikat pelatihan yang telah Anda unggah</p>
            </div>
            <button 
                type="button"
                @click="showSubmitModal = true"
                class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition-colors shadow-xs flex items-center gap-2 self-start sm:self-auto cursor-pointer"
            >
                <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Ajukan Pelatihan Baru</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 pl-4 sm:pl-6 pr-3">Nama Pelatihan</th>
                        <th class="py-3.5 px-3">Penyelenggara</th>
                        <th class="py-3.5 px-3 text-center">JP Diajukan</th>
                        <th class="py-3.5 px-3">Sertifikat</th>
                        <th class="py-3.5 px-3">Status Verifikasi</th>
                        <th class="py-3.5 pl-3 pr-4 sm:pr-6 text-right">Catatan Kepegawaian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($myPengajuan as $item)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-4 pl-4 sm:pl-6 pr-3">
                            <p class="font-bold text-slate-900">{{ $item->nama_pelatihan }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Diajukan: {{ $item->created_at->format('d M Y') }}</p>
                        </td>
                        <td class="py-4 px-3 text-slate-700 font-medium whitespace-nowrap">
                            {{ $item->penyelenggara ?: 'Mandiri' }}
                        </td>
                        <td class="py-4 px-3 text-center whitespace-nowrap font-bold text-slate-900 text-xs sm:text-sm">
                            +{{ $item->jumlah_jp }} JP
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            @if($item->file_sertifikat)
                            <a 
                                href="{{ route('pengajuan.sertifikat', $item->id) }}" 
                                target="_blank"
                                class="inline-flex items-center gap-1.5 text-indigo-600 hover:text-indigo-800 font-bold text-xs hover:underline transition-colors"
                            >
                                <svg class="w-4 h-4 stroke-[2.2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                </svg>
                                <span>Lihat Sertifikat</span>
                            </a>
                            @else
                            <span class="text-slate-400 italic text-xs">Tanpa berkas</span>
                            @endif
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 text-xs font-bold
                                @if($item->status === 'Disetujui') text-emerald-600
                                @elseif($item->status === 'Menunggu Verifikasi') text-amber-500
                                @else text-rose-600 @endif">
                                @if($item->status === 'Disetujui')
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                @elseif($item->status === 'Menunggu Verifikasi')
                                    <svg class="w-3.5 h-3.5 text-amber-500 shrink-0 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <circle cx="12" cy="12" r="9" stroke-width="2.5" class="opacity-20" />
                                        <path d="M12 3a9 9 0 0 1 9 9" stroke-width="2.5" stroke-linecap="round" />
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                @endif
                                <span>{{ $item->status }}</span>
                            </div>
                        </td>
                        <td class="py-4 pl-3 pr-4 sm:pr-6 text-right max-w-[240px]">
                            <p class="text-[11px] text-slate-600 truncate" title="{{ $item->catatan_verifikator }}">
                                {{ $item->catatan_verifikator ?: ($item->status === 'Menunggu Verifikasi' ? 'Sedang ditinjau Admin' : '-') }}
                            </p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="max-w-xs mx-auto space-y-2">
                                <svg class="w-8 h-8 text-slate-300 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                                <p class="text-sm font-semibold text-slate-700">Belum Ada Pengajuan Pelatihan</p>
                                <p class="text-xs text-slate-400">Klik tombol di atas untuk mengajukan sertifikat pelatihan Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($myPengajuan->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $myPengajuan->links() }}
        </div>
        @endif
    </div>
    @endif

    <!-- ================= MODAL: FORM PENGAJUAN KLAIM JP ================= -->
    <div 
        x-show="showSubmitModal" 
        class="fixed inset-0 z-50 overflow-y-auto"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="showSubmitModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div 
                x-show="showSubmitModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative w-full max-w-xl rounded-3xl bg-white p-6 sm:p-8 shadow-2xl border border-slate-100"
            >
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 stroke-[2.2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="12" y1="18" x2="12" y2="12" />
                                <line x1="9" y1="15" x2="15" y2="15" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Formulir Klaim Realisasi 20 JP</h3>
                            <p class="text-xs text-slate-400">Unggah bukti keikutsertaan pelatihan untuk verifikasi</p>
                        </div>
                    </div>
                    <button @click="showSubmitModal = false" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4 text-xs">
                    @csrf

                    @if($isAdmin)
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Pilih Pegawai ASN *</label>
                        <select name="nip" required class="w-full h-10 px-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <option value="">-- Pilih ASN --</option>
                            @foreach(\App\Models\Pegawai::orderBy('nama')->get() as $p)
                            <option value="{{ $p->nip }}">{{ $p->nama }} (NIP: {{ $p->nip }})</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Kegiatan Pelatihan / Bimtek / Workshop *</label>
                        <input 
                            type="text" 
                            name="nama_pelatihan" 
                            required 
                            placeholder="Contoh: Bimbingan Teknis Metodologi Pelatihan Vokasi" 
                            class="w-full h-10 px-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Lembaga Penyelenggara</label>
                            <input 
                                type="text" 
                                name="penyelenggara" 
                                placeholder="Contoh: Pusdiklat Kemnaker / LAN RI" 
                                class="w-full h-10 px-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                            >
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Jumlah Jam Pelajaran (JP) *</label>
                            <input 
                                type="number" 
                                name="jumlah_jp" 
                                min="1" 
                                max="500" 
                                required 
                                placeholder="Contoh: 10" 
                                class="w-full h-10 px-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none font-bold"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tanggal Pelaksanaan / Penerbitan</label>
                        <input 
                            type="date" 
                            name="tanggal_pelatihan" 
                            class="w-full h-10 px-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Upload Berkas Sertifikat (PDF / JPG / PNG max 5MB)</label>
                        <input 
                            type="file" 
                            name="file_sertifikat" 
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer border border-slate-200 rounded-xl p-1"
                        >
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea 
                            name="catatan_pegawai" 
                            rows="2" 
                            placeholder="Tuliskan keterangan nomor surat tugas atau relevansi pelatihan bila ada..."
                            class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        ></textarea>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-2.5">
                        <button 
                            type="button" 
                            @click="showSubmitModal = false" 
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold transition-colors"
                        >
                            Batal
                        </button>
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold transition-all shadow-md shadow-indigo-600/20"
                        >
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($isAdmin)
    <!-- ================= MODAL: APPROVE ================= -->
    <div 
        x-show="showApproveModal" 
        class="fixed inset-0 z-50 overflow-y-auto"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="showApproveModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl border border-slate-100 text-xs">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 text-center">Setujui Klaim Realisasi JP?</h3>
                <p class="text-slate-500 text-center mt-1">
                    Anda akan menyetujui penambahan <strong class="text-emerald-700 font-extrabold" x-text="activeItem.jp + ' JP'"></strong> untuk pegawai <span class="font-bold text-slate-800" x-text="activeItem.nama"></span>.
                </p>

                <form :action="'/verifikasi-jp/' + activeItem.id + '/approve'" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Catatan Persetujuan (Opsional)</label>
                        <input 
                            type="text" 
                            name="catatan_verifikator" 
                            placeholder="Sertifikat valid &amp; sesuai dengan standar kompetensi"
                            class="w-full h-10 px-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                        >
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2">
                        <button type="button" @click="showApproveModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-xs">Ya, Setujui Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: REJECT ================= -->
    <div 
        x-show="showRejectModal" 
        class="fixed inset-0 z-50 overflow-y-auto"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="showRejectModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl border border-slate-100 text-xs">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 text-center">Tolak Pengajuan Klaim JP?</h3>
                <p class="text-slate-500 text-center mt-1">
                    Pengajuan <strong x-text="activeItem.pelatihan"></strong> milik <span class="font-bold text-slate-800" x-text="activeItem.nama"></span> akan ditolak.
                </p>

                <form :action="'/verifikasi-jp/' + activeItem.id + '/reject'" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Alasan Penolakan *</label>
                        <textarea 
                            name="catatan_verifikator" 
                            required 
                            rows="2"
                            placeholder="Contoh: Jam pelajaran tidak tertera pada sertifikat / scan tidak terbaca..."
                            class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:outline-none"
                        ></textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2">
                        <button type="button" @click="showRejectModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold shadow-xs">Tolak Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection
