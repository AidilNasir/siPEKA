@extends('layouts.app')

@section('title', 'Pemenuhan Hak 20 JP')
@section('header_title', 'Monitoring Rencana Pengembangan & Hak 20 JP ASN')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto" x-data="{
    updateModalOpen: false,
    currentId: null,
    currentNip: '',
    currentNama: '',
    currentJp: 0,
    currentTarget: 20,
    openUpdate(id, nip, nama, currentJp, target) {
        this.currentId = id;
        this.currentNip = nip;
        this.currentNama = nama;
        this.currentJp = currentJp;
        this.currentTarget = target;
        this.updateModalOpen = true;
    }
}">

    <!-- Top KPI Cards (Compact, Balanced & Clean) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <!-- Card 1: Target Akumulasi JP -->
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Target Akumulasi JP</span>
                <div class="text-slate-400 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalTargetJp }} <span class="text-xs font-medium text-slate-400">JP</span></p>
                <p class="text-[11px] sm:text-xs text-slate-400 font-medium mt-0.5">Standar 20 JP/ASN/Tahun</p>
            </div>
        </div>

        <!-- Card 2: Realisasi Jam Pelajaran -->
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Realisasi Jam Pelajaran</span>
                <div class="text-indigo-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-[#091E3A] tracking-tight">{{ $totalRealisasiJp }} <span class="text-xs font-medium text-slate-400">JP</span></p>
                <p class="text-[11px] sm:text-xs text-indigo-600 font-bold mt-0.5">{{ $avgProgress }}% Tercapai</p>
            </div>
        </div>

        <!-- Card 3: Tuntas Hak Min. 20 JP -->
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Tuntas Hak Min. 20 JP</span>
                <div class="text-emerald-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 tracking-tight">{{ $completedCount }} <span class="text-xs font-medium text-slate-400">ASN</span></p>
                <p class="text-[11px] sm:text-xs text-emerald-600 font-semibold mt-0.5">{{ $totalPlans > 0 ? round(($completedCount / $totalPlans) * 100) : 0 }}% Telah Memenuhi</p>
            </div>
        </div>

        <!-- Card 4: Belum Ada Realisasi -->
        <div class="rounded-2xl bg-white p-4 sm:p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-xs transition-all flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Belum Ada Realisasi</span>
                <div class="text-amber-600 shrink-0">
                    <svg class="w-5 h-5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-600 tracking-tight">{{ $zeroCount }} <span class="text-xs font-medium text-slate-400">ASN</span></p>
                <p class="text-[11px] sm:text-xs text-amber-600 font-semibold mt-0.5">Perlu Penjadwalan Diklat</p>
            </div>
        </div>
    </div>

    <!-- Metode Pelatihan Breakdown Strip (Responsive) -->
    <div class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 shadow-[0_2px_8px_rgba(0,0,0,0.03)]">
        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Distribusi Metode Pelatihan Vokasi (Monev)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
            @foreach($trainingTypes as $type)
            <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100 space-y-1">
                <span class="font-bold text-slate-800 line-clamp-1" title="{{ $type->rencana_pengembangan }}">{{ $type->rencana_pengembangan }}</span>
                <div class="flex items-center justify-between text-slate-500 text-[11px]">
                    <span>{{ $type->count }} Pegawai</span>
                    <span class="font-bold text-[#091E3A]">{{ $type->total_jp ?? 0 }} JP Terealisasi</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @if(auth()->check() && auth()->user()->isPegawai())
    <!-- Quick ASN Personal Portal Banner for Pegawai -->
    <div class="p-3.5 sm:p-4 rounded-2xl bg-sky-50 border border-sky-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sky-950 shadow-2xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-[#091E3A] text-white flex items-center justify-center shrink-0 shadow-xs">
                <svg class="w-4 h-4 stroke-[2.2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                </svg>
            </div>
            <div>
                <h4 class="text-xs sm:text-sm font-bold text-[#091E3A]">Pemantauan Hak 20 JP ({{ auth()->user()->name }})</h4>
                <p class="text-[11px] text-sky-700">Akumulasi pemenuhan 20 Jam Pelajaran (JP) per tahun sesuai PP No. 11/2017.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('pengajuan.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all bg-amber-400 hover:bg-amber-300 text-[#091E3A] shadow-sm flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Klaim Sertifikat JP</span>
            </a>
        </div>
    </div>
    @endif

    <!-- Filter Bar (Compact Font, Fits in 1 Row) -->
    <div class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_2px_12px_rgba(0,0,0,0.04)] p-3 sm:p-4">
        <form method="GET" action="{{ route('pengembangan.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
            <div class="flex-1 flex flex-col sm:flex-row items-stretch sm:items-center gap-2 min-w-0">
                <div class="relative flex-1 min-w-[160px]">
                    <!-- Pure icon (NO Background) -->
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
                        placeholder="Cari NIP, Nama ASN, atau Rencana Diklat..." 
                        class="w-full pl-8 pr-3 py-2 text-[11.5px] font-medium bg-slate-50/70 hover:bg-slate-100/50 focus:bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all text-slate-800 placeholder-slate-400"
                    >
                </div>

                <div class="relative sm:w-auto min-w-[185px] shrink-0">
                    <select 
                        name="tipe" 
                        onchange="this.form.submit()"
                        class="w-full pl-2.5 pr-7 py-2 text-[11.5px] font-semibold text-slate-700 bg-slate-50/70 hover:bg-slate-100/50 focus:bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all cursor-pointer"
                    >
                        <option value="all">Semua Bentuk Pelatihan</option>
                        @foreach($trainingTypes as $t)
                        <option value="{{ $t->rencana_pengembangan }}" {{ request('tipe') === $t->rencana_pengembangan ? 'selected' : '' }}>
                            {{ $t->rencana_pengembangan }}
                        </option>
                        @endforeach
                    </select>
                </div>

                @if(request('search') || request('tipe'))
                <a 
                    href="{{ route('pengembangan.index') }}" 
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

            <div class="shrink-0 flex items-center justify-end">
                @if(auth()->check() && auth()->user()->isAdmin())
                <a 
                    href="{{ route('analisis.index') }}" 
                    class="h-[38px] px-3.5 whitespace-nowrap inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#091E3A] hover:bg-[#0e2c54] active:scale-[0.98] text-white text-[11.5px] font-bold shadow-md shadow-[#091E3A]/20 transition-all shrink-0 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <span>Tambah Rencana Diklat</span>
                </a>
                @else
                <a 
                    href="{{ route('pengajuan.index') }}" 
                    class="h-[38px] px-3.5 whitespace-nowrap inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-slate-50 active:scale-[0.98] text-[#091E3A] border border-slate-200 text-[11.5px] font-bold shadow-sm transition-all shrink-0 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 stroke-[2]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                    <span>Klaim Sertifikat JP</span>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table (Scrollable horizontally on mobile/tablet) -->
    <div class="rounded-2xl bg-white shadow-[0_2px_12px_rgba(0,0,0,0.04)] border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[750px]">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-4 pl-4 sm:pl-6 pr-3">Pegawai / NIP</th>
                        <th class="py-4 px-3">Jabatan</th>
                        <th class="py-4 px-3">Bentuk Pelatihan & Gap</th>
                        <th class="py-4 px-3">Target JP</th>
                        <th class="py-4 px-3">Realisasi JP</th>
                        <th class="py-4 px-3">Progress Capaian</th>
                        <th class="py-4 px-3">Status Hak</th>
                        <th class="py-4 pl-3 pr-4 sm:pr-6 text-right">Update JP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($plans as $plan)
                    <tr class="{{ auth()->check() && auth()->user()->nip === $plan->nip ? 'bg-sky-50/50' : 'hover:bg-slate-50/60' }} transition-colors">
                        <td class="py-4 pl-4 sm:pl-6 pr-3">
                            <p class="font-bold text-slate-900">{{ $plan->pegawai->nama ?? '-' }}</p>
                            <p class="text-[11px] text-slate-400 font-mono">{{ $plan->nip }}</p>
                        </td>
                        <td class="py-4 px-3 text-slate-700 font-medium">
                            {{ $plan->pegawai->jabatan ?? '-' }}
                        </td>
                        <td class="py-4 px-3">
                            <span class="font-semibold text-indigo-700 bg-indigo-50/80 border border-indigo-100 px-2 py-0.5 rounded-md inline-block">
                                {{ $plan->rencana_pengembangan }}
                            </span>
                            <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">{{ $plan->gap_kesenjangan }}</p>
                        </td>
                        <td class="py-4 px-3 font-semibold text-slate-800 whitespace-nowrap">
                            {{ $plan->target_jp }} JP
                        </td>
                        <td class="py-4 px-3 font-bold text-[#091E3A] whitespace-nowrap">
                            {{ $plan->jp_terealisasi }} JP
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            <div class="w-24 sm:w-28 space-y-1">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-semibold text-slate-700">{{ $plan->jp_progress }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full @if($plan->jp_progress >= 100) bg-emerald-500 @elseif($plan->jp_progress > 0) bg-[#091E3A] @else bg-slate-300 @endif" style="width: {{ $plan->jp_progress }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-3 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 text-xs font-semibold
                                @if(str_contains($plan->status, 'Memenuhi')) text-emerald-600
                                @elseif(str_contains($plan->status, 'Proses')) text-indigo-600
                                @else text-rose-600 @endif">
                                @if(str_contains($plan->status, 'Memenuhi'))
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                @elseif(str_contains($plan->status, 'Proses'))
                                    <svg class="w-3.5 h-3.5 text-indigo-600 shrink-0 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <circle cx="12" cy="12" r="9" stroke-width="2.5" class="opacity-20" />
                                        <path d="M12 3a9 9 0 0 1 9 9" stroke-width="2.5" stroke-linecap="round" />
                                    </svg>
                                @elseif(str_contains($plan->status, 'Kritis'))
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
                                <span>{{ $plan->status }}</span>
                            </div>
                        </td>
                        <td class="py-4 pl-3 pr-4 sm:pr-6 text-right whitespace-nowrap">
                            @if(auth()->check() && auth()->user()->isAdmin())
                            <button 
                                @click="openUpdate({{ $plan->id }}, '{{ $plan->nip }}', '{{ addslashes($plan->pegawai->nama ?? '') }}', {{ $plan->jp_terealisasi }}, {{ $plan->target_jp }})"
                                class="px-3 py-1.5 text-[11px] font-bold text-[#091E3A] bg-slate-100 hover:bg-[#091E3A] hover:text-white rounded-xl transition-all border border-slate-200"
                            >
                                Catat JP
                            </button>
                            @else
                            <span class="text-[11px] font-semibold text-slate-400">Tervalidasi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-slate-400">
                            Belum ada rekam rencana pengembangan yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 sm:px-6 py-4 bg-slate-50/70 border-t border-slate-100">
            {{ $plans->links() }}
        </div>
    </div>

    <!-- Quick Update JP Modal (Responsive) -->
    <div 
        x-show="updateModalOpen" 
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4"
        style="display: none;"
    >
        <div 
            @click.away="updateModalOpen = false" 
            class="bg-white rounded-2xl max-w-sm w-full p-5 sm:p-6 shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto"
        >
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Perbarui Realisasi Jam Pelajaran</h3>
                <button @click="updateModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
            </div>

            <form :action="'{{ url('rencana-pengembangan') }}/' + currentId + '/jp'" method="POST" class="mt-4 space-y-3 sm:space-y-4 text-xs">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama ASN</label>
                    <p class="font-bold text-slate-900 text-sm" x-text="currentNama"></p>
                    <p class="font-mono text-slate-400 text-[11px]" x-text="'NIP: ' + currentNip"></p>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Target Jam Pelajaran (JP)</label>
                    <p class="font-bold text-slate-800" x-text="currentTarget + ' JP (Hak Tahunan)'"></p>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">JP Terealisasi (Tuntas Mengikuti Pelatihan) *</label>
                    <input 
                        type="number" 
                        name="jp_terealisasi" 
                        x-model="currentJp" 
                        min="0" 
                        required 
                        class="w-full px-3.5 py-2.5 text-sm font-bold border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:outline-none"
                    >
                    <span class="text-[11px] text-slate-400 mt-1 block">Status pemenuhan hak akan dihitung secara otomatis berdasarkan target.</span>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="updateModalOpen = false" class="px-3.5 py-2 rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 font-semibold transition-colors">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-white bg-[#091E3A] hover:bg-[#0e2c54] font-bold transition-all shadow-xs">Simpan JP</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
