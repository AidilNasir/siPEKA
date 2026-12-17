<?php

namespace App\Http\Controllers;

use App\Models\AnalisisKesenjangan;
use App\Models\Pegawai;
use App\Models\PengajuanJp;
use App\Models\SkjBukti;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the siPEKA Executive Dashboard with live database stats,
     * tailored to both Administrator and Pegawai ASN roles.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $isPegawai = $user && $user->isPegawai();
        $myPegawai = null;
        $myAnalisis = collect();
        $myTargetJp = 20;
        $myRealisasiJp = 0;
        $myJpProgress = 0;
        $mySkjList = [];
        $mySkjVerified = [];
        $mySkjBuktis = collect();
        $myPeningkatanList = collect();
        $tahapanStatus = [
            'tahap1_verified' => false,
            'tahap2_ready' => false,
            'tahap3_ready' => false,
            'tahap4_completed' => false,
        ];

        // Jika yang login adalah Pegawai, ambil data personalnya
        if ($isPegawai && $user->nip) {
            $myPegawai = Pegawai::where('nip', $user->nip)->first();
            if ($myPegawai) {
                $myAnalisis = AnalisisKesenjangan::where('nip', $myPegawai->nip)->latest()->get();
                $myPeningkatanList = PengajuanJp::where('nip', $myPegawai->nip)->latest()->get();
                $myTargetJp = $myAnalisis->sum('target_jp') ?: 20;
                $myApprovedClaimsJp = (int) $myPeningkatanList->where('status', 'Disetujui')->sum('jumlah_jp');
                $myRealisasiJp = $myAnalisis->isNotEmpty() ? $myAnalisis->sum('jp_terealisasi') : $myApprovedClaimsJp;
                $myJpProgress = $myTargetJp > 0 ? min(100, round(($myRealisasiJp / $myTargetJp) * 100, 1)) : 0;

                // Ekstrak butir-butir standar kompetensi jabatan & verifikasi admin
                if (! empty($myPegawai->standar_kompetensi_jabatan)) {
                    $mySkjList = array_values(array_filter(array_map('trim', explode(',', $myPegawai->standar_kompetensi_jabatan))));
                }
                $mySkjVerified = array_values(array_intersect(
                    $mySkjList,
                    is_array($myPegawai->skj_verifikasi) ? $myPegawai->skj_verifikasi : []
                ));
                $mySkjBuktis = SkjBukti::where('nip', $myPegawai->nip)->get()->keyBy('standar_kompetensi');

                // Alur Siklus Tahapan Berurutan: seluruh standar kompetensi yang ditentukan Admin wajib terverifikasi
                $tahap1Verified = ! empty($mySkjList) && count($mySkjVerified) >= count($mySkjList);
                $tahap2Ready = $tahap1Verified && $myAnalisis->isNotEmpty() && ! empty($myAnalisis->first()?->rencana_pengembangan);
                $tahap3Ready = $tahap1Verified;
                $tahap4Completed = $tahap1Verified && ($myRealisasiJp >= $myTargetJp);

                $tahapanStatus = [
                    'tahap1_verified' => $tahap1Verified,
                    'tahap2_ready' => $tahap2Ready,
                    'tahap3_ready' => $tahap3Ready,
                    'tahap4_completed' => $tahap4Completed,
                ];
            }
        }

        $totalPegawai = Pegawai::count();
        $totalAnalisis = AnalisisKesenjangan::count();
        $memenuhiHak = AnalisisKesenjangan::where('status', 'like', '%Memenuhi%')->count();
        $belumMemenuhi = AnalisisKesenjangan::where('status', 'Belum Memenuhi')->count();
        $kesenjanganKritis = AnalisisKesenjangan::where('status', 'like', '%Kritis%')->count();
        $dalamProses = 0;

        // Calculate average JP realisasi vs target
        $targetJpSum = AnalisisKesenjangan::sum('target_jp');
        $realisasiJpSum = AnalisisKesenjangan::sum('jp_terealisasi');
        $jpAchievementRate = $targetJpSum > 0 ? round(($realisasiJpSum / $targetJpSum) * 100, 1) : 0;

        $metrics = [
            'total_asn' => [
                'value' => (string) $totalPegawai,
                'label' => 'Total ASN Terpantau',
                'change' => '100% Terdata',
                'trend' => 'up',
                'subtext' => 'Unit Kerja: BPVP Kendari',
            ],
            'total_analisis' => [
                'value' => (string) $totalAnalisis,
                'label' => 'Asesmen Kesenjangan',
                'change' => round(($totalAnalisis / max(1, $totalPegawai)) * 100, 1).'% Populasi',
                'trend' => 'up',
                'subtext' => 'Tervalidasi di Database Monev',
            ],
            'compliance_rate' => [
                'value' => (string) $memenuhiHak,
                'label' => 'Memenuhi Hak 20 JP',
                'change' => $totalAnalisis > 0 ? round(($memenuhiHak / $totalAnalisis) * 100, 1).'%' : '0%',
                'trend' => 'up',
                'subtext' => 'Sesuai PP 11/2017 & PerLAN',
            ],
        ];

        // Recent monitored records
        $recentAnalisis = AnalisisKesenjangan::with('pegawai')
            ->latest()
            ->take(10)
            ->get();

        // Top Jabatan breakdown
        $jabatanStats = Pegawai::selectRaw('jabatan, count(*) as total')
            ->groupBy('jabatan')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        // Opsi Pegawai dan Alur 4 Tahapan untuk Administrator (Panel Kendali CRUD Tahapan)
        $pegawaiOptions = collect();
        $initialSelectedNip = $request->query('nip', '');
        if (! $isPegawai) {
            $allPegawai = Pegawai::with(['analisisKesenjangan' => function ($q) {
                $q->latest();
            }, 'skjBuktis', 'pengajuanJp' => function ($q) {
                $q->latest();
            }])->orderBy('nama')->get();

            $pegawaiOptions = $allPegawai->map(function ($p) {
                $latest = $p->analisisKesenjangan->first();
                $targetJp = $latest ? (int) $latest->target_jp : 20;
                $approvedClaimsJp = (int) $p->pengajuanJp->where('status', 'Disetujui')->sum('jumlah_jp');
                $realisasiJp = $latest ? (int) $latest->jp_terealisasi : $approvedClaimsJp;
                $progress = $targetJp > 0 ? min(100, round(($realisasiJp / $targetJp) * 100, 1)) : 0;
                $skjList = ! empty($p->standar_kompetensi_jabatan)
                    ? array_values(array_filter(array_map('trim', explode(',', $p->standar_kompetensi_jabatan))))
                    : [];
                $skjVerifikasi = array_values(array_intersect(
                    $skjList,
                    is_array($p->skj_verifikasi) ? $p->skj_verifikasi : []
                ));
                $skjVerifiedCount = count($skjVerifikasi);
                $tahap1Verified = ! empty($skjList) && $skjVerifiedCount >= count($skjList);
                $skjBuktisMap = $p->skjBuktis->mapWithKeys(fn (SkjBukti $b) => [
                    $b->standar_kompetensi => [
                        'id' => $b->id,
                        'status' => $b->status,
                        'keterangan_pegawai' => $b->keterangan_pegawai,
                        'catatan_admin' => $b->catatan_admin,
                        'has_file' => ! empty($b->file_bukti),
                        'download_url' => ! empty($b->file_bukti) ? route('kompetensi.bukti.download', $b->id) : null,
                    ],
                ]);
                $peningkatanList = $p->pengajuanJp->map(fn ($pj) => [
                    'id' => $pj->id,
                    'nama_pelatihan' => $pj->nama_pelatihan,
                    'penyelenggara' => $pj->penyelenggara ?: 'Internal / Pusdiklat',
                    'tanggal_pelatihan' => $pj->tanggal_pelatihan ? Carbon::parse($pj->tanggal_pelatihan)->format('d M Y') : $pj->created_at->format('d M Y'),
                    'jumlah_jp' => (int) $pj->jumlah_jp,
                    'status' => $pj->status,
                    'download_url' => $pj->file_sertifikat ? route('pengajuan.sertifikat', $pj->id) : null,
                ])->values();

                return [
                    'id' => $p->id,
                    'nip' => $p->nip,
                    'nama' => $p->nama,
                    'jabatan' => $p->jabatan,
                    'unit_kerja' => $p->unit_kerja,
                    'standar_kompetensi_jabatan' => $p->standar_kompetensi_jabatan ?? '',
                    'skj_list' => $skjList,
                    'skj_verifikasi' => $skjVerifikasi,
                    'skj_verified_count' => $skjVerifiedCount,
                    'skj_buktis' => $skjBuktisMap,
                    'peningkatan_list' => $peningkatanList,
                    'has_analisis' => ! is_null($latest),
                    'analisis' => $latest ? [
                        'id' => $latest->id,
                        'id_monev' => $latest->id_monev,
                        'nip' => $latest->nip,
                        'standar_kompetensi' => $latest->standar_kompetensi ?? '',
                        'kompetensi_saat_ini' => $latest->kompetensi_saat_ini,
                        'gap_kesenjangan' => $latest->gap_kesenjangan,
                        'rencana_pengembangan' => $latest->rencana_pengembangan,
                        'target_jp' => (int) $latest->target_jp,
                        'jp_terealisasi' => (int) $latest->jp_terealisasi,
                        'status' => $latest->status,
                        'catatan' => $latest->catatan ?? '',
                        'created_at' => $latest->created_at ? $latest->created_at->format('d M Y') : '-',
                    ] : null,
                    'target_jp' => $targetJp,
                    'realisasi_jp' => $realisasiJp,
                    'jp_progress' => $progress,
                    'tahap1_verified' => $tahap1Verified,
                    'tahap2_ready' => $tahap1Verified && ! is_null($latest) && ! empty($latest->rencana_pengembangan),
                    'tahap3_ready' => $tahap1Verified,
                    'tahap4_completed' => $tahap1Verified && ! is_null($latest) && ($realisasiJp >= $targetJp),
                ];
            });
        }

        return view('dashboard', compact(
            'metrics',
            'totalPegawai',
            'totalAnalisis',
            'memenuhiHak',
            'dalamProses',
            'belumMemenuhi',
            'kesenjanganKritis',
            'jpAchievementRate',
            'recentAnalisis',
            'jabatanStats',
            'isPegawai',
            'myPegawai',
            'myAnalisis',
            'myTargetJp',
            'myRealisasiJp',
            'myJpProgress',
            'mySkjList',
            'mySkjVerified',
            'mySkjBuktis',
            'myPeningkatanList',
            'tahapanStatus',
            'pegawaiOptions',
            'initialSelectedNip'
        ));
    }
}
