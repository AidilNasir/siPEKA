@extends('layouts.app')

@section('title', !empty($isPegawai) ? 'Portal Pegawai ASN' : 'Dashboard Eksekutif')
@section('header_title', !empty($isPegawai) ? 'Portal Pegawai ASN - BPVP Kendari' : 'Dashboard Pemantauan Kesenjangan')

@section('content')
<div class="space-y-6 sm:space-y-8 max-w-7xl mx-auto">

    @if(!empty($isPegawai) && !empty($myPegawai))
    <!-- ================= PEGAWAI ASN EXCLUSIVE DASHBOARD ================= -->
    <!-- Dedicated Personalized ASN Identity Card -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#091E3A] via-[#13416B] to-[#1c5588] p-5 sm:p-6 lg:p-7 text-white shadow-xl shadow-blue-950/20 border border-white/10">
        <div class="absolute -top-24 -right-24 w-80 h-80 bg-sky-400/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                <!-- Pure Official Logo (NO Background Box) -->
                <img 
                    src="{{ asset('images/logo.png') }}" 
                    alt="Logo BPVP Kendari" 
                    class="w-11 h-11 sm:w-13 sm:h-13 lg:w-14 lg:h-14 object-contain brightness-0 invert drop-shadow shrink-0"
                >
                <div class="space-y-1 min-w-0">
                    <h2 class="text-base sm:text-xl lg:text-2xl font-bold text-white tracking-tight leading-snug">
                        Selamat Datang, {{ $myPegawai->nama }}
                    </h2>
                    <p class="text-xs sm:text-sm text-sky-200/90 font-medium">
                        NIP: <span class="font-mono font-bold text-white tracking-wide">{{ $myPegawai->nip }}</span>
                    </p>
                </div>
            </div>

            <!-- Action buttons for Pegawai -->
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('pengajuan.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-[#091E3A] text-xs font-bold transition-all shadow-md shadow-amber-500/20 active:scale-[0.98]">
                    <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <span>Klaim Sertifikat JP</span>
                </a>
                <a href="{{ route('pengembangan.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white text-[#091E3A] hover:bg-slate-100 text-xs font-bold transition-all shadow-sm">
                    <span>Detail 20 JP</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- 3 Quick KPI Cards for this ASN (Equal height & clean typography) -->
        <div class="relative z-10 mt-5 pt-4 border-t border-white/15 grid grid-cols-1 md:grid-cols-3 gap-3.5 sm:gap-4 items-stretch">
            <!-- Metric 1: Realisasi Hak 20 JP -->
            <div class="p-4 sm:p-4.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] sm:text-xs text-sky-200/90 mb-1 font-medium">
                        <span>Realisasi Hak 20 JP</span>
                        <span class="font-bold text-white">{{ $myJpProgress }}%</span>
                    </div>
                    <div class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                        {{ $myRealisasiJp }} <span class="text-xs font-semibold text-sky-200/80">/ {{ $myTargetJp }} JP</span>
                    </div>
                    <!-- Progress bar -->
                    <div class="w-full bg-white/20 rounded-full h-1.5 mt-2.5 overflow-hidden">
                        <div class="h-1.5 rounded-full {{ $myJpProgress >= 100 ? 'bg-emerald-400' : 'bg-sky-400' }} transition-all duration-500" style="width: {{ $myJpProgress }}%"></div>
                    </div>
                </div>
                <div class="text-[10.5px] sm:text-[11px] mt-2.5 font-medium {{ $myJpProgress >= 100 ? 'text-emerald-300' : 'text-sky-200' }}">
                    {{ $myJpProgress >= 100 ? '✓ Hak 20 JP telah tuntas terpenuhi' : 'Perlu pemenuhan ' . max(0, $myTargetJp - $myRealisasiJp) . ' JP lagi tahun ini' }}
                </div>
            </div>

            <!-- Metric 2: Standar SKJ Jabatan -->
            <div class="p-4 sm:p-4.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex flex-col justify-between">
                <div>
                    <div class="text-[11px] sm:text-xs font-medium text-sky-200/90 mb-1">Standar SKJ Jabatan</div>
                    <p class="text-[11.5px] sm:text-xs text-slate-100 font-normal line-clamp-3 leading-relaxed">
                        {{ $myPegawai->standar_kompetensi_jabatan ?: 'Standar kompetensi umum vokasi' }}
                    </p>
                </div>
                <div class="mt-2.5 pt-2 border-t border-white/10 text-[10.5px] sm:text-[11px] text-sky-200/80 font-medium truncate">
                    Jabatan: {{ $myPegawai->jabatan }}
                </div>
            </div>

            <!-- Metric 3: Status Monev Terakhir -->
            <div class="p-4 sm:p-4.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex flex-col justify-between">
                <div>
                    <div class="text-[11px] sm:text-xs font-medium text-sky-200/90 mb-1">Status Monev Terakhir</div>
                    @if($myAnalisis->isNotEmpty())
                        <div class="flex items-center gap-1.5 text-sm sm:text-base font-bold text-white">
                            @if(str_contains($myAnalisis->first()->status, 'Memenuhi'))
                                <svg class="w-4 h-4 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                            @elseif(str_contains($myAnalisis->first()->status, 'Proses'))
                                <svg class="w-3.5 h-3.5 text-sky-300 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            @else
                                <svg class="w-4 h-4 text-rose-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                            @endif
                            <span>{{ $myAnalisis->first()->status }}</span>
                        </div>
                        <p class="text-[11px] text-sky-100/80 mt-0.5 line-clamp-2 leading-relaxed">
                            Rencana: {{ $myAnalisis->first()->rencana_pengembangan ?: 'Belum dijadwalkan' }}
                        </p>
                    @else
                        <div class="text-[11.5px] text-slate-200 font-normal mt-0.5">
                            Belum ada catatan kesenjangan. Hubungi tim kepegawaian untuk asesmen berkala.
                        </div>
                    @endif
                </div>
                <div class="mt-2.5 pt-2 border-t border-white/10 text-[10.5px] sm:text-[11px] text-sky-200/80 font-medium">
                    Asesmen Terakhir: {{ $myAnalisis->first()?->created_at ? $myAnalisis->first()->created_at->format('d M Y') : 'Tahun ' . date('Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- ================= DAFTAR KEWAJIBAN STANDAR KOMPETENSI JABATAN (SKJ) PEGAWAI ================= -->
    <div 
        x-data="{
            uploadModalOpen: false,
            uploadItem: '',
            openUpload(item) {
                this.uploadItem = item;
                this.uploadModalOpen = true;
            }
        }"
        class="rounded-3xl bg-white p-5 sm:p-6 border border-slate-200/80 shadow-2xs space-y-3"
    >
        <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#091E3A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 11l3 3L22 4" />
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                </svg>
                <span class="text-xs sm:text-sm font-bold text-slate-800">Daftar {{ count($mySkjList) }} Kewajiban Standar Kompetensi Jabatan (SKJ)</span>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold {{ !empty($mySkjList) && count($mySkjVerified ?? []) >= count($mySkjList) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ count($mySkjVerified ?? []) }} / {{ count($mySkjList) }} Terverifikasi Admin
                </span>
                <span class="text-[11px] font-semibold text-slate-500">Jabatan: <strong class="text-slate-800">{{ $myPegawai->jabatan }}</strong></span>
            </div>
        </div>
        @if(!empty($mySkjList))
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 pt-1">
            @foreach($mySkjList as $idx => $skjItem)
            @php
                $isVerifiedItem = in_array($skjItem, $mySkjVerified ?? [], true);
                $previousItemVerified = $idx === 0 || in_array($mySkjList[$idx - 1], $mySkjVerified ?? [], true);
                $isUnlockedItem = $isVerifiedItem || $previousItemVerified;
                $bukti = ($mySkjBuktis ?? collect())->get($skjItem);
                $buktiStatus = $bukti?->status;
            @endphp
            <div class="flex flex-col justify-between gap-2 p-3 rounded-xl border text-xs transition-all {{ $isVerifiedItem ? 'border-emerald-200/80 bg-emerald-50/20' : (!$isUnlockedItem ? 'border-slate-200/60 bg-slate-50/80 opacity-75' : ($buktiStatus === 'Ditolak' ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200/70 bg-white')) }}">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="flex items-start gap-2.5 min-w-0">
                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-lg {{ $isVerifiedItem ? 'bg-emerald-100 text-emerald-800' : (!$isUnlockedItem ? 'bg-slate-200 text-slate-500' : 'bg-sky-100 text-sky-800') }} font-bold text-[10px] shrink-0 mt-0.5">
                            {{ $idx + 1 }}
                        </span>
                        <span class="font-medium leading-relaxed {{ $isUnlockedItem ? 'text-slate-700' : 'text-slate-400' }}">{{ $skjItem }}</span>
                    </div>
                    @if($isVerifiedItem)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold shrink-0">
                            <svg class="w-3 h-3 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            Terverifikasi
                        </span>
                    @elseif(!$isUnlockedItem)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-200/80 text-slate-500 text-[10px] font-semibold shrink-0">
                            <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            Terkunci
                        </span>
                    @elseif($buktiStatus === 'Ditolak')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold shrink-0">
                            Ditolak
                        </span>
                    @elseif($bukti && $bukti->file_bukti)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold shrink-0">
                            Menunggu Verifikasi
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-semibold shrink-0">
                            Belum Upload
                        </span>
                    @endif
                </div>

                @if($isUnlockedItem && $buktiStatus === 'Ditolak' && $bukti?->catatan_admin)
                <p class="text-[11px] text-rose-600 bg-rose-50 px-2.5 py-1.5 rounded-lg border border-rose-100">
                    Catatan Admin: {{ $bukti->catatan_admin }}
                </p>
                @endif

                <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-slate-100 text-[11px]">
                    <div>
                        @if($bukti && $bukti->file_bukti)
                            <a href="{{ route('kompetensi.bukti.download', $bukti->id) }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                </svg>
                                <span>Lihat Bukti</span>
                            </a>
                        @elseif(!$isUnlockedItem)
                            <span class="text-slate-400">Menunggu verifikasi standar #{{ $idx }}</span>
                        @else
                            <span class="text-slate-400">Belum ada file bukti</span>
                        @endif
                    </div>
                    @if(!$isVerifiedItem && $isUnlockedItem)
                    <button 
                        type="button" 
                        @click="openUpload({{ json_encode($skjItem) }})"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#091E3A] hover:bg-[#0e2c54] text-white font-bold transition-all cursor-pointer"
                    >
                        <svg class="w-3 h-3 stroke-[2.2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        <span>{{ $bukti && $bukti->file_bukti ? 'Upload Ulang' : 'Upload Bukti' }}</span>
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-xs text-slate-400 italic">Belum ada kewajiban standar kompetensi yang diinput oleh Administrator Kepegawaian.</p>
        @endif
        <p class="text-[10.5px] text-slate-400 italic pt-1">
            * Unggah bukti pemenuhan (sertifikat/SKP/portofolio) pada setiap butir di atas. Seluruh standar kompetensi yang ditentukan Admin wajib diverifikasi untuk menuntaskan Tahap 1.
        </p>

        <!-- Modal Upload Bukti SKJ Pegawai -->
        <div 
            x-show="uploadModalOpen" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
            style="display: none;"
        >
            <div @click.away="uploadModalOpen = false" class="bg-white rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-slate-100 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Unggah Bukti Pemenuhan SKJ</h3>
                        <p class="text-[11px] text-slate-400">Format PDF, JPG, atau PNG (maks. 5 MB)</p>
                    </div>
                    <button type="button" @click="uploadModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>
                <form method="POST" action="{{ route('kompetensi.bukti.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                    @csrf
                    <input type="hidden" name="standar_kompetensi" :value="uploadItem">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Standar Kompetensi</span>
                        <p class="font-semibold text-slate-800" x-text="uploadItem"></p>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">File Bukti (Sertifikat / SKP / Portofolio) *</label>
                        <input type="file" name="file_bukti" accept=".pdf,.jpg,.jpeg,.png" required class="w-full px-3 py-2 border border-slate-300 rounded-xl bg-white text-slate-700">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Keterangan Tambahan (Opsional)</label>
                        <textarea name="keterangan_pegawai" rows="2" placeholder="Contoh: Sertifikat Diklat Kearsipan Tahun 2026" class="w-full px-3 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-indigo-500"></textarea>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="uploadModalOpen = false" class="px-4 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold shadow-xs cursor-pointer">Kirim Bukti</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Riwayat Peningkatan Kompetensi Pegawai -->
    <div class="rounded-3xl bg-white p-5 sm:p-6 border border-slate-200/80 shadow-2xs space-y-3.5">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#091E3A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                </svg>
                <span class="text-xs sm:text-sm font-bold text-slate-800">Riwayat Peningkatan Kompetensi &amp; Diklat Saya</span>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold {{ $myJpProgress >= 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-100 text-sky-700' }}">
                    {{ $myRealisasiJp }} / {{ $myTargetJp }} JP ({{ $myJpProgress }}%)
                </span>
            </div>
        </div>

        @if(($myPeningkatanList ?? collect())->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 pt-1">
            @foreach($myPeningkatanList as $itemPeningkatan)
            <div class="p-3 rounded-xl bg-slate-50/70 border border-slate-200/70 flex items-start justify-between gap-2.5 text-xs">
                <div class="min-w-0 space-y-0.5">
                    <p class="font-bold text-slate-800 leading-snug">{{ $itemPeningkatan->nama_pelatihan }}</p>
                    <p class="text-[11px] text-slate-500">
                        {{ $itemPeningkatan->penyelenggara ?: 'Internal / Pusdiklat' }} &bull;
                        {{ $itemPeningkatan->tanggal_pelatihan ? \Carbon\Carbon::parse($itemPeningkatan->tanggal_pelatihan)->format('d M Y') : $itemPeningkatan->created_at->format('d M Y') }}
                    </p>
                    @if($itemPeningkatan->file_sertifikat)
                    <a href="{{ route('pengajuan.sertifikat', $itemPeningkatan->id) }}" target="_blank" class="inline-flex items-center gap-1 text-[10.5px] font-semibold text-indigo-600 hover:underline pt-0.5">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                        </svg>
                        <span>Lihat Sertifikat</span>
                    </a>
                    @endif
                </div>
                <div class="text-right shrink-0 space-y-1">
                    <span class="inline-block font-extrabold text-[#091E3A] bg-white border border-sky-200/80 px-2 py-0.5 rounded-lg text-[11px]">
                        +{{ $itemPeningkatan->jumlah_jp }} JP
                    </span>
                    <span class="block text-[10px] font-bold {{ $itemPeningkatan->status === 'Disetujui' ? 'text-emerald-600' : ($itemPeningkatan->status === 'Ditolak' ? 'text-rose-600' : 'text-amber-600') }}">
                        {{ $itemPeningkatan->status }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-xs text-slate-400 italic">Belum ada riwayat peningkatan kompetensi atau diklat yang tercatat.</p>
        @endif
    </div>

    <!-- Personal Monev & Development History Table (Only this Pegawai) -->
    <div class="rounded-2xl bg-white shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
            <div>
                <h3 class="text-sm sm:text-base font-bold text-slate-900">Hasil Pemantauan Kesenjangan & Rencana Pengembangan Pegawai</h3>
                <p class="text-[11px] sm:text-xs text-slate-400">Rekam resmi monev kompetensi berbasis SKJ untuk {{ $myPegawai->nama }} (NIP: {{ $myPegawai->nip }})</p>
            </div>
            <a href="{{ route('analisis.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-[#091E3A] bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                <span>Buka Halaman Kesenjangan</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 pl-4 sm:pl-6 pr-3">ID Monev</th>
                        <th class="py-3.5 px-3">Kompetensi Saat Ini</th>
                        <th class="py-3.5 px-3">Gap Kesenjangan</th>
                        <th class="py-3.5 px-3">Rencana Pengembangan</th>
                        <th class="py-3.5 px-3">Realisasi JP</th>
                        <th class="py-3.5 pl-3 pr-4 sm:pr-6 text-right">Status Hak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($myAnalisis as $item)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-4 pl-4 sm:pl-6 pr-3 font-mono font-semibold text-indigo-600 text-[11px] whitespace-nowrap">
                            {{ $item->id_monev }}
                        </td>
                        <td class="py-4 px-3 text-slate-700">
                            {{ $item->kompetensi_saat_ini }}
                        </td>
                        <td class="py-4 px-3">
                            <span class="text-rose-700 bg-rose-50 border border-rose-200 px-2 py-1 rounded-lg font-semibold inline-block">
                                {{ $item->gap_kesenjangan }}
                            </span>
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap font-medium text-slate-800">
                            {{ $item->rencana_pengembangan }}
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            <div class="w-24 sm:w-28 space-y-1">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-bold text-slate-800">{{ $item->jp_terealisasi }}/{{ $item->target_jp }} JP</span>
                                    <span class="text-[10px] text-slate-400">{{ $item->jp_progress }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full @if($item->jp_progress >= 100) bg-emerald-500 @elseif($item->jp_progress > 0) bg-indigo-600 @else bg-slate-300 @endif" style="width: {{ $item->jp_progress }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 pl-3 pr-4 sm:pr-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5 text-xs font-semibold
                                @if(str_contains($item->status, 'Memenuhi')) text-emerald-600
                                @elseif(str_contains($item->status, 'Proses')) text-indigo-600
                                @else text-rose-600 @endif">
                                @if(str_contains($item->status, 'Memenuhi'))
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                @elseif(str_contains($item->status, 'Proses'))
                                    <svg class="w-3.5 h-3.5 text-indigo-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                @elseif(str_contains($item->status, 'Kritis'))
                                    <svg class="w-4 h-4 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                        <line x1="12" y1="9" x2="12" y2="13" />
                                        <line x1="12" y1="17" x2="12.01" y2="17" />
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400">
                            Belum ada rekam asesmen kesenjangan untuk akun Anda. Hubungi tim kepegawaian BPVP Kendari.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Box Regulasi Hak 20 JP -->
    <div class="p-4 sm:p-5 rounded-2xl bg-sky-50/80 border border-sky-200/80 flex items-start gap-3.5 text-sky-900">
        <svg class="w-5 h-5 text-sky-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="16" x2="12" y2="12" />
            <line x1="12" y1="8" x2="12.01" y2="8" />
        </svg>
        <div class="text-xs leading-relaxed space-y-1">
            <p class="font-bold text-sky-950">Informasi Regulasi Hak Pengembangan Kompetensi ASN</p>
            <p class="text-sky-800">
                Sesuai dengan <strong>PP No. 11 Tahun 2017</strong> tentang Manajemen PNS dan <strong>Peraturan LAN No. 10 Tahun 2018</strong>, setiap Pegawai Negeri Sipil (PNS) berhak memperoleh pengembangan kompetensi paling sedikit <strong>20 (dua puluh) Jam Pelajaran (JP)</strong> dalam 1 (satu) tahun anggaran.
            </p>
        </div>
    </div>

    @else
    <!-- ================= ADMINISTRATOR FULL EXECUTIVE DASHBOARD ================= -->
    <!-- Welcome & Executive Summary Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-5 sm:p-8 text-white shadow-xl shadow-indigo-950/20 border border-slate-800">
        <!-- Abstract Glow & Blur Accents -->
        <div class="absolute -top-24 -right-24 w-72 sm:w-96 h-72 sm:h-96 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-60 sm:w-80 h-60 sm:h-80 bg-blue-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5 sm:gap-6">
            <div class="space-y-2">
                <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-white leading-tight">
                    Sistem Pemantauan Kesenjangan Aparatur (siPEKA)
                </h2>
                <p class="text-slate-300 text-xs sm:text-sm max-w-2xl leading-relaxed font-light">
                    Sistem informasi pemantauan kesenjangan kompetensi aparatur sipil negara berbasis Standar Kompetensi Jabatan (SKJ) dan pemenuhan hak pengembangan kompetensi minimal 20 JP per tahun.
                </p>
            </div>

            <!-- Action buttons (Responsive stack on mobile) -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="{{ route('analisis.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 text-xs font-bold text-white transition-all shadow-lg shadow-indigo-600/30 hover:scale-[1.02] text-center">
                    <svg class="w-4 h-4 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <span>Entri Analisis Kesenjangan</span>
                </a>
            </div>
        </div>

        <!-- Quick highlights bottom strip (Responsive 2x2 grid on mobile, 4 columns on tablet/desktop) -->
        <div class="relative z-10 mt-6 pt-5 border-t border-white/10 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 text-xs">
            <div>
                <span class="text-slate-400 block text-[10px] sm:text-[11px]">Unit Kerja Terdaftar</span>
                <span class="font-semibold text-slate-200">BPVP KENDARI</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] sm:text-[11px]">Regulasi Pelatihan</span>
                <span class="font-semibold text-slate-200">PP 11/2017 (Min. 20 JP/Thn)</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] sm:text-[11px]">Realisasi JP Akumulatif</span>
                <span class="font-semibold text-emerald-400">{{ $jpAchievementRate }}% dari Target</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] sm:text-[11px]">Rasio Kepatuhan Hak</span>
                <span class="font-semibold text-indigo-300">{{ $totalAnalisis > 0 ? round(($memenuhiHak / $totalAnalisis) * 100, 1) : 0 }}% Memenuhi</span>
            </div>
        </div>
    </div>

    <!-- 3 Overview Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
        <!-- Card 1: Total ASN -->
        <div class="group relative rounded-2xl bg-white p-4 sm:p-4.5 shadow-2xs hover:shadow-md border border-slate-200/80 transition-all duration-300 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $metrics['total_asn']['label'] }}</span>
                    <div class="text-blue-600 group-hover:scale-105 transition-transform shrink-0">
                        <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2.5 sm:mt-3 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $metrics['total_asn']['value'] }}</span>
                    <span class="text-xs font-bold text-emerald-600">
                        {{ $metrics['total_asn']['change'] }}
                    </span>
                </div>
                <p class="mt-1 text-[11px] sm:text-xs text-slate-400 font-medium">{{ $metrics['total_asn']['subtext'] }}</p>
            </div>
            <div class="mt-2.5 w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                <div class="bg-blue-600 h-full rounded-full" style="width: 100%"></div>
            </div>
        </div>

        <!-- Card 2: Asesmen Kesenjangan -->
        <div class="group relative rounded-2xl bg-white p-4 sm:p-4.5 shadow-2xs hover:shadow-md border border-slate-200/80 transition-all duration-300 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $metrics['total_analisis']['label'] }}</span>
                    <div class="text-indigo-600 group-hover:scale-105 transition-transform shrink-0">
                        <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2.5 sm:mt-3 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $metrics['total_analisis']['value'] }}</span>
                    <span class="text-xs font-bold text-indigo-600">
                        {{ $metrics['total_analisis']['change'] }}
                    </span>
                </div>
                <p class="mt-1 text-[11px] sm:text-xs text-slate-400 font-medium">{{ $metrics['total_analisis']['subtext'] }}</p>
            </div>
            <div class="mt-2.5 w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                <div class="bg-indigo-600 h-full rounded-full" style="width: {{ min(100, round(($totalAnalisis / max(1, $totalPegawai)) * 100)) }}%"></div>
            </div>
        </div>

        <!-- Card 3: Memenuhi Hak 20 JP -->
        <div class="group relative rounded-2xl bg-white p-4 sm:p-4.5 shadow-2xs hover:shadow-md border border-slate-200/80 transition-all duration-300 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $metrics['compliance_rate']['label'] }}</span>
                    <div class="text-emerald-600 group-hover:scale-105 transition-transform shrink-0">
                        <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2.5 sm:mt-3 flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $metrics['compliance_rate']['value'] }}</span>
                    <span class="text-xs font-bold text-emerald-600">
                        {{ $metrics['compliance_rate']['change'] }}
                    </span>
                </div>
                <p class="mt-1 text-[11px] sm:text-xs text-slate-400 font-medium">{{ $metrics['compliance_rate']['subtext'] }}</p>
            </div>
            <div class="mt-2.5 w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $totalAnalisis > 0 ? round(($memenuhiHak / $totalAnalisis) * 100) : 0 }}%"></div>
            </div>
        </div>
    </div>

    <!-- ================= PANEL KENDALI ALUR 4 TAHAPAN (CRUD TAHAPAN ASN SISI ADMIN) ================= -->
    <div 
        x-data="{
            pegawaiOptions: {{ json_encode($pegawaiOptions) }},
            selectedNip: '{{ !empty($initialSelectedNip) ? $initialSelectedNip : ($pegawaiOptions->first()['nip'] ?? '') }}',
            selectedPegawai: null,
            showSkjDrawer: false,
            editingSkj: false,
            skjEditItems: [],
            createModalOpen: false,
            editModalOpen: false,
            viewModalOpen: false,
            quickJpModalOpen: false,
            peningkatanModalOpen: false,
            rejectSkjModalOpen: false,
            rejectSkjItem: '',
            rejectSkjCatatan: '',
            activeStageTab: 1,
            formData: {
                id: null,
                nip: '',
                standar_kompetensi: '',
                kompetensi_saat_ini: '',
                gap_kesenjangan: '',
                rencana_pengembangan: 'Pelatihan Klasikal / Bimtek',
                target_jp: 20,
                jp_terealisasi: 0,
                status: 'Belum Memenuhi',
                catatan: ''
            },
            init() {
                if (this.pegawaiOptions.length > 0) {
                    this.onSelectPegawai(this.selectedNip || this.pegawaiOptions[0].nip);
                }
            },
            onSelectPegawai(nip) {
                this.selectedNip = nip;
                this.selectedPegawai = this.pegawaiOptions.find(p => p.nip === nip) || null;
                this.showSkjDrawer = false;
                this.editingSkj = false;
            },
            startEditSkj() {
                this.skjEditItems = this.selectedPegawai && this.selectedPegawai.skj_list && this.selectedPegawai.skj_list.length > 0
                    ? [...this.selectedPegawai.skj_list]
                    : [''];
                this.editingSkj = true;
            },
            addSkjItem() {
                this.skjEditItems.push('');
            },
            removeSkjItem(idx) {
                if (this.skjEditItems.length > 1) {
                    this.skjEditItems.splice(idx, 1);
                } else {
                    this.skjEditItems[0] = '';
                }
            },
            get joinedSkjString() {
                const items = this.skjEditItems.map(s => s.trim()).filter(Boolean);
                if (items.length === 1 && items[0].includes(',')) {
                    return '1. ' + items[0];
                }
                return items.join('\n');
            },
            isSkjVerified(item) {
                return Array.isArray(this.selectedPegawai?.skj_verifikasi) && this.selectedPegawai.skj_verifikasi.includes(item);
            },
            hasUploadedBukti(item) {
                return Boolean(this.selectedPegawai?.skj_buktis?.[item]?.has_file);
            },
            hasVerifiableSkj() {
                if (!this.selectedPegawai || !Array.isArray(this.selectedPegawai.skj_list)) return false;
                return this.selectedPegawai.skj_list.some(item => this.hasUploadedBukti(item) && !this.isSkjVerified(item));
            },
            async toggleVerifySkj(item) {
                if (!this.selectedPegawai) return;
                const res = await fetch(`{{ url('standar-kompetensi/pegawai') }}/${this.selectedPegawai.id}/verify`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ item })
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    this.selectedPegawai.skj_verifikasi = data.skj_verifikasi;
                    this.selectedPegawai.skj_verified_count = data.verified_count;
                    this.selectedPegawai.tahap1_verified = data.tahap1_verified;
                    this.selectedPegawai.skj_buktis = data.skj_buktis || this.selectedPegawai.skj_buktis;
                    this.selectedPegawai.tahap2_ready = data.tahap1_verified && this.selectedPegawai.has_analisis && !!this.selectedPegawai.analisis?.rencana_pengembangan;
                    this.selectedPegawai.tahap3_ready = data.tahap1_verified;
                    this.selectedPegawai.tahap4_completed = data.tahap1_verified && this.selectedPegawai.has_analisis && (this.selectedPegawai.realisasi_jp >= this.selectedPegawai.target_jp);
                } else if (data.message && typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'warning', title: 'Belum Bisa Diverifikasi', text: data.message });
                }
            },
            openRejectSkj(item) {
                this.rejectSkjItem = item;
                this.rejectSkjCatatan = this.selectedPegawai?.skj_buktis?.[item]?.catatan_admin || '';
                this.rejectSkjModalOpen = true;
            },
            async submitRejectSkj() {
                if (!this.selectedPegawai || !this.rejectSkjItem) return;
                const res = await fetch(`{{ url('standar-kompetensi/pegawai') }}/${this.selectedPegawai.id}/verify`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        item: this.rejectSkjItem,
                        action: 'reject',
                        catatan_admin: this.rejectSkjCatatan
                    })
                });
                if (res.ok) {
                    const data = await res.json();
                    this.selectedPegawai.skj_verifikasi = data.skj_verifikasi;
                    this.selectedPegawai.skj_verified_count = data.verified_count;
                    this.selectedPegawai.tahap1_verified = data.tahap1_verified;
                    this.selectedPegawai.skj_buktis = data.skj_buktis || this.selectedPegawai.skj_buktis;
                    this.rejectSkjModalOpen = false;
                }
            },
            async verifyAllSkj() {
                if (!this.selectedPegawai) return;
                const res = await fetch(`{{ url('standar-kompetensi/pegawai') }}/${this.selectedPegawai.id}/verify`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ verify_all: true })
                });
                if (res.ok) {
                    const data = await res.json();
                    this.selectedPegawai.skj_verifikasi = data.skj_verifikasi;
                    this.selectedPegawai.skj_verified_count = data.verified_count;
                    this.selectedPegawai.tahap1_verified = data.tahap1_verified;
                    this.selectedPegawai.skj_buktis = data.skj_buktis || this.selectedPegawai.skj_buktis;
                    this.selectedPegawai.tahap2_ready = data.tahap1_verified && this.selectedPegawai.has_analisis && !!this.selectedPegawai.analisis?.rencana_pengembangan;
                    this.selectedPegawai.tahap3_ready = data.tahap1_verified;
                    this.selectedPegawai.tahap4_completed = data.tahap1_verified && this.selectedPegawai.has_analisis && (this.selectedPegawai.realisasi_jp >= this.selectedPegawai.target_jp);
                }
            },
            modalSkjItems: [''],
            parseSkjToItems(raw) {
                if (!raw) return [''];
                if (/\r?\n/.test(raw)) {
                    const lines = raw.split(/\r?\n/).map(s => s.replace(/^\s*\d+\.\s*/, '').trim()).filter(Boolean);
                    return lines.length > 0 ? lines : [''];
                }
                if (/^\s*1\.\s+/.test(raw)) {
                    const cleaned = raw.replace(/^\s*1\.\s+/, '').trim();
                    return cleaned ? [cleaned] : [''];
                }
                const parts = raw.split(',').map(s => s.trim()).filter(Boolean);
                return parts.length > 0 ? parts : [''];
            },
            get joinedModalSkj() {
                const items = this.modalSkjItems.map(s => s.trim()).filter(Boolean);
                if (items.length === 1 && items[0].includes(',')) {
                    return '1. ' + items[0];
                }
                return items.join('\n');
            },
            addModalSkjItem() {
                this.modalSkjItems.push('');
            },
            removeModalSkjItem(idx) {
                if (this.modalSkjItems.length > 1) {
                    this.modalSkjItems.splice(idx, 1);
                } else {
                    this.modalSkjItems[0] = '';
                }
            },
            openCreate(nip) {
                const p = this.pegawaiOptions.find(item => item.nip === nip) || this.selectedPegawai;
                this.modalSkjItems = this.parseSkjToItems(p ? p.standar_kompetensi_jabatan : '');
                this.formData = {
                    id: null,
                    nip: p ? p.nip : '',
                    standar_kompetensi: this.joinedModalSkj,
                    kompetensi_saat_ini: '',
                    gap_kesenjangan: '',
                    rencana_pengembangan: 'Pelatihan Klasikal / Bimtek',
                    target_jp: 20,
                    jp_terealisasi: 0,
                    status: 'Belum Memenuhi',
                    catatan: ''
                };
                this.createModalOpen = true;
            },
            openEdit(stage = 1) {
                if (!this.selectedPegawai || !this.selectedPegawai.analisis) return;
                this.formData = Object.assign({}, this.selectedPegawai.analisis);
                this.modalSkjItems = this.parseSkjToItems(this.formData.standar_kompetensi);
                this.activeStageTab = stage;
                this.editModalOpen = true;
            },
            openView() {
                if (!this.selectedPegawai || !this.selectedPegawai.analisis) return;
                this.formData = Object.assign({}, this.selectedPegawai.analisis);
                this.modalSkjItems = this.parseSkjToItems(this.formData.standar_kompetensi);
                this.viewModalOpen = true;
            },
            openQuickJp() {
                if (!this.selectedPegawai || !this.selectedPegawai.analisis) return;
                this.formData = Object.assign({}, this.selectedPegawai.analisis);
                this.quickJpModalOpen = true;
            }
        }"
        class="rounded-3xl bg-white p-5 sm:p-6 lg:p-7 border border-slate-200/80 shadow-2xs space-y-5"
    >
        <!-- Selected ASN Info, Compact Selector & Quick CRUD Actions Strip -->
        <div class="p-3 sm:p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2.5 min-w-0 flex-1 basis-[280px]">
                <svg class="w-5 h-5 text-[#091E3A] stroke-[2] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
                <div class="min-w-0 flex-1 space-y-1">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <select 
                            x-model="selectedNip" 
                            @change="onSelectPegawai($event.target.value)"
                            aria-label="Pilih ASN BPVP Kendari"
                            class="w-full sm:w-auto max-w-[260px] pl-2.5 pr-6 py-1 text-xs font-bold text-slate-900 bg-white hover:bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all cursor-pointer truncate"
                        >
                            <template x-for="p in pegawaiOptions" :key="p.nip">
                                <option :value="p.nip" x-text="p.nama"></option>
                            </template>
                        </select>
                        <template x-if="selectedPegawai?.has_analisis">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">
                                <svg class="w-2.5 h-2.5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                Terasesmen
                            </span>
                        </template>
                        <template x-if="!selectedPegawai?.has_analisis">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 shrink-0">
                                <svg class="w-2.5 h-2.5 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                Belum Asesmen
                            </span>
                        </template>
                    </div>
                    <p class="text-[11px] text-slate-500 font-medium truncate">
                        NIP: <span class="font-mono font-semibold text-slate-700" x-text="selectedPegawai?.nip || '-'"></span> | <span class="text-slate-700 font-semibold" x-text="selectedPegawai?.jabatan || '-'"></span>
                    </p>
                </div>
            </div>

            <!-- Action Buttons for this ASN (Compact) -->
            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                <!-- When NO analisis yet: Button Create (Locked until all required SKJ verified) -->
                <template x-if="!selectedPegawai?.has_analisis">
                    <button 
                        type="button" 
                        :disabled="!selectedPegawai?.tahap1_verified"
                        @click="if (selectedPegawai?.tahap1_verified) openCreate(selectedPegawai?.nip)"
                        :title="!selectedPegawai?.tahap1_verified ? 'Verifikasi seluruh standar kompetensi yang ditentukan terlebih dahulu untuk lanjut ke Tahap 2' : 'Input Asesmen & Rencana Diklat (Tahap 2)'"
                        :class="!selectedPegawai?.tahap1_verified ? 'bg-slate-300 text-slate-500 cursor-not-allowed' : 'bg-[#091E3A] hover:bg-[#0e2c54] text-white cursor-pointer shadow-xs'"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold transition-all"
                    >
                        <svg x-show="selectedPegawai?.tahap1_verified" class="w-3 h-3 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <svg x-show="!selectedPegawai?.tahap1_verified" class="w-3 h-3 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <span x-text="selectedPegawai?.tahap1_verified ? 'Lanjut Tahap 2' : 'Tahap 2 Terkunci'"></span>
                    </button>
                </template>

                <!-- When HAS analisis: View Detail, Edit All, Delete -->
                <template x-if="selectedPegawai?.has_analisis">
                    <div class="flex items-center gap-1.5">
                        <button 
                            type="button" 
                            @click="openView()"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-800 hover:bg-sky-100 border border-sky-200/80 text-[11px] font-bold transition-all cursor-pointer"
                            title="Lihat Detail Rapor Kesenjangan"
                        >
                            <svg class="w-3 h-3 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <span>Rapor</span>
                        </button>

                        <button 
                            type="button" 
                            @click="openEdit(1)"
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200/80 text-[11px] font-bold transition-all cursor-pointer"
                            title="Edit Hasil Asesmen Lengkap"
                        >
                            <svg class="w-3 h-3 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            <span>Edit</span>
                        </button>

                        <form method="POST" :action="'{{ url('analisis') }}/' + (selectedPegawai?.analisis?.id || '')" onsubmit="return confirm('Hapus rekam asesmen kesenjangan ini?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit" 
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/80 text-[11px] font-bold transition-all cursor-pointer"
                                title="Hapus Rekam Monev"
                            >
                                <svg class="w-3 h-3 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="3 6 5 6 21 6" />
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </template>
            </div>
        </div>

        <!-- Kewajiban Kompetensi (SKJ) & Verifikasi Admin (Always Visible) -->
        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#091E3A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                    <span class="text-xs font-bold text-slate-800">Kewajiban Kompetensi (SKJ) untuk <strong x-text="selectedPegawai?.nama"></strong></span>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <span 
                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold"
                        :class="selectedPegawai?.tahap1_verified ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                    >
                        <span x-text="(selectedPegawai?.skj_verified_count || 0) + ' / ' + (selectedPegawai?.skj_list?.length || 0) + ' Standar Terverifikasi'"></span>
                    </span>
                    <span class="text-[11px] font-semibold text-slate-500">Jabatan: <strong class="text-slate-800" x-text="selectedPegawai?.jabatan"></strong></span>
                    <button 
                        type="button" 
                        x-show="!editingSkj && hasVerifiableSkj()"
                        @click="verifyAllSkj()"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        <span>Verifikasi Semua</span>
                    </button>
                    <button 
                        type="button" 
                        x-show="!editingSkj"
                        @click="startEditSkj()"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        <span>Edit / Input SKJ</span>
                    </button>
                </div>
            </div>

            <!-- Read-only & Admin Verification Checklist View -->
            <div x-show="!editingSkj" class="space-y-2.5">
                <template x-if="selectedPegawai?.skj_list && selectedPegawai?.skj_list.length > 0">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 pt-1">
                        <template x-for="(skjItem, idx) in selectedPegawai.skj_list" :key="idx">
                            <div 
                                class="flex flex-col justify-between gap-2 p-3 rounded-xl bg-white border text-xs transition-all"
                                :class="isSkjVerified(skjItem) ? 'border-emerald-200 bg-emerald-50/20' : (selectedPegawai?.skj_buktis?.[skjItem]?.status === 'Ditolak' ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200/70')"
                            >
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="flex items-start gap-2.5 min-w-0">
                                        <span 
                                            class="inline-flex items-center justify-center w-5 h-5 rounded-lg font-bold text-[10px] shrink-0 mt-0.5"
                                            :class="isSkjVerified(skjItem) ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800'"
                                            x-text="idx + 1"
                                        ></span>
                                        <div class="min-w-0">
                                            <span class="text-slate-700 font-medium leading-relaxed block" x-text="skjItem"></span>
                                            <template x-if="selectedPegawai?.skj_buktis?.[skjItem]?.keterangan_pegawai">
                                                <span class="text-[10.5px] text-slate-400 italic block mt-0.5" x-text="'Catatan ASN: ' + selectedPegawai.skj_buktis[skjItem].keterangan_pegawai"></span>
                                            </template>
                                            <template x-if="selectedPegawai?.skj_buktis?.[skjItem]?.status === 'Ditolak' && selectedPegawai?.skj_buktis?.[skjItem]?.catatan_admin">
                                                <span class="text-[10.5px] text-rose-600 block mt-0.5" x-text="'Ditolak: ' + selectedPegawai.skj_buktis[skjItem].catatan_admin"></span>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <template x-if="hasUploadedBukti(skjItem) || isSkjVerified(skjItem)">
                                            <div class="flex items-center gap-1">
                                                <button 
                                                    type="button" 
                                                    @click="toggleVerifySkj(skjItem)"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10.5px] font-bold transition-all cursor-pointer"
                                                    :class="isSkjVerified(skjItem) ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200/80' : 'bg-slate-100 text-slate-700 hover:bg-[#091E3A] hover:text-white'"
                                                    :title="isSkjVerified(skjItem) ? 'Batalkan verifikasi' : 'Verifikasi standar kompetensi ini'"
                                                >
                                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                        <polyline points="20 6 9 17 4 12" />
                                                    </svg>
                                                    <span x-text="isSkjVerified(skjItem) ? 'Terverifikasi' : 'Verifikasi'"></span>
                                                </button>
                                                <button 
                                                    type="button" 
                                                    x-show="!isSkjVerified(skjItem)"
                                                    @click="openRejectSkj(skjItem)"
                                                    class="inline-flex items-center px-2 py-1 rounded-lg text-[10.5px] font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/80 transition-all cursor-pointer"
                                                    title="Tolak bukti / minta perbaikan"
                                                >
                                                    Tolak
                                                </button>
                                            </div>
                                        </template>
                                        <template x-if="!hasUploadedBukti(skjItem) && !isSkjVerified(skjItem)">
                                            <span class="inline-flex items-center px-2 py-1 rounded-lg text-[10px] font-semibold bg-slate-100 text-slate-400">
                                                Menunggu Upload Bukti
                                            </span>
                                        </template>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between pt-1.5 border-t border-slate-100 text-[10.5px]">
                                    <template x-if="selectedPegawai?.skj_buktis?.[skjItem]?.has_file">
                                        <a 
                                            :href="selectedPegawai.skj_buktis[skjItem].download_url" 
                                            target="_blank"
                                            class="inline-flex items-center gap-1 font-bold text-indigo-600 hover:text-indigo-800 hover:underline"
                                        >
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <polyline points="14 2 14 8 20 8" />
                                            </svg>
                                            <span>Lihat Bukti Pegawai</span>
                                        </a>
                                    </template>
                                    <template x-if="!selectedPegawai?.skj_buktis?.[skjItem]?.has_file">
                                        <span class="text-slate-400">Belum ada file bukti dari pegawai</span>
                                    </template>
                                    <span 
                                        class="font-semibold"
                                        :class="{
                                            'text-emerald-600': isSkjVerified(skjItem),
                                            'text-rose-600': !isSkjVerified(skjItem) && selectedPegawai?.skj_buktis?.[skjItem]?.status === 'Ditolak',
                                            'text-amber-600': !isSkjVerified(skjItem) && selectedPegawai?.skj_buktis?.[skjItem]?.status === 'Menunggu Verifikasi',
                                            'text-slate-400': !isSkjVerified(skjItem) && !selectedPegawai?.skj_buktis?.[skjItem]
                                        }"
                                        x-text="isSkjVerified(skjItem) ? 'Terpenuhi' : (selectedPegawai?.skj_buktis?.[skjItem]?.status || 'Belum Upload')"
                                    ></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="!selectedPegawai?.skj_list || selectedPegawai?.skj_list.length === 0">
                    <p class="text-xs text-slate-400 italic">Belum ada kewajiban standar kompetensi yang diinput oleh Admin untuk pegawai ini.</p>
                </template>
                <p class="text-[10.5px] text-slate-500 italic" x-show="!selectedPegawai?.tahap1_verified">
                    * Seluruh standar kompetensi yang ditentukan oleh Admin wajib diverifikasi agar Tahap 1 tuntas dan membuka tahap selanjutnya.
                </p>
            </div>

            <!-- Inline Edit Form (Input Sendiri oleh Admin) -->
            <form x-show="editingSkj" method="POST" :action="`{{ url('standar-kompetensi/pegawai') }}/${selectedPegawai?.id}`" class="space-y-3 pt-1" style="display: none;">
                @csrf

                <div class="space-y-2">
                    <template x-for="(item, idx) in skjEditItems" :key="idx">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-sky-100 text-sky-800 font-bold text-[11px] shrink-0" x-text="idx + 1"></span>
                            <input 
                                type="text" 
                                name="skj_items[]"
                                x-model="skjEditItems[idx]" 
                                required 
                                placeholder="Input kewajiban standar kompetensi ASN..."
                                class="flex-1 px-3 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-slate-800"
                            >
                            <button 
                                type="button" 
                                @click="removeSkjItem(idx)"
                                class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                title="Hapus butir ini"
                            >
                                <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="3 6 5 6 21 6" />
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-200/60">
                    <div class="flex flex-wrap items-center gap-3">
                        <button 
                            type="button" 
                            @click="addSkjItem()"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-[#091E3A] border border-slate-300 text-xs font-bold transition-all cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            <span>Tambah Butir SKJ</span>
                        </button>
                        <label class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-600 cursor-pointer">
                            <input type="checkbox" name="sync_jabatan" value="1" class="rounded border-slate-300 text-[#091E3A] focus:ring-indigo-500">
                            <span>Terapkan juga ke semua pegawai jabatan <strong class="text-slate-700" x-text="selectedPegawai?.jabatan"></strong></span>
                        </label>
                    </div>

                    <div class="flex items-center gap-2">
                        <button 
                            type="button" 
                            @click="editingSkj = false"
                            class="px-3.5 py-1.5 rounded-xl bg-slate-200/70 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors cursor-pointer"
                        >
                            Batal
                        </button>
                        <button 
                            type="submit" 
                            class="px-4 py-1.5 rounded-xl bg-[#091E3A] hover:bg-[#0e2c54] text-white text-xs font-bold transition-all shadow-xs cursor-pointer"
                        >
                            Simpan Kewajiban SKJ
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Peningkatan Kompetensi Pegawai (Sisi Admin) -->
        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3.5">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#091E3A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                        <path d="M6 12v5c3 3 9 3 12 0v-5" />
                    </svg>
                    <span class="text-xs font-bold text-slate-800">Peningkatan Kompetensi ASN: <strong x-text="selectedPegawai?.nama"></strong></span>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <span 
                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold"
                        :class="(selectedPegawai?.jp_progress || 0) >= 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800'"
                        x-text="(selectedPegawai?.realisasi_jp || 0) + ' / ' + (selectedPegawai?.target_jp || 20) + ' JP (' + (selectedPegawai?.jp_progress || 0) + '%)'"
                    ></span>
                    <button 
                        type="button" 
                        @click="peningkatanModalOpen = true"
                        class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-[#091E3A] hover:bg-[#0e2c54] text-white text-[11px] font-bold transition-all shadow-xs cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <span>Catat Peningkatan Kompetensi</span>
                    </button>
                </div>
            </div>

            <!-- Progress bar JP pegawai -->
            <div class="w-full bg-slate-200/80 h-2 rounded-full overflow-hidden">
                <div 
                    class="h-full rounded-full transition-all duration-300"
                    :class="(selectedPegawai?.jp_progress || 0) >= 100 ? 'bg-emerald-500' : 'bg-[#091E3A]'"
                    :style="'width: ' + (selectedPegawai?.jp_progress || 0) + '%'"
                ></div>
            </div>

            <!-- Riwayat Diklat / Peningkatan Kompetensi Pegawai -->
            <template x-if="selectedPegawai?.peningkatan_list && selectedPegawai.peningkatan_list.length > 0">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                    <template x-for="item in selectedPegawai.peningkatan_list" :key="item.id">
                        <div class="p-3 rounded-xl bg-white border border-slate-200/70 flex items-start justify-between gap-2.5 text-xs">
                            <div class="min-w-0 space-y-0.5">
                                <p class="font-bold text-slate-800 leading-snug" x-text="item.nama_pelatihan"></p>
                                <p class="text-[11px] text-slate-500">
                                    <span x-text="item.penyelenggara"></span> &bull; <span x-text="item.tanggal_pelatihan"></span>
                                </p>
                                <template x-if="item.download_url">
                                    <a :href="item.download_url" target="_blank" class="inline-flex items-center gap-1 text-[10.5px] font-semibold text-indigo-600 hover:underline pt-0.5">
                                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                        </svg>
                                        <span>Lihat Sertifikat</span>
                                    </a>
                                </template>
                            </div>
                            <div class="text-right shrink-0 space-y-1">
                                <span class="inline-block font-extrabold text-[#091E3A] bg-sky-50 border border-sky-200/80 px-2 py-0.5 rounded-lg text-[11px]" x-text="'+' + item.jumlah_jp + ' JP'"></span>
                                <span 
                                    class="block text-[10px] font-bold"
                                    :class="item.status === 'Disetujui' ? 'text-emerald-600' : (item.status === 'Ditolak' ? 'text-rose-600' : 'text-amber-600')"
                                    x-text="item.status"
                                ></span>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
            <template x-if="!selectedPegawai?.peningkatan_list || selectedPegawai.peningkatan_list.length === 0">
                <p class="text-xs text-slate-400 italic">Belum ada catatan pelatihan atau peningkatan kompetensi untuk pegawai ini.</p>
            </template>
        </div>

        <!-- ================= MODAL: CATAT PENINGKATAN KOMPETENSI PEGAWAI (ADMIN) ================= -->
        <div 
            x-show="peningkatanModalOpen" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
            style="display: none;"
        >
            <div @click.away="peningkatanModalOpen = false" class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-slate-100 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Catat Peningkatan Kompetensi ASN</h3>
                        <p class="text-[11px] text-slate-400" x-text="selectedPegawai?.nama + ' (' + selectedPegawai?.nip + ')'"></p>
                    </div>
                    <button type="button" @click="peningkatanModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form method="POST" action="{{ route('peningkatan.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                    @csrf
                    <input type="hidden" name="nip" :value="selectedPegawai?.nip">

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Pelatihan / Diklat / Workshop *</label>
                        <input type="text" name="nama_pelatihan" required placeholder="Contoh: Diklat Metodologi Pelatihan Berbasis Kompetensi" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Penyelenggara</label>
                            <input type="text" name="penyelenggara" placeholder="Contoh: Pusdiklat Kemnaker / LAN RI" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Tanggal Pelatihan</label>
                            <input type="date" name="tanggal_pelatihan" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Jumlah Jam Pelajaran (JP) *</label>
                            <input type="number" name="jumlah_jp" value="20" min="1" max="500" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500 font-bold text-[#091E3A]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Sertifikat (Opsional, PDF/JPG/PNG)</label>
                            <input type="file" name="file_sertifikat" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-3 py-1.5 border border-slate-300 rounded-xl bg-white text-slate-700">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Catatan Administrator</label>
                        <input type="text" name="catatan_verifikator" placeholder="Opsional: Keterangan pemenuhan kompetensi" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="peningkatanModalOpen = false" class="px-4 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold shadow-xs cursor-pointer">Simpan Peningkatan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= MODAL: TOLAK / CATATAN REVISI BUKTI SKJ (ADMIN) ================= -->
        <div 
            x-show="rejectSkjModalOpen" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
            style="display: none;"
        >
            <div @click.away="rejectSkjModalOpen = false" class="bg-white rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-slate-100 text-xs">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Tolak / Minta Perbaikan Bukti SKJ</h3>
                        <p class="text-[11px] text-slate-400" x-text="selectedPegawai?.nama"></p>
                    </div>
                    <button type="button" @click="rejectSkjModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>
                <div class="mt-4 space-y-3.5">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Standar Kompetensi</span>
                        <p class="font-semibold text-slate-800" x-text="rejectSkjItem"></p>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Catatan Penolakan / Alasan Revisi *</label>
                        <textarea 
                            x-model="rejectSkjCatatan" 
                            rows="3" 
                            placeholder="Contoh: Sertifikat tidak terbaca atau belum sesuai jenjang kompetensi..."
                            class="w-full px-3 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-rose-500"
                        ></textarea>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="rejectSkjModalOpen = false" class="px-4 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold cursor-pointer">Batal</button>
                        <button type="button" @click="submitRejectSkj()" class="px-5 py-2 rounded-xl text-white bg-rose-600 hover:bg-rose-700 font-bold shadow-xs cursor-pointer">Tolak Bukti</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= MODAL: CREATE ASESMEN MONEV (TAHAP 1-4) ================= -->
        <div 
            x-show="createModalOpen" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
            style="display: none;"
        >
            <div 
                @click.away="createModalOpen = false" 
                class="bg-white rounded-3xl max-w-2xl w-full p-5 sm:p-7 shadow-2xl border border-slate-100 max-h-[92vh] overflow-y-auto"
            >
                <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-100">
                    <div>
                        <span class="inline-flex items-center gap-1 text-[10.5px] font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-full mb-1">
                            Alur Tahap 1 - Penetapan Awal
                        </span>
                        <h3 class="text-base font-bold text-slate-900">Entri Hasil Asesmen &amp; Kesenjangan ASN Baru</h3>
                        <p class="text-xs text-slate-400">Verifikasi standar SKJ dan penetapan rencana pengembangan 20 JP</p>
                    </div>
                    <button @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form method="POST" action="{{ route('analisis.store') }}" class="mt-4 space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Aparatur Sipil Negara (Pegawai BPVP Kendari) *</label>
                        <select 
                            name="nip" 
                            x-model="formData.nip" 
                            required 
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none font-semibold text-slate-800"
                        >
                            <option value="">-- Pilih Pegawai --</option>
                            <template x-for="p in pegawaiOptions" :key="p.nip">
                                <option :value="p.nip" x-text="p.nama + ' (' + p.jabatan + ') - NIP: ' + p.nip"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Tahap 1 Inputs -->
                    <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-3">
                        <div class="flex items-center gap-2 pb-1.5 border-b border-slate-200/60">
                            <span class="w-5 h-5 rounded-md bg-[#091E3A] text-white flex items-center justify-center font-bold text-[10px]">1</span>
                            <span class="font-bold text-slate-800">Tahap 1: Verifikasi SKJ &amp; Asesmen Gap</span>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Standar Kompetensi Jabatan (SKJ)</label>
                            <textarea class="hidden" name="standar_kompetensi" x-text="joinedModalSkj"></textarea>
                            <div class="space-y-2 p-2.5 rounded-xl bg-white border border-slate-200/80">
                                <template x-for="(skj, idx) in modalSkjItems" :key="idx">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-sky-100 text-sky-800 font-bold text-[11px] shrink-0" x-text="idx + 1"></span>
                                        <input type="text" x-model="modalSkjItems[idx]" readonly class="flex-1 px-3 py-1.5 text-xs bg-slate-50/60 border border-slate-200 rounded-xl text-slate-700 focus:outline-none">
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kompetensi Saat Ini (Hasil Asesmen) *</label>
                            <textarea 
                                name="kompetensi_saat_ini" 
                                x-model="formData.kompetensi_saat_ini"
                                required 
                                rows="2" 
                                placeholder="Contoh: Menguasai teknik instruksi dasar, perlu penguatan metodologi pelatihan lanjutan..." 
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-indigo-500"
                            ></textarea>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Identifikasi Gap Kesenjangan *</label>
                            <input 
                                type="text" 
                                name="gap_kesenjangan" 
                                x-model="formData.gap_kesenjangan"
                                required 
                                placeholder="Contoh: Diklat Metodologi Pelatihan Kerja BNSP Level 4" 
                                class="w-full px-3.5 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-indigo-500"
                            >
                        </div>
                    </div>

                    <!-- Tahap 2 & 3 Inputs -->
                    <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-3">
                        <div class="flex items-center gap-2 pb-1.5 border-b border-slate-200/60">
                            <span class="w-5 h-5 rounded-md bg-[#091E3A] text-white flex items-center justify-center font-bold text-[10px]">2</span>
                            <span class="font-bold text-slate-800">Tahap 2 &amp; 3: Rencana Diklat &amp; Target Realisasi JP</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Bentuk Pengembangan *</label>
                                <select name="rencana_pengembangan" x-model="formData.rencana_pengembangan" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-indigo-500">
                                    <option value="Pelatihan Klasikal / Bimtek">Pelatihan Klasikal / Bimtek</option>
                                    <option value="Pelatihan Non-Klasikal / E-learning">Pelatihan Non-Klasikal / E-learning</option>
                                    <option value="Magang / Praktek Kerja">Magang / Praktek Kerja Industri</option>
                                    <option value="Pelatihan Klasikal / Sertifikasi">Pelatihan Klasikal / Sertifikasi</option>
                                    <option value="Workshop / Seminar">Workshop / Seminar</option>
                                    <option value="Coaching & Mentoring">Coaching & Mentoring</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Target JP *</label>
                                <input type="number" name="target_jp" x-model="formData.target_jp" min="1" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">JP Terealisasi *</label>
                                <input type="number" name="jp_terealisasi" x-model="formData.jp_terealisasi" min="0" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-indigo-500">
                            </div>
                        </div>
                    </div>

                    <!-- Tahap 4 Inputs -->
                    <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-3">
                        <div class="flex items-center gap-2 pb-1.5 border-b border-slate-200/60">
                            <span class="w-5 h-5 rounded-md bg-[#091E3A] text-white flex items-center justify-center font-bold text-[10px]">4</span>
                            <span class="font-bold text-slate-800">Tahap 4: Status Kualifikasi &amp; Catatan Monev</span>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Status Kualifikasi *</label>
                            <select name="status" x-model="formData.status" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-indigo-500">
                                <option value="Memenuhi Hak 20 JP">Memenuhi Hak 20 JP</option>
                                <option value="Memenuhi Hak 100 JP">Memenuhi Hak 100 JP</option>
                                <option value="Belum Memenuhi">Belum Memenuhi</option>
                                <option value="Kesenjangan Kritis">Kesenjangan Kritis</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Catatan Tambahan / Keterangan</label>
                            <input type="text" name="catatan" x-model="formData.catatan" placeholder="Contoh: Terdaftar pada angkatan I Pusdiklat Kemnaker" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl bg-white focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 sm:pt-4 border-t border-slate-100">
                        <button type="button" @click="createModalOpen = false" class="px-4 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold transition-colors cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-all shadow-xs cursor-pointer">Simpan &amp; Verifikasi Tahap 1</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= MODAL: EDIT ASESMEN MONEV (TAHAP 1-4) ================= -->
        <div 
            x-show="editModalOpen" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
            style="display: none;"
        >
            <div 
                @click.away="editModalOpen = false" 
                class="bg-white rounded-3xl max-w-2xl w-full p-5 sm:p-7 shadow-2xl border border-slate-100 max-h-[92vh] overflow-y-auto"
            >
                <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="inline-flex items-center gap-1 text-[10.5px] font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-full">
                                Update Data Monev
                            </span>
                            <span class="text-xs font-mono font-bold text-slate-500" x-text="'ID: ' + formData.id_monev"></span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">Perbarui Alur 4 Tahapan ASN (<span x-text="selectedPegawai?.nama"></span>)</h3>
                    </div>
                    <button @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <!-- Tabs selector inside edit modal -->
                <div class="mt-3 flex items-center gap-1.5 border-b border-slate-200/80 pb-2 overflow-x-auto text-xs">
                    <button 
                        type="button" 
                        @click="activeStageTab = 1" 
                        class="px-3 py-1.5 rounded-lg font-bold transition-all cursor-pointer whitespace-nowrap"
                        :class="activeStageTab === 1 ? 'bg-[#091E3A] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    >
                        1. Verifikasi SKJ
                    </button>
                    <button 
                        type="button" 
                        @click="activeStageTab = 2" 
                        class="px-3 py-1.5 rounded-lg font-bold transition-all cursor-pointer whitespace-nowrap"
                        :class="activeStageTab === 2 ? 'bg-[#091E3A] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    >
                        2. Rencana Diklat
                    </button>
                    <button 
                        type="button" 
                        @click="activeStageTab = 3" 
                        class="px-3 py-1.5 rounded-lg font-bold transition-all cursor-pointer whitespace-nowrap"
                        :class="activeStageTab === 3 ? 'bg-[#091E3A] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    >
                        3. Realisasi JP
                    </button>
                    <button 
                        type="button" 
                        @click="activeStageTab = 4" 
                        class="px-3 py-1.5 rounded-lg font-bold transition-all cursor-pointer whitespace-nowrap"
                        :class="activeStageTab === 4 ? 'bg-[#091E3A] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    >
                        4. Rapor Akhir
                    </button>
                </div>

                <form :action="'{{ url('analisis') }}/' + formData.id" method="POST" class="mt-4 space-y-3.5 text-xs">
                    @csrf
                    @method('PUT')

                    <!-- Tab 1: Verifikasi SKJ & Gap -->
                    <div x-show="activeStageTab === 1" class="space-y-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1.5">Standar Kompetensi Jabatan (SKJ)</label>
                            <textarea class="hidden" name="standar_kompetensi" x-text="joinedModalSkj"></textarea>
                            <div class="space-y-2 p-2.5 rounded-xl bg-slate-50/80 border border-slate-200/80">
                                <template x-for="(skj, idx) in modalSkjItems" :key="idx">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-sky-100 text-sky-800 font-bold text-[11px] shrink-0" x-text="idx + 1"></span>
                                        <input type="text" x-model="modalSkjItems[idx]" readonly class="flex-1 px-3 py-1.5 text-xs bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none">
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kompetensi Saat Ini (Eksisting) *</label>
                            <textarea name="kompetensi_saat_ini" x-model="formData.kompetensi_saat_ini" required rows="2" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500"></textarea>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Identifikasi Gap Kesenjangan *</label>
                            <input type="text" name="gap_kesenjangan" x-model="formData.gap_kesenjangan" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Tab 2: Rencana Diklat -->
                    <div x-show="activeStageTab === 2" class="space-y-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Bentuk Pengembangan Kompetensi *</label>
                            <select name="rencana_pengembangan" x-model="formData.rencana_pengembangan" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                                <option value="Pelatihan Klasikal / Bimtek">Pelatihan Klasikal / Bimtek</option>
                                <option value="Pelatihan Non-Klasikal / E-learning">Pelatihan Non-Klasikal / E-learning</option>
                                <option value="Magang / Praktek Kerja">Magang / Praktek Kerja Industri</option>
                                <option value="Pelatihan Klasikal / Sertifikasi">Pelatihan Klasikal / Sertifikasi</option>
                                <option value="Workshop / Seminar">Workshop / Seminar</option>
                                <option value="Coaching & Mentoring">Coaching & Mentoring</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Target Jam Pelajaran (Hak Min. 20 JP) *</label>
                            <input type="number" name="target_jp" x-model="formData.target_jp" min="1" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Tab 3: Realisasi JP -->
                    <div x-show="activeStageTab === 3" class="space-y-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Jam Pelajaran (JP) Terealisasi Saat Ini *</label>
                            <input type="number" name="jp_terealisasi" x-model="formData.jp_terealisasi" min="0" required class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                            <p class="text-[11px] text-slate-400 mt-1">
                                Anda juga dapat menyetujui pengajuan klaim sertifikat secara otomatis pada menu <a href="{{ route('pengajuan.index') }}" class="text-[#091E3A] font-bold underline">Klaim Sertifikat JP</a>.
                            </p>
                        </div>
                    </div>

                    <!-- Tab 4: Rapor Akhir & Catatan -->
                    <div x-show="activeStageTab === 4" class="space-y-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Status Kualifikasi Monev *</label>
                            <select name="status" x-model="formData.status" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                                <option value="Memenuhi Hak 20 JP">Memenuhi Hak 20 JP</option>
                                <option value="Memenuhi Hak 100 JP">Memenuhi Hak 100 JP</option>
                                <option value="Belum Memenuhi">Belum Memenuhi</option>
                                <option value="Kesenjangan Kritis">Kesenjangan Kritis</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Catatan Monev Tambahan</label>
                            <input type="text" name="catatan" x-model="formData.catatan" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <span class="text-[11px] text-slate-400">siPEKA BPVP Kendari</span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="editModalOpen = false" class="px-4 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold transition-colors cursor-pointer">Batal</button>
                            <button type="submit" class="px-5 py-2 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-all shadow-xs cursor-pointer">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= MODAL: QUICK UPDATE REALISASI JP ================= -->
        <div 
            x-show="quickJpModalOpen" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
            style="display: none;"
        >
            <div 
                @click.away="quickJpModalOpen = false" 
                class="bg-white rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-slate-100 text-xs"
            >
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Update Realisasi JP (Tahap 3)</h3>
                        <p class="text-[11px] text-slate-400 font-mono" x-text="selectedPegawai?.nama + ' (' + selectedPegawai?.nip + ')'"></p>
                    </div>
                    <button @click="quickJpModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form :action="'{{ url('analisis') }}/' + formData.id" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <!-- Hidden fields to preserve other data -->
                    <input type="hidden" name="standar_kompetensi" :value="formData.standar_kompetensi">
                    <input type="hidden" name="kompetensi_saat_ini" :value="formData.kompetensi_saat_ini">
                    <input type="hidden" name="gap_kesenjangan" :value="formData.gap_kesenjangan">
                    <input type="hidden" name="rencana_pengembangan" :value="formData.rencana_pengembangan">
                    <input type="hidden" name="target_jp" :value="formData.target_jp">
                    <input type="hidden" name="status" :value="formData.status">
                    <input type="hidden" name="catatan" :value="formData.catatan">

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Realisasi Jam Pelajaran (JP) Saat Ini *</label>
                        <div class="flex items-center gap-2">
                            <input 
                                type="number" 
                                name="jp_terealisasi" 
                                x-model="formData.jp_terealisasi" 
                                min="0" 
                                required 
                                class="w-full px-3.5 py-2.5 text-base font-extrabold border border-slate-300 rounded-xl focus:outline-none focus:border-indigo-500 text-[#091E3A]"
                            >
                            <span class="text-sm font-bold text-slate-500" x-text="'/ ' + (formData.target_jp || 20) + ' JP'"></span>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-sky-50 border border-sky-100 text-sky-800 text-[11px]">
                        Target pemenuhan regulasi adalah <strong>20 JP per tahun</strong> (PP No. 11/2017 &amp; PerLAN No. 10/2018).
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="quickJpModalOpen = false" class="px-4 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold transition-colors cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-all shadow-xs cursor-pointer">Simpan JP</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= MODAL: VIEW DETAIL RAPOR MONEV ================= -->
        <div 
            x-show="viewModalOpen" 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
            style="display: none;"
        >
            <div 
                @click.away="viewModalOpen = false" 
                class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl border border-slate-100 max-h-[92vh] overflow-y-auto text-xs"
            >
                <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                    <div class="space-y-1">
                        <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-slate-100 text-[11px] font-bold text-slate-700">
                            <span class="font-mono" x-text="formData.id_monev || 'ID MONEV'"></span>
                        </div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Rapor Kesenjangan Kompetensi ASN</h3>
                        <p class="text-xs text-slate-400">Rekam pemantauan gap standar kompetensi jabatan dan hak 20 JP aparatur</p>
                    </div>
                    <button 
                        type="button" 
                        @click="viewModalOpen = false" 
                        class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                    >
                        <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <!-- ASN Identity Card -->
                <div class="mt-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aparatur Sipil Negara</span>
                        <p class="font-bold text-slate-900 text-sm" x-text="selectedPegawai?.nama"></p>
                        <p class="text-slate-500 font-mono text-[11px]" x-text="'NIP: ' + selectedPegawai?.nip"></p>
                    </div>
                    <div class="sm:text-right space-y-0.5">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jabatan &amp; Penugasan</span>
                        <p class="font-bold text-slate-800 text-xs" x-text="selectedPegawai?.jabatan"></p>
                        <p class="text-slate-500 text-[11px]" x-text="selectedPegawai?.unit_kerja || 'BPVP KENDARI'"></p>
                    </div>
                </div>

                <!-- 4-Stage Summary Badges in View Modal -->
                <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="block text-[10px] font-bold text-slate-400">Tahap 1</span>
                        <span class="font-bold text-emerald-700 text-[11px]">✓ SKJ Terverifikasi</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="block text-[10px] font-bold text-slate-400">Tahap 2</span>
                        <span class="font-bold text-indigo-700 text-[11px]">✓ Rencana Ditetapkan</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="block text-[10px] font-bold text-slate-400">Tahap 3</span>
                        <span class="font-bold text-blue-700 text-[11px]" x-text="(formData.jp_terealisasi || 0) + '/' + (formData.target_jp || 20) + ' JP'"></span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="block text-[10px] font-bold text-slate-400">Tahap 4</span>
                        <span class="font-bold text-[11px]" :class="{
                            'text-emerald-700': (formData.status || '').includes('Memenuhi'),
                            'text-amber-700': (formData.status || '') === 'Belum Memenuhi',
                            'text-rose-700': (formData.status || '') === 'Kesenjangan Kritis'
                        }" x-text="formData.status"></span>
                    </div>
                </div>

                <!-- Breakdown Info -->
                <div class="mt-4 space-y-3">
                    <div class="p-3.5 rounded-2xl border border-slate-100 bg-white space-y-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Standar Kompetensi Jabatan (SKJ)</span>
                        <div class="grid grid-cols-1 gap-1.5">
                            <template x-for="(skj, idx) in modalSkjItems" :key="idx">
                                <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50/80 border border-slate-100">
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-sky-100 text-sky-800 font-bold text-[10px] shrink-0" x-text="idx + 1"></span>
                                    <span class="text-xs text-slate-700 font-medium" x-text="skj || '-'"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="p-3.5 rounded-2xl border border-slate-100 bg-white">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Kompetensi Saat Ini (Eksisting)</span>
                        <p class="text-xs text-slate-700 leading-relaxed font-medium" x-text="formData.kompetensi_saat_ini || '-'"></p>
                    </div>
                    <div class="p-3.5 rounded-2xl border border-rose-100 bg-rose-50/30">
                        <span class="text-[10px] font-bold text-rose-500 uppercase tracking-wider block mb-1">Gap Kesenjangan Kompetensi</span>
                        <p class="text-xs font-semibold text-rose-700 leading-relaxed" x-text="formData.gap_kesenjangan || '-'"></p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-2xl border border-slate-100 bg-white space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Bentuk &amp; Rencana Diklat</span>
                        <p class="text-xs font-bold text-slate-800" x-text="formData.rencana_pengembangan || '-'"></p>
                        <p class="text-[11px] text-slate-400">Target Akselerasi Kompetensi</p>
                    </div>
                    <div class="p-3.5 rounded-2xl border border-slate-100 bg-white space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Realisasi &amp; Status Hak</span>
                        <div class="flex items-baseline gap-2">
                            <span class="text-base font-extrabold text-[#091E3A]" x-text="(formData.jp_terealisasi || 0) + ' / ' + (formData.target_jp || 20) + ' JP'"></span>
                            <span class="font-bold text-xs" :class="{
                                'text-emerald-600': (formData.status || '').includes('Memenuhi'),
                                'text-amber-600': (formData.status || '') === 'Belum Memenuhi',
                                'text-rose-600': (formData.status || '') === 'Kesenjangan Kritis'
                            }" x-text="formData.status"></span>
                        </div>
                    </div>
                </div>

                <template x-if="formData.catatan">
                    <div class="mt-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Catatan Monev Kepegawaian</span>
                        <p class="text-xs text-slate-600 italic" x-text="formData.catatan"></p>
                    </div>
                </template>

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
                        <button 
                            type="button" 
                            @click="viewModalOpen = false; openEdit(1)" 
                            class="px-4 py-2 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-colors shadow-xs cursor-pointer flex items-center gap-1.5"
                        >
                            <svg class="w-3.5 h-3.5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            <span>Edit Data Ini</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
        <!-- Main Chart: Realisasi Jam Pelajaran (JP) -->
        <div class="lg:col-span-2 rounded-2xl bg-white p-5 sm:p-6 shadow-2xs border border-slate-200/70 flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Distribusi Pemenuhan Jam Pelajaran (JP) Pegawai</h3>
                        <p class="text-[11px] sm:text-xs text-slate-400">Monitoring realisasi hak pengembangan kompetensi ASN BPVP Kendari</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Realisasi JP ({{ $jpAchievementRate }}%)
                        </span>
                    </div>
                </div>

                <!-- ApexChart Container -->
                <div class="mt-4 -ml-2 sm:-ml-3 overflow-hidden">
                    <div id="jpProgressChart" class="w-full h-64 sm:h-72"></div>
                </div>
            </div>

            <!-- Footer summary stats -->
            <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 text-center">
                <div class="p-2.5 rounded-xl bg-slate-50/70">
                    <span class="text-[11px] text-slate-400 font-medium">Memenuhi Hak 20 JP</span>
                    <p class="text-sm font-bold text-emerald-600">{{ $memenuhiHak }} Pegawai</p>
                </div>
                <div class="p-2.5 rounded-xl bg-slate-50/70">
                    <span class="text-[11px] text-slate-400 font-medium">Belum Memenuhi</span>
                    <p class="text-sm font-bold text-amber-600">{{ $belumMemenuhi }} Pegawai</p>
                </div>
                <div class="p-2.5 rounded-xl bg-slate-50/70">
                    <span class="text-[11px] text-slate-400 font-medium">Kesenjangan Kritis</span>
                    <p class="text-sm font-bold text-rose-600">{{ $kesenjanganKritis ?? 0 }} Pegawai</p>
                </div>
            </div>
        </div>

        <!-- Jabatan Distribution (1 column) -->
        <div class="rounded-2xl bg-white p-5 sm:p-6 shadow-2xs border border-slate-200/70 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Komposisi Jabatan ASN</h3>
                        <p class="text-[11px] sm:text-xs text-slate-400">BPVP Kendari (Total {{ $totalPegawai }} Pegawai)</p>
                    </div>
                    <a href="{{ route('pegawai.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">Semua &rarr;</a>
                </div>

                <div class="mt-4 space-y-2.5 sm:space-y-3">
                    @foreach($jabatanStats as $stat)
                    <div class="p-3 rounded-xl bg-slate-50/70 border border-slate-100 space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800 line-clamp-1 text-[11px] sm:text-xs">{{ $stat->jabatan }}</span>
                            <span class="font-semibold text-indigo-600 shrink-0 ml-2">{{ $stat->total }} Pegawai</span>
                        </div>
                        <div class="w-full bg-slate-200/80 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-indigo-600 h-full rounded-full" style="width: {{ round(($stat->total / max(1, $totalPegawai)) * 100) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick link to SKJ -->
            <div class="mt-5 p-3 rounded-xl bg-indigo-50/60 border border-indigo-100 flex items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-bold text-indigo-950">Standar Kompetensi</p>
                    <p class="text-[10px] sm:text-[11px] text-indigo-700">Tersedia untuk 22 jabatan di BPVP</p>
                </div>
                <a href="{{ route('kompetensi.index') }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold shadow-2xs hover:bg-indigo-700 transition-colors shrink-0">
                    Lihat SKJ
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Monitored ASN Data Table Section -->
    <div class="rounded-2xl bg-white shadow-2xs border border-slate-200/70 overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
            <div>
                <h3 class="text-sm sm:text-base font-bold text-slate-900">Hasil Pemantauan Kesenjangan Terkini</h3>
                <p class="text-[11px] sm:text-xs text-slate-400">Data hasil monev gap kompetensi pegawai BPVP Kendari</p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('analisis.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-colors">
                    <span>Lihat Semua Analisis ({{ $totalAnalisis }})</span>
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 pl-4 sm:pl-6 pr-3">ID Monev</th>
                        <th class="py-3.5 px-3">Pegawai / NIP</th>
                        <th class="py-3.5 px-3">Jabatan</th>
                        <th class="py-3.5 px-3">Gap Kesenjangan</th>
                        <th class="py-3.5 px-3">Rencana Pengembangan</th>
                        <th class="py-3.5 px-3">Capaian JP</th>
                        <th class="py-3.5 pl-3 pr-4 sm:pr-6 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($recentAnalisis as $item)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-4 pl-4 sm:pl-6 pr-3 font-mono font-semibold text-indigo-600 text-[11px] whitespace-nowrap">
                            {{ $item->id_monev }}
                        </td>
                        <td class="py-4 px-3">
                            <p class="font-bold text-slate-900">{{ $item->pegawai->nama ?? '-' }}</p>
                            <p class="text-[11px] text-slate-400 font-mono">{{ $item->nip }}</p>
                        </td>
                        <td class="py-4 px-3 text-slate-700 font-medium">
                            {{ $item->pegawai->jabatan ?? '-' }}
                        </td>
                        <td class="py-4 px-3">
                            <span class="text-slate-800 font-medium line-clamp-1 max-w-[200px]" title="{{ $item->gap_kesenjangan }}">
                                {{ $item->gap_kesenjangan }}
                            </span>
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md">
                                {{ $item->rencana_pengembangan }}
                            </span>
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            <div class="w-24 sm:w-28 space-y-1">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-bold text-slate-800">{{ $item->jp_terealisasi }}/{{ $item->target_jp }} JP</span>
                                    <span class="text-[10px] text-slate-400">{{ $item->jp_progress }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full @if($item->jp_progress >= 100) bg-emerald-500 @elseif($item->jp_progress > 0) bg-indigo-600 @else bg-slate-300 @endif" style="width: {{ $item->jp_progress }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 pl-3 pr-4 sm:pr-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5 text-xs font-semibold
                                @if(str_contains($item->status, 'Memenuhi')) text-emerald-600
                                @elseif(str_contains($item->status, 'Proses')) text-indigo-600
                                @else text-rose-600 @endif">
                                @if(str_contains($item->status, 'Memenuhi'))
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                @elseif(str_contains($item->status, 'Proses'))
                                    <svg class="w-3.5 h-3.5 text-indigo-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                @elseif(str_contains($item->status, 'Kritis'))
                                    <svg class="w-4 h-4 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                                        <line x1="12" y1="9" x2="12" y2="13" />
                                        <line x1="12" y1="17" x2="12.01" y2="17" />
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">
                            Belum ada riwayat asesmen tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
@if(empty($isPegawai))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var options = {
            series: [
                {
                    name: 'Target JP Kumulatif',
                    data: [20, 24, 20, 30, 40, 25, 20, 20]
                },
                {
                    name: 'Realisasi JP Tercapai',
                    data: [20, 12, 0, 30, 40, 0, 10, 20]
                }
            ],
            chart: {
                type: 'bar',
                height: 280,
                toolbar: { show: false },
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },
            colors: ['#cbd5e1', '#4f46e5'],
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '45%',
                    borderRadius: 6
                }
            },
            dataLabels: { enabled: false },
            xaxis: {
                categories: ['Instruktur 1', 'Kasubag', 'Instruktur 2', 'Kepala BPVP', 'Instruktur 3', 'Instruktur 4', 'Instruktur 5', 'Asesor Mutu'],
                labels: {
                    style: { colors: '#64748b', fontSize: '11px' }
                },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                title: { text: 'Jam Pelajaran (JP)', style: { color: '#94a3b8', fontSize: '11px' } },
                labels: {
                    style: { colors: '#64748b', fontSize: '11px' }
                }
            },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                markers: { radius: 12 }
            }
        };

        var chart = new ApexCharts(document.querySelector("#jpProgressChart"), options);
        chart.render();
    });
</script>
@endif
@endpush
