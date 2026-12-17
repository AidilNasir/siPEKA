@extends('layouts.app')

@section('title', 'Pemantauan Kesenjangan')
@section('header_title', 'Analisis & Pemantauan Kesenjangan ASN (Monev Gap)')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{
    createModalOpen: {{ request('nip') ? 'true' : 'false' }},
    editModalOpen: false,
    viewModalOpen: false,
    selectedPegawaiNip: '{{ request('nip', '') }}',
    pegawaiList: {{ json_encode($allPegawai) }},
    currentAnalisis: {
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
    skjItems: [''],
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
    get joinedSkjItems() {
        const items = this.skjItems.map(s => s.trim()).filter(Boolean);
        if (items.length === 1 && items[0].includes(',')) {
            return '1. ' + items[0];
        }
        return items.join('\n');
    },
    addSkjItem() {
        this.skjItems.push('');
    },
    removeSkjItem(idx) {
        if (this.skjItems.length > 1) {
            this.skjItems.splice(idx, 1);
        } else {
            this.skjItems[0] = '';
        }
    },
    onPegawaiChange(nip) {
        const found = this.pegawaiList.find(p => p.nip === nip);
        if (found) {
            this.skjItems = this.parseSkjToItems(found.standar_kompetensi_jabatan || '');
            this.currentAnalisis.standar_kompetensi = this.joinedSkjItems;
        } else {
            this.skjItems = [''];
            this.currentAnalisis.standar_kompetensi = '';
        }
    },
    openCreate() {
        this.currentAnalisis = {
            id: null,
            nip: this.selectedPegawaiNip || '',
            standar_kompetensi: '',
            kompetensi_saat_ini: '',
            gap_kesenjangan: '',
            rencana_pengembangan: 'Pelatihan Klasikal / Bimtek',
            target_jp: 20,
            jp_terealisasi: 0,
            status: 'Belum Memenuhi',
            catatan: ''
        };
        if (this.currentAnalisis.nip) {
            this.onPegawaiChange(this.currentAnalisis.nip);
        } else {
            this.skjItems = [''];
        }
        this.createModalOpen = true;
    },
    openEdit(item) {
        this.currentAnalisis = Object.assign({}, item);
        this.skjItems = this.parseSkjToItems(this.currentAnalisis.standar_kompetensi || '');
        this.editModalOpen = true;
    },
    openView(item) {
        this.currentAnalisis = Object.assign({}, item);
        this.skjItems = this.parseSkjToItems(this.currentAnalisis.standar_kompetensi || '');
        this.viewModalOpen = true;
    }
}" x-init="if (selectedPegawaiNip) { onPegawaiChange(selectedPegawaiNip); currentAnalisis.nip = selectedPegawaiNip; }">

    <!-- KPI Summary Cards (Compact, Balanced & Clean) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <!-- Card 1: Total Monev -->
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Hasil Monev</span>
                <div class="text-blue-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 14 14" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalEvaluated }}</p>
                <p class="text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">Rekam Asesmen Valid</p>
            </div>
        </div>

        <!-- Card 2: Memenuhi Hak -->
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Memenuhi Hak 20 JP</span>
                <div class="text-emerald-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 tracking-tight">{{ $totalMet }}</p>
                <p class="text-[11px] sm:text-xs text-emerald-600 font-semibold mt-0.5">{{ $totalEvaluated > 0 ? round(($totalMet / $totalEvaluated) * 100) : 0 }}% Tuntas Pelatihan</p>
            </div>
        </div>

        <!-- Card 3: Belum Memenuhi -->
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Belum Memenuhi</span>
                <div class="text-amber-500 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-600 tracking-tight">{{ $totalBelumMemenuhi }}</p>
                <p class="text-[11px] sm:text-xs text-amber-600 font-semibold mt-0.5">Perlu Pemenuhan JP</p>
            </div>
        </div>

        <!-- Card 4: Kesenjangan Kritis -->
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Kesenjangan Kritis</span>
                <div class="text-rose-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-rose-600 tracking-tight">{{ $totalKritis }}</p>
                <p class="text-[11px] sm:text-xs text-rose-600 font-semibold mt-0.5">Prioritas Intervensi</p>
            </div>
        </div>
    </div>

    @if(auth()->check() && auth()->user()->isPegawai())
    <!-- Quick ASN Personal Portal Banner for Pegawai -->
    <div class="p-3.5 sm:p-4 rounded-2xl bg-sky-50 border border-sky-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sky-950 shadow-2xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-[#091E3A] text-white flex items-center justify-center shrink-0 shadow-xs">
                <svg class="w-4 h-4 stroke-[2.2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                    <path d="M2 12h20" />
                </svg>
            </div>
            <div>
                <h4 class="text-xs sm:text-sm font-bold text-[#091E3A]">Pemantauan Kesenjangan ASN ({{ auth()->user()->name }})</h4>
                <p class="text-[11px] text-sky-700">Memuat rekam evaluasi gap kompetensi, standar SKJ, dan rekomendasi diklat ASN.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('pengajuan.index') }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all bg-[#091E3A] text-white shadow-sm hover:bg-[#0e2c54] flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
                <span>Klaim Sertifikat JP</span>
            </a>
        </div>
    </div>
    @endif

    <!-- Redesigned High-Fidelity Filter & Action Bar (Compact Font, Fits in 1 Row) -->
    <div class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_2px_12px_rgba(0,0,0,0.04)] p-3 sm:p-4">
        <form method="GET" action="{{ route('analisis.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
            <!-- Left Filters Group (Compact font & padding to fit in single line) -->
            <div class="flex-1 flex flex-wrap lg:flex-nowrap items-center gap-2 min-w-0">
                <!-- Search Input -->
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
                        placeholder="Cari ID, NIP, Nama ASN..." 
                        class="w-full pl-8 pr-2.5 py-2 text-[11.5px] font-medium bg-slate-50/70 hover:bg-slate-100/50 focus:bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all text-slate-800 placeholder-slate-400"
                    >
                </div>

                <!-- Status Filter Dropdown (Compact font) -->
                <div class="relative w-auto min-w-[140px] max-w-[165px] shrink-0">
                    <select 
                        name="status" 
                        onchange="this.form.submit()"
                        class="w-full pl-2.5 pr-7 py-2 text-[11.5px] font-semibold text-slate-700 bg-slate-50/70 hover:bg-slate-100/50 focus:bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all cursor-pointer truncate"
                    >
                        <option value="all">Semua Status Monev</option>
                        @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Rencana Filter Dropdown (Compact font) -->
                <div class="relative w-auto min-w-[170px] max-w-[210px] shrink-0">
                    <select 
                        name="rencana" 
                        onchange="this.form.submit()"
                        class="w-full pl-2.5 pr-7 py-2 text-[11.5px] font-semibold text-slate-700 bg-slate-50/70 hover:bg-slate-100/50 focus:bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all cursor-pointer truncate"
                    >
                        <option value="all">Semua Rencana Pengembangan</option>
                        @foreach($rencanaTypes as $rt)
                        <option value="{{ $rt }}" {{ request('rencana') === $rt ? 'selected' : '' }}>
                            {{ $rt }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Reset Filter Badge Button -->
                @if(request('search') || request('status') || request('rencana'))
                <a 
                    href="{{ route('analisis.index') }}" 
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

            <!-- Right CTA Button Group (Admin only) -->
            @if(auth()->check() && auth()->user()->isAdmin())
            <div class="shrink-0 flex items-center justify-end">
                <button 
                    type="button" 
                    @click="openCreate()"
                    class="h-[38px] px-3.5 whitespace-nowrap inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#091E3A] hover:bg-[#0e2c54] active:scale-[0.98] text-white text-[11.5px] font-bold shadow-md shadow-[#091E3A]/20 transition-all shrink-0 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <span>Input Asesmen Monev</span>
                </button>
            </div>
            @endif
        </form>
    </div>

    <!-- Analisis Kesenjangan Master Table (Scrollable on mobile/tablet) -->
    <div class="rounded-2xl bg-white shadow-[0_2px_12px_rgba(0,0,0,0.04)] border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[850px]">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-4 pl-4 sm:pl-6 pr-3">ID Monev</th>
                        <th class="py-4 px-3">Pegawai / NIP</th>
                        <th class="py-4 px-3">Standar Kompetensi Jabatan</th>
                        <th class="py-4 px-3">Kompetensi Saat Ini</th>
                        <th class="py-4 px-3">Gap Kesenjangan</th>
                        <th class="py-4 px-3">Rencana Pengembangan</th>
                        <th class="py-4 px-3">Target vs Realisasi</th>
                        <th class="py-4 px-3">Status</th>
                        <th class="py-4 pl-3 pr-4 sm:pr-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($analisisList as $item)
                    <tr class="{{ auth()->check() && auth()->user()->nip === $item->nip ? 'bg-sky-50/50' : 'hover:bg-slate-50/60' }} transition-colors group">
                        <!-- ID Monev -->
                        <td class="py-4 pl-4 sm:pl-6 pr-3 font-mono font-bold text-[#091E3A] text-[11px] whitespace-nowrap">
                            {{ $item->id_monev }}
                        </td>

                        <!-- Pegawai -->
                        <td class="py-4 px-3">
                            <p class="font-bold text-slate-900">{{ $item->pegawai->nama ?? '-' }}</p>
                            <p class="text-[11px] text-slate-400 font-mono">{{ $item->nip }}</p>
                            <span class="text-[10px] font-medium text-slate-500">{{ $item->pegawai->jabatan ?? '-' }}</span>
                        </td>

                        <!-- Standar Kompetensi -->
                        <td class="py-4 px-3">
                            <p class="text-slate-700 line-clamp-2 max-w-[200px]" title="{{ $item->standar_kompetensi }}">
                                {{ $item->standar_kompetensi ?? '-' }}
                            </p>
                        </td>

                        <!-- Kompetensi Saat Ini -->
                        <td class="py-4 px-3">
                            <p class="text-slate-600 line-clamp-2 max-w-[180px]" title="{{ $item->kompetensi_saat_ini }}">
                                {{ $item->kompetensi_saat_ini ?? '-' }}
                            </p>
                        </td>

                        <!-- Gap Kesenjangan -->
                        <td class="py-4 px-3">
                            <span class="font-semibold text-rose-700 bg-rose-50/80 border border-rose-100 px-2 py-1 rounded-lg block line-clamp-2 max-w-[180px]" title="{{ $item->gap_kesenjangan }}">
                                {{ $item->gap_kesenjangan }}
                            </span>
                        </td>

                        <!-- Rencana Pengembangan -->
                        <td class="py-4 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-700 bg-indigo-50/80 border border-indigo-100 px-2 py-0.5 rounded-md">
                                {{ $item->rencana_pengembangan }}
                            </span>
                        </td>

                        <!-- Target vs Realisasi JP -->
                        <td class="py-4 px-3 whitespace-nowrap">
                            <div class="w-24 sm:w-28 space-y-1">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-bold text-slate-800">{{ $item->jp_terealisasi }} / {{ $item->target_jp }} JP</span>
                                    <span class="text-[10px] text-slate-400">{{ $item->jp_progress }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full @if($item->jp_progress >= 100) bg-emerald-500 @elseif($item->jp_progress > 0) bg-[#091E3A] @else bg-slate-300 @endif" style="width: {{ $item->jp_progress }}%"></div>
                                </div>
                            </div>
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-3 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 text-xs font-semibold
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

                        <!-- Actions (Pure icons) -->
                        <td class="py-4 pl-3 pr-4 sm:pr-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <!-- View Detail Button (Pure SVG Icon) -->
                                <button 
                                    type="button"
                                    @click="openView({{ json_encode($item) }})"
                                    class="p-1.5 text-slate-400 hover:text-sky-600 transition-colors cursor-pointer"
                                    title="Lihat Detail Rapor Kesenjangan"
                                >
                                    <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>

                                @if(auth()->check() && auth()->user()->isAdmin())
                                <button 
                                    type="button"
                                    @click="openEdit({{ json_encode($item) }})"
                                    class="p-1.5 text-slate-400 hover:text-indigo-600 transition-colors cursor-pointer"
                                    title="Edit Analisis"
                                >
                                    <svg class="w-4 h-4 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </button>

                                <form method="POST" action="{{ route('analisis.destroy', $item->id) }}" onsubmit="return confirm('Hapus rekam analisis ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition-colors cursor-pointer" title="Hapus">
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
                        <td colspan="9" class="py-12 text-center text-slate-400">
                            Belum ada rekam analisis kesenjangan yang sesuai dengan kriteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 sm:px-6 py-4 bg-slate-50/70 border-t border-slate-100">
            {{ $analisisList->links() }}
        </div>
    </div>

    <!-- Modal: Input Asesmen Kesenjangan Baru (Responsive) -->
    <div 
        x-show="createModalOpen" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4"
        style="display: none;"
    >
        <div 
            @click.away="createModalOpen = false" 
            class="bg-white rounded-2xl max-w-2xl w-full p-5 sm:p-7 shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto"
        >
            <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Entri Hasil Analisis Kesenjangan ASN</h3>
                    <p class="text-xs text-slate-400">Monev pemantauan kompetensi dan rencana pengembangan 20 JP</p>
                </div>
                <button @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('analisis.store') }}" class="mt-4 space-y-3 sm:space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pilih ASN Pegawai BPVP Kendari *</label>
                    <select 
                        name="nip" 
                        x-model="currentAnalisis.nip" 
                        @change="onPegawaiChange($event.target.value)"
                        required 
                        class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none"
                    >
                        <option value="">-- Pilih Pegawai --</option>
                        <template x-for="p in pegawaiList" :key="p.nip">
                            <option :value="p.nip" x-text="p.nama + ' (' + p.jabatan + ') - NIP: ' + p.nip"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Standar Kompetensi Jabatan (SKJ yang disyaratkan)</label>
                    <textarea class="hidden" name="standar_kompetensi" x-text="joinedSkjItems"></textarea>
                    <div class="space-y-2 p-3 rounded-xl bg-slate-50/80 border border-slate-200/80">
                        <template x-for="(skj, idx) in skjItems" :key="idx">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-sky-100 text-sky-800 font-bold text-[11px] shrink-0" x-text="idx + 1"></span>
                                <input 
                                    type="text" 
                                    x-model="skjItems[idx]" 
                                    readonly
                                    placeholder="Otomatis terisi dari kewajiban SKJ pegawai..."
                                    class="flex-1 px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none"
                                >
                            </div>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kompetensi Saat Ini (Hasil Asesmen) *</label>
                    <textarea 
                        name="kompetensi_saat_ini" 
                        required 
                        rows="2" 
                        placeholder="Contoh: Menguasai teknik instruksi dasar, perlu penguatan metodologi pelatihan lanjutan..." 
                        class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none"
                    ></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Identifikasi Gap Kesenjangan *</label>
                    <input 
                        type="text" 
                        name="gap_kesenjangan" 
                        required 
                        placeholder="Contoh: Diklat Metodologi Pelatihan Kerja BNSP Level 4" 
                        class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Bentuk Pengembangan *</label>
                        <select name="rencana_pengembangan" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                            <option value="Pelatihan Klasikal / Bimtek">Pelatihan Klasikal / Bimtek</option>
                            <option value="Pelatihan Non-Klasikal / E-learning">Pelatihan Non-Klasikal / E-learning</option>
                            <option value="Magang / Praktek Kerja">Magang / Praktek Kerja Industri</option>
                            <option value="Pelatihan Klasikal / Sertifikasi">Pelatihan Klasikal / Sertifikasi</option>
                            <option value="Workshop / Seminar">Workshop / Seminar</option>
                            <option value="Coaching & Mentoring">Coaching & Mentoring</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Target JP (Hak Min. 20 JP) *</label>
                        <input type="number" name="target_jp" value="20" min="1" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">JP Terealisasi (Saat Ini) *</label>
                        <input type="number" name="jp_terealisasi" value="0" min="0" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Tambahan / Keterangan</label>
                    <input type="text" name="catatan" placeholder="Contoh: Terdaftar pada angkatan I Pusdiklat Kemnaker" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 sm:pt-4 border-t border-slate-100">
                    <button type="button" @click="createModalOpen = false" class="px-4 py-2.5 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-all shadow-xs">Simpan Hasil Monev</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Asesmen Kesenjangan (Responsive) -->
    <div 
        x-show="editModalOpen" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4"
        style="display: none;"
    >
        <div 
            @click.away="editModalOpen = false" 
            class="bg-white rounded-2xl max-w-2xl w-full p-5 sm:p-7 shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto"
        >
            <div class="flex items-center justify-between pb-3 sm:pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Perbarui Rekam Monev Kesenjangan</h3>
                    <p class="text-xs text-slate-400 font-mono" x-text="'ID: ' + currentAnalisis.id_monev + ' | NIP: ' + currentAnalisis.nip"></p>
                </div>
                <button @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form :action="'{{ url('analisis') }}/' + currentAnalisis.id" method="POST" class="mt-4 space-y-3 sm:space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Standar Kompetensi Jabatan</label>
                    <textarea class="hidden" name="standar_kompetensi" x-text="joinedSkjItems"></textarea>
                    <div class="space-y-2 p-3 rounded-xl bg-slate-50/80 border border-slate-200/80">
                        <template x-for="(skj, idx) in skjItems" :key="idx">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-sky-100 text-sky-800 font-bold text-[11px] shrink-0" x-text="idx + 1"></span>
                                <input 
                                    type="text" 
                                    x-model="skjItems[idx]" 
                                    readonly
                                    class="flex-1 px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none"
                                >
                            </div>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kompetensi Saat Ini *</label>
                    <textarea name="kompetensi_saat_ini" x-model="currentAnalisis.kompetensi_saat_ini" required rows="2" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Gap Kesenjangan *</label>
                    <input type="text" name="gap_kesenjangan" x-model="currentAnalisis.gap_kesenjangan" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Bentuk Pengembangan *</label>
                        <select name="rencana_pengembangan" x-model="currentAnalisis.rencana_pengembangan" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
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
                        <input type="number" name="target_jp" x-model="currentAnalisis.target_jp" min="1" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">JP Terealisasi *</label>
                        <input type="number" name="jp_terealisasi" x-model="currentAnalisis.jp_terealisasi" min="0" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status Kualifikasi *</label>
                    <select name="status" x-model="currentAnalisis.status" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                        <option value="Memenuhi Hak 20 JP">Memenuhi Hak 20 JP</option>
                        <option value="Memenuhi Hak 100 JP">Memenuhi Hak 100 JP</option>
                        <option value="Belum Memenuhi">Belum Memenuhi</option>
                        <option value="Kesenjangan Kritis">Kesenjangan Kritis</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                    <input type="text" name="catatan" x-model="currentAnalisis.catatan" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 sm:pt-4 border-t border-slate-100">
                    <button type="button" @click="editModalOpen = false" class="px-4 py-2.5 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-all shadow-xs">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: View Detail Asesmen Kesenjangan (Read-Only, Clean Executive Design) -->
    <div 
        x-show="viewModalOpen" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
        style="display: none;"
    >
        <div 
            @click.away="viewModalOpen = false" 
            class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl border border-slate-100 max-h-[92vh] overflow-y-auto text-xs"
        >
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                <div class="space-y-1">
                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-slate-100 text-[11px] font-bold text-slate-700">
                        <span class="font-mono" x-text="currentAnalisis.id_monev || 'ID MONEV'"></span>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Rapor Kesenjangan Kompetensi ASN</h3>
                    <p class="text-xs text-slate-400">Rekam pemantauan gap standar kompetensi jabatan dan hak 20 JP aparatur</p>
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

            <!-- Profile Summary Box -->
            <div class="mt-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aparatur Sipil Negara</span>
                    <p class="font-bold text-slate-900 text-sm" x-text="currentAnalisis.pegawai ? currentAnalisis.pegawai.nama : (pegawaiList.find(p => p.nip === currentAnalisis.nip)?.nama || currentAnalisis.nip)"></p>
                    <p class="text-slate-500 font-mono text-[11px]" x-text="'NIP: ' + currentAnalisis.nip"></p>
                </div>
                <div class="sm:text-right space-y-0.5">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jabatan &amp; Penugasan</span>
                    <p class="font-bold text-slate-800 text-xs" x-text="currentAnalisis.pegawai ? currentAnalisis.pegawai.jabatan : (pegawaiList.find(p => p.nip === currentAnalisis.nip)?.jabatan || '-')"></p>
                    <p class="text-slate-500 text-[11px]" x-text="currentAnalisis.pegawai ? currentAnalisis.pegawai.unit_kerja : (pegawaiList.find(p => p.nip === currentAnalisis.nip)?.unit_kerja || 'BPVP KENDARI')"></p>
                </div>
            </div>

            <!-- 4-Stage Stepper Cards Inside Detail Modal (Figma-grade Matching Stepper) -->
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <!-- Tahap 1 Card -->
                <div class="p-3 rounded-2xl border bg-emerald-50/50 border-emerald-200 flex flex-col justify-between text-left">
                    <div class="flex items-center justify-between mb-1">
                        <span class="w-5 h-5 rounded-md bg-emerald-600 text-white font-black text-[10px] flex items-center justify-center">1</span>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded-full">✓ Tuntas</span>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-900 text-[11px]">Tahap 1: SKJ</h5>
                        <p class="text-[10px] text-slate-500">Terverifikasi Admin</p>
                    </div>
                </div>

                <!-- Tahap 2 Card -->
                <div class="p-3 rounded-2xl border bg-emerald-50/50 border-emerald-200 flex flex-col justify-between text-left">
                    <div class="flex items-center justify-between mb-1">
                        <span class="w-5 h-5 rounded-md bg-[#091E3A] text-white font-black text-[10px] flex items-center justify-center">2</span>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded-full">✓ Ditetapkan</span>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-900 text-[11px]">Tahap 2: Diklat</h5>
                        <p class="text-[10px] text-slate-500 truncate" x-text="currentAnalisis.rencana_pengembangan || '-'"></p>
                    </div>
                </div>

                <!-- Tahap 3 Card -->
                <div 
                    class="p-3 rounded-2xl border flex flex-col justify-between text-left"
                    :class="(currentAnalisis.jp_terealisasi >= currentAnalisis.target_jp && currentAnalisis.target_jp > 0) ? 'bg-emerald-50/50 border-emerald-200' : 'bg-sky-50/50 border-sky-200'"
                >
                    <div class="flex items-center justify-between mb-1">
                        <span 
                            class="w-5 h-5 rounded-md text-white font-black text-[10px] flex items-center justify-center"
                            :class="(currentAnalisis.jp_terealisasi >= currentAnalisis.target_jp && currentAnalisis.target_jp > 0) ? 'bg-emerald-600' : 'bg-blue-600'"
                        >3</span>
                        <span 
                            class="text-[10px] font-bold px-1.5 py-0.5 rounded-full"
                            :class="(currentAnalisis.jp_terealisasi >= currentAnalisis.target_jp && currentAnalisis.target_jp > 0) ? 'text-emerald-700 bg-emerald-100' : 'text-sky-700 bg-sky-100'"
                            x-text="Math.min(100, Math.round(((currentAnalisis.jp_terealisasi || 0) / (currentAnalisis.target_jp || 20)) * 100)) + '%'"
                        ></span>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-900 text-[11px]">Tahap 3: Bukti JP</h5>
                        <p class="text-[10px] text-slate-500 font-mono" x-text="(currentAnalisis.jp_terealisasi || 0) + '/' + (currentAnalisis.target_jp || 20) + ' JP'"></p>
                    </div>
                </div>

                <!-- Tahap 4 Card -->
                <div 
                    class="p-3 rounded-2xl border flex flex-col justify-between text-left"
                    :class="(currentAnalisis.status || '').includes('Memenuhi') ? 'bg-emerald-50/50 border-emerald-200' : 'bg-slate-50 border-slate-200'"
                >
                    <div class="flex items-center justify-between mb-1">
                        <span 
                            class="w-5 h-5 rounded-md text-white font-black text-[10px] flex items-center justify-center"
                            :class="(currentAnalisis.status || '').includes('Memenuhi') ? 'bg-emerald-600' : 'bg-slate-400'"
                        >4</span>
                        <span 
                            class="text-[10px] font-bold px-1.5 py-0.5 rounded-full"
                            :class="{
                                'text-emerald-700 bg-emerald-100': (currentAnalisis.status || '').includes('Memenuhi'),
                                'text-amber-700 bg-amber-100': (currentAnalisis.status || '') === 'Belum Memenuhi',
                                'text-rose-700 bg-rose-100': (currentAnalisis.status || '') === 'Kesenjangan Kritis'
                            }"
                            x-text="(currentAnalisis.status || '').includes('Memenuhi') ? '✓ Tuntas' : 'Monev'"
                        ></span>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-900 text-[11px]">Tahap 4: Rapor</h5>
                        <p class="text-[10px] font-semibold truncate" :class="{
                            'text-emerald-700': (currentAnalisis.status || '').includes('Memenuhi'),
                            'text-amber-700': (currentAnalisis.status || '') === 'Belum Memenuhi',
                            'text-rose-700': (currentAnalisis.status || '') === 'Kesenjangan Kritis'
                        }" x-text="currentAnalisis.status || '-'"></p>
                    </div>
                </div>
            </div>

            <!-- Kompetensi & Gap Breakdown -->
            <div class="mt-4 space-y-3">
                <!-- SKJ -->
                <div class="p-3.5 rounded-2xl border border-slate-100 bg-white space-y-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Standar Kompetensi Jabatan (SKJ)</span>
                    <div class="grid grid-cols-1 gap-1.5">
                        <template x-for="(skj, idx) in skjItems" :key="idx">
                            <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50/80 border border-slate-100">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-sky-100 text-sky-800 font-bold text-[10px] shrink-0" x-text="idx + 1"></span>
                                <span class="text-xs text-slate-700 font-medium" x-text="skj || '-'"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Kompetensi Eksisting -->
                <div class="p-3.5 rounded-2xl border border-slate-100 bg-white">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Kompetensi Saat Ini (Eksisting)</span>
                    <p class="text-xs text-slate-700 leading-relaxed font-medium" x-text="currentAnalisis.kompetensi_saat_ini || '-'"></p>
                </div>

                <!-- Gap Kesenjangan -->
                <div class="p-3.5 rounded-2xl border border-rose-100 bg-rose-50/30">
                    <span class="text-[10px] font-bold text-rose-500 uppercase tracking-wider block mb-1">Gap Kesenjangan Kompetensi</span>
                    <p class="text-xs font-semibold text-rose-700 leading-relaxed" x-text="currentAnalisis.gap_kesenjangan || '-'"></p>
                </div>
            </div>

            <!-- Rencana & Realisasi 20 JP Grid -->
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3.5 rounded-2xl border border-slate-100 bg-white space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Rencana &amp; Metode Pelatihan</span>
                    <p class="text-xs font-bold text-slate-800" x-text="currentAnalisis.rencana_pengembangan || '-'"></p>
                    <p class="text-[11px] text-slate-400">Target Akselerasi Kompetensi</p>
                </div>

                <div class="p-3.5 rounded-2xl border border-slate-100 bg-white space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Realisasi &amp; Status Hak</span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-base font-extrabold text-[#091E3A]" x-text="(currentAnalisis.jp_terealisasi || 0) + ' / ' + (currentAnalisis.target_jp || 20) + ' JP'"></span>
                        <span class="font-bold text-xs" :class="{
                            'text-emerald-600': (currentAnalisis.status || '').includes('Memenuhi'),
                            'text-amber-600': (currentAnalisis.status || '') === 'Belum Memenuhi',
                            'text-rose-600': (currentAnalisis.status || '') === 'Kesenjangan Kritis'
                        }" x-text="currentAnalisis.status"></span>
                    </div>
                    <p class="text-[11px] text-slate-400" x-text="'Persentase Capaian: ' + Math.min(100, Math.round(((currentAnalisis.jp_terealisasi || 0) / (currentAnalisis.target_jp || 20)) * 100)) + '%'"></p>
                </div>
            </div>

            <!-- Catatan Monev -->
            <template x-if="currentAnalisis.catatan">
                <div class="mt-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Catatan Monev Kepegawaian</span>
                    <p class="text-xs text-slate-600 italic" x-text="currentAnalisis.catatan"></p>
                </div>
            </template>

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
                        @click="viewModalOpen = false; openEdit(currentAnalisis)" 
                        class="px-4 py-2 rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 font-bold transition-colors shadow-xs cursor-pointer flex items-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        <span>Edit Data Ini</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
