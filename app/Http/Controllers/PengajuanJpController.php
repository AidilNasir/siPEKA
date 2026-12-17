<?php

namespace App\Http\Controllers;

use App\Models\AnalisisKesenjangan;
use App\Models\Pegawai;
use App\Models\PengajuanJp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class PengajuanJpController extends Controller
{
    /**
     * Display the JP verification dashboard (Admin) or Pegawai submission portal.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user && $user->isAdmin();

        if ($isAdmin) {
            $pendingList = PengajuanJp::with(['pegawai', 'analisisKesenjangan'])
                ->where('status', 'Menunggu Verifikasi')
                ->latest()
                ->get();

            $historyList = PengajuanJp::with(['pegawai', 'analisisKesenjangan', 'verifikator'])
                ->whereIn('status', ['Disetujui', 'Ditolak'])
                ->latest()
                ->paginate(15);

            $pendingCount = $pendingList->count();
            $approvedCount = PengajuanJp::where('status', 'Disetujui')->count();
            $rejectedCount = PengajuanJp::where('status', 'Ditolak')->count();
            $totalJpApproved = PengajuanJp::where('status', 'Disetujui')->sum('jumlah_jp');

            return view('pengajuan.index', compact(
                'pendingList',
                'historyList',
                'pendingCount',
                'approvedCount',
                'rejectedCount',
                'totalJpApproved',
                'isAdmin'
            ));
        }

        // For Pegawai: show personal submissions
        $nip = $user->nip;

        $myPengajuan = PengajuanJp::with('analisisKesenjangan')
            ->where('nip', $nip)
            ->latest()
            ->paginate(15);

        $myAnalisis = AnalisisKesenjangan::where('nip', $nip)->latest()->first();

        return view('pengajuan.index', [
            'myPengajuan' => $myPengajuan,
            'myAnalisis' => $myAnalisis,
            'isAdmin' => false,
            'pendingCount' => PengajuanJp::where('nip', $nip)->where('status', 'Menunggu Verifikasi')->count(),
            'approvedCount' => PengajuanJp::where('nip', $nip)->where('status', 'Disetujui')->count(),
            'rejectedCount' => PengajuanJp::where('nip', $nip)->where('status', 'Ditolak')->count(),
            'totalJpApproved' => PengajuanJp::where('nip', $nip)->where('status', 'Disetujui')->sum('jumlah_jp'),
        ]);
    }

    /**
     * Store a new JP submission from a Pegawai (or Admin on behalf of Pegawai).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isPegawai = $user && $user->isPegawai();

        $rules = [
            'nama_pelatihan' => 'required|string|max:255',
            'penyelenggara' => 'nullable|string|max:255',
            'tanggal_pelatihan' => 'nullable|date',
            'jumlah_jp' => 'required|integer|min:1|max:500',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'catatan_pegawai' => 'nullable|string|max:1000',
        ];

        if (! $isPegawai) {
            $rules['nip'] = 'required|string|exists:pegawais,nip';
        }

        $validated = $request->validate($rules);

        $nip = $isPegawai ? $user->nip : $validated['nip'];

        if (empty($nip)) {
            return back()->with('error', 'Akun Anda belum terhubung dengan data NIP Pegawai.');
        }

        $pegawai = Pegawai::where('nip', $nip)->first();
        if ($pegawai && ! $pegawai->hasCompletedTahapSatu()) {
            return back()->with('error', 'Tahap 1 belum selesai! Seluruh standar kompetensi yang diwajibkan harus diverifikasi oleh Admin sebelum mengajukan klaim sertifikat JP.');
        }

        // Auto link to latest gap analysis of the employee
        $latestAnalisis = AnalisisKesenjangan::where('nip', $nip)->latest()->first();

        $filePath = null;
        if ($request->hasFile('file_sertifikat')) {
            $filePath = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }

        PengajuanJp::create([
            'nip' => $nip,
            'analisis_kesenjangan_id' => $latestAnalisis?->id,
            'nama_pelatihan' => $validated['nama_pelatihan'],
            'penyelenggara' => $validated['penyelenggara'] ?? null,
            'tanggal_pelatihan' => $validated['tanggal_pelatihan'] ?? null,
            'jumlah_jp' => $validated['jumlah_jp'],
            'file_sertifikat' => $filePath,
            'catatan_pegawai' => $validated['catatan_pegawai'] ?? null,
            'status' => 'Menunggu Verifikasi',
        ]);

        return back()->with('status', 'Pengajuan klaim '.$validated['jumlah_jp'].' JP berhasil dikirim! Menunggu verifikasi dari Administrator Kepegawaian.');
    }

    /**
     * Store a competency development (peningkatan kompetensi) record directly by Admin for any Pegawai.
     */
    public function storeAdminPeningkatan(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang mencatat peningkatan kompetensi pegawai.');
        }

        $validated = $request->validate([
            'nip' => 'required|string|exists:pegawais,nip',
            'nama_pelatihan' => 'required|string|max:255',
            'penyelenggara' => 'nullable|string|max:255',
            'tanggal_pelatihan' => 'nullable|date',
            'jumlah_jp' => 'required|integer|min:1|max:500',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'catatan_verifikator' => 'nullable|string|max:500',
        ]);

        $nip = $validated['nip'];
        $latestAnalisis = AnalisisKesenjangan::where('nip', $nip)->latest()->first();

        $filePath = null;
        if ($request->hasFile('file_sertifikat')) {
            $filePath = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }

        PengajuanJp::create([
            'nip' => $nip,
            'analisis_kesenjangan_id' => $latestAnalisis?->id,
            'nama_pelatihan' => $validated['nama_pelatihan'],
            'penyelenggara' => $validated['penyelenggara'] ?? null,
            'tanggal_pelatihan' => $validated['tanggal_pelatihan'] ?? null,
            'jumlah_jp' => $validated['jumlah_jp'],
            'file_sertifikat' => $filePath,
            'status' => 'Disetujui',
            'catatan_verifikator' => $validated['catatan_verifikator'] ?? 'Dicatat langsung oleh Administrator.',
            'verified_by' => $user->id,
            'verified_at' => now(),
        ]);

        if ($latestAnalisis) {
            $latestAnalisis->jp_terealisasi = (int) $latestAnalisis->jp_terealisasi + (int) $validated['jumlah_jp'];
            if ($latestAnalisis->jp_terealisasi >= $latestAnalisis->target_jp) {
                $latestAnalisis->status = $latestAnalisis->target_jp >= 100 ? 'Memenuhi Hak 100 JP' : 'Memenuhi Hak 20 JP';
            } else {
                $latestAnalisis->status = 'Belum Memenuhi';
            }
            $latestAnalisis->save();
        }

        return redirect()->route('dashboard', ['nip' => $nip])->with('success', 'Peningkatan kompetensi (+'.$validated['jumlah_jp'].' JP) berhasil dicatat untuk pegawai terkait.');
    }

    /**
     * Approve a pending JP submission (Admin only).
     */
    public function approve(Request $request, PengajuanJp $pengajuan): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Hanya Administrator yang memiliki wewenang memverifikasi pengajuan JP.');
        }

        if ($pengajuan->status !== 'Menunggu Verifikasi') {
            return back()->with('error', 'Pengajuan ini sudah pernah diproses sebelumnya.');
        }

        // Link and increment in AnalisisKesenjangan
        $analisis = $pengajuan->analisisKesenjangan;
        if (! $analisis) {
            $analisis = AnalisisKesenjangan::where('nip', $pengajuan->nip)->latest()->first();
        }

        if ($analisis) {
            $analisis->jp_terealisasi = (int) $analisis->jp_terealisasi + (int) $pengajuan->jumlah_jp;

            // Recalculate status
            if ($analisis->jp_terealisasi >= $analisis->target_jp) {
                $analisis->status = $analisis->target_jp >= 100 ? 'Memenuhi Hak 100 JP' : 'Memenuhi Hak 20 JP';
            } else {
                $analisis->status = 'Belum Memenuhi';
            }
            $analisis->save();

            if (! $pengajuan->analisis_kesenjangan_id) {
                $pengajuan->analisis_kesenjangan_id = $analisis->id;
            }
        }

        $pengajuan->status = 'Disetujui';
        $pengajuan->catatan_verifikator = $request->input('catatan_verifikator') ?: 'Bukti pelatihan valid dan telah disetujui.';
        $pengajuan->verified_at = now();
        $pengajuan->verified_by = $user->id;
        $pengajuan->save();

        $namaPegawai = $pengajuan->pegawai?->nama ?? $pengajuan->nip;

        return back()->with('status', 'Pengajuan '.$pengajuan->jumlah_jp.' JP untuk '.$namaPegawai.' BERHASIL DISETUJUI dan otomatis menambahkan realisasi JP!');
    }

    /**
     * Reject a pending JP submission (Admin only).
     */
    public function reject(Request $request, PengajuanJp $pengajuan): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Hanya Administrator yang memiliki wewenang menolak pengajuan JP.');
        }

        if ($pengajuan->status !== 'Menunggu Verifikasi') {
            return back()->with('error', 'Pengajuan ini sudah pernah diproses sebelumnya.');
        }

        $request->validate([
            'catatan_verifikator' => 'required|string|max:1000',
        ]);

        $pengajuan->status = 'Ditolak';
        $pengajuan->catatan_verifikator = $request->input('catatan_verifikator');
        $pengajuan->verified_at = now();
        $pengajuan->verified_by = $user->id;
        $pengajuan->save();

        $namaPegawai = $pengajuan->pegawai?->nama ?? $pengajuan->nip;

        return back()->with('status', 'Pengajuan JP untuk '.$namaPegawai.' telah ditolak dengan catatan yang diberikan.');
    }

    /**
     * Download / View certificate file.
     */
    public function downloadSertifikat(Request $request, PengajuanJp $pengajuan): Response|BinaryFileResponse
    {
        $user = $request->user();

        // Security authorization check
        if (! $user || (! $user->isAdmin() && $user->nip !== $pengajuan->nip)) {
            abort(403, 'Anda tidak memiliki hak akses melihat berkas sertifikat ini.');
        }

        if (! $pengajuan->file_sertifikat || ! Storage::disk('public')->exists($pengajuan->file_sertifikat)) {
            abort(404, 'Berkas sertifikat tidak ditemukan di server.');
        }

        $path = Storage::disk('public')->path($pengajuan->file_sertifikat);

        return response()->file($path);
    }
}
