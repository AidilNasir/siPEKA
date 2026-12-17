<?php

namespace App\Http\Controllers;

use App\Models\AnalisisKesenjangan;
use App\Models\Pegawai;
use App\Models\SkjBukti;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class StandarKompetensiController extends Controller
{
    /**
     * Display the catalog of Standar Kompetensi Jabatan (SKJ) for BPVP Kendari.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        if ($user && $user->isPegawai()) {
            abort(403, 'Akses modul Standar SKJ hanya untuk Administrator Kepegawaian.');
        }

        $isPegawai = false;
        $myJabatan = null;

        $search = $request->input('search');

        $jabatansQuery = Pegawai::select('jabatan')
            ->distinct();

        if ($search) {
            $jabatansQuery->where('jabatan', 'like', "%{$search}%");
        }

        $uniqueJabatans = $jabatansQuery->orderBy('jabatan')->pluck('jabatan');

        $catalog = $uniqueJabatans->map(function ($jabatan) {
            $pegawaiList = Pegawai::where('jabatan', $jabatan)->get();
            $skj = $pegawaiList->firstWhere('standar_kompetensi_jabatan', '!=', null)->standar_kompetensi_jabatan ?? 'Belum ada standar kompetensi baku';

            return [
                'jabatan' => $jabatan,
                'pegawai_count' => $pegawaiList->count(),
                'standar_kompetensi' => $skj,
                'pegawai_samples' => $pegawaiList->take(3),
            ];
        });

        // Jika Pegawai, tempatkan jabatan mereka di posisi paling atas (pinned)
        if ($myJabatan) {
            $catalog = $catalog->sortByDesc(fn ($item) => $item['jabatan'] === $myJabatan)->values();
        }

        return view('kompetensi.index', compact('catalog', 'myJabatan', 'isPegawai'));
    }

    /**
     * Update SKJ for all Pegawai with a specific jabatan.
     */
    public function update(Request $request): RedirectResponse
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang mengubah Standar Kompetensi Jabatan.');
        }

        $validated = $request->validate([
            'jabatan' => 'required|string',
            'standar_kompetensi_jabatan' => 'required|string',
        ]);

        Pegawai::where('jabatan', $validated['jabatan'])->update([
            'standar_kompetensi_jabatan' => $validated['standar_kompetensi_jabatan'],
        ]);

        // Sinkronkan juga standar kompetensi pada riwayat monev pegawai terkait
        $nips = Pegawai::where('jabatan', $validated['jabatan'])->pluck('nip');
        AnalisisKesenjangan::whereIn('nip', $nips)->update([
            'standar_kompetensi' => $validated['standar_kompetensi_jabatan'],
        ]);

        if ($request->filled('redirect_to')) {
            return redirect($request->input('redirect_to'))->with('success', 'Standar Kompetensi Jabatan untuk "'.$validated['jabatan'].'" berhasil diperbarui.');
        }

        return redirect()->route('kompetensi.index')->with('success', 'Standar Kompetensi Jabatan untuk "'.$validated['jabatan'].'" berhasil diperbarui.');
    }

    /**
     * Update SKJ (kewajiban kompetensi) for a Pegawai, with optional global sync per jabatan (Admin only).
     */
    public function updatePegawaiSkj(Request $request, Pegawai $pegawai): RedirectResponse
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang menginput kewajiban kompetensi ASN.');
        }

        $validated = $request->validate([
            'standar_kompetensi_jabatan' => 'nullable|string|required_without:skj_items',
            'skj_items' => 'nullable|array|min:1|required_without:standar_kompetensi_jabatan',
            'skj_items.*' => 'nullable|string',
            'sync_jabatan' => 'nullable|boolean',
        ]);

        if (! empty($validated['skj_items'])) {
            $newItems = array_values(array_filter(
                array_map(static fn ($item): string => trim((string) $item), $validated['skj_items']),
                static fn (string $item): bool => $item !== ''
            ));
        } else {
            $newItems = Pegawai::parseSkjItems($validated['standar_kompetensi_jabatan'] ?? '');
        }

        if ($newItems === []) {
            return redirect()->back()->withErrors(['standar_kompetensi_jabatan' => 'Minimal 1 butir standar kompetensi wajib diisi.']);
        }

        $storedSkj = Pegawai::formatSkjStorage($newItems);

        if ($request->boolean('sync_jabatan')) {
            $sameJabatanPegawais = Pegawai::where('jabatan', $pegawai->jabatan)->get();
            foreach ($sameJabatanPegawais as $itemPegawai) {
                $existingVerified = is_array($itemPegawai->skj_verifikasi) ? $itemPegawai->skj_verifikasi : [];
                $filteredVerified = array_values(array_intersect($existingVerified, $newItems));

                $itemPegawai->update([
                    'standar_kompetensi_jabatan' => $storedSkj,
                    'skj_verifikasi' => $filteredVerified,
                ]);
            }

            $nips = $sameJabatanPegawais->pluck('nip');
            AnalisisKesenjangan::whereIn('nip', $nips)->update([
                'standar_kompetensi' => $storedSkj,
            ]);

            return redirect()->back(fallback: route('dashboard'))->with('success', 'Kewajiban kompetensi (SKJ) untuk jenjang jabatan "'.$pegawai->jabatan.'" berhasil diperbarui.');
        }

        $existingVerified = is_array($pegawai->skj_verifikasi) ? $pegawai->skj_verifikasi : [];
        $filteredVerified = array_values(array_intersect($existingVerified, $newItems));

        $pegawai->update([
            'standar_kompetensi_jabatan' => $storedSkj,
            'skj_verifikasi' => $filteredVerified,
        ]);

        AnalisisKesenjangan::where('nip', $pegawai->nip)->update([
            'standar_kompetensi' => $storedSkj,
        ]);

        return redirect()->back(fallback: route('dashboard'))->with('success', 'Kewajiban kompetensi (SKJ) untuk '.$pegawai->nama.' berhasil diperbarui.');
    }

    /**
     * Toggle, approve, or reject standar kompetensi (and its uploaded proof) for a Pegawai (Admin only).
     */
    public function verifyPegawaiSkj(Request $request, Pegawai $pegawai): RedirectResponse|JsonResponse
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang memverifikasi standar kompetensi ASN.');
        }

        $allItems = $pegawai->skjList();

        $verified = is_array($pegawai->skj_verifikasi) ? $pegawai->skj_verifikasi : [];
        $action = $request->input('action'); // 'approve' | 'reject' | null (toggle)
        $catatanAdmin = $request->input('catatan_admin');

        if ($request->boolean('verify_all')) {
            $uploadedItems = SkjBukti::where('nip', $pegawai->nip)
                ->whereNotNull('file_bukti')
                ->whereIn('standar_kompetensi', $allItems)
                ->pluck('standar_kompetensi')
                ->all();

            if (empty($uploadedItems)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Belum ada bukti standar kompetensi yang diunggah oleh pegawai.',
                    ], 422);
                }

                return redirect()->back(fallback: route('dashboard'))->with('error', 'Belum ada bukti standar kompetensi yang diunggah oleh pegawai.');
            }

            $verified = array_values(array_unique(array_merge($verified, $uploadedItems)));
            SkjBukti::where('nip', $pegawai->nip)
                ->whereIn('standar_kompetensi', $uploadedItems)
                ->update([
                    'status' => 'Terverifikasi',
                    'catatan_admin' => $catatanAdmin,
                    'verifikator_id' => $request->user()->id,
                    'verified_at' => now(),
                ]);
        } elseif ($request->filled('item')) {
            $item = trim((string) $request->input('item'));
            $isCurrentlyVerified = in_array($item, $verified, true);
            $hasUploadedBukti = SkjBukti::where('nip', $pegawai->nip)
                ->where('standar_kompetensi', $item)
                ->whereNotNull('file_bukti')
                ->exists();

            if (($action === 'reject' || $action === 'approve' || (! $action && ! $isCurrentlyVerified)) && ! $hasUploadedBukti) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Pegawai belum mengunggah bukti untuk standar kompetensi ini.',
                    ], 422);
                }

                return redirect()->back(fallback: route('dashboard'))->with('error', 'Pegawai belum mengunggah bukti untuk standar kompetensi ini.');
            }

            if ($action === 'reject') {
                $verified = array_values(array_diff($verified, [$item]));
                SkjBukti::updateOrCreate(
                    ['nip' => $pegawai->nip, 'standar_kompetensi' => $item],
                    [
                        'status' => 'Ditolak',
                        'catatan_admin' => $catatanAdmin ?: 'Bukti belum sesuai, silakan unggah ulang.',
                        'verifikator_id' => $request->user()->id,
                        'verified_at' => now(),
                    ]
                );
            } elseif ($action === 'approve' || (! $action && ! $isCurrentlyVerified)) {
                if (in_array($item, $allItems, true) && ! $isCurrentlyVerified) {
                    $verified[] = $item;
                }
                SkjBukti::where('nip', $pegawai->nip)
                    ->where('standar_kompetensi', $item)
                    ->update([
                        'status' => 'Terverifikasi',
                        'catatan_admin' => $catatanAdmin,
                        'verifikator_id' => $request->user()->id,
                        'verified_at' => now(),
                    ]);
            } else {
                $verified = array_values(array_diff($verified, [$item]));
                SkjBukti::where('nip', $pegawai->nip)
                    ->where('standar_kompetensi', $item)
                    ->update([
                        'status' => 'Menunggu Verifikasi',
                        'verifikator_id' => null,
                        'verified_at' => null,
                    ]);
            }
        }

        $verifiedClean = array_values(array_intersect($allItems, array_unique($verified)));
        $pegawai->update(['skj_verifikasi' => $verifiedClean]);
        $totalRequired = count($allItems);
        $verifiedCount = count($verifiedClean);
        $tahap1Verified = $totalRequired > 0 && $verifiedCount >= $totalRequired;

        $buktiMap = SkjBukti::where('nip', $pegawai->nip)
            ->get()
            ->mapWithKeys(fn (SkjBukti $b) => [
                $b->standar_kompetensi => [
                    'id' => $b->id,
                    'status' => $b->status,
                    'keterangan_pegawai' => $b->keterangan_pegawai,
                    'catatan_admin' => $b->catatan_admin,
                    'has_file' => ! empty($b->file_bukti),
                    'download_url' => ! empty($b->file_bukti) ? route('kompetensi.bukti.download', $b->id) : null,
                ],
            ]);

        if ($request->expectsJson()) {
            return response()->json([
                'skj_verifikasi' => $verifiedClean,
                'verified_count' => $verifiedCount,
                'total_required' => $totalRequired,
                'tahap1_verified' => $tahap1Verified,
                'skj_buktis' => $buktiMap,
            ]);
        }

        return redirect()->back(fallback: route('dashboard'))->with('success', 'Status verifikasi standar kompetensi '.$pegawai->nama.' diperbarui ('.$verifiedCount.'/'.$totalRequired.' terverifikasi).');
    }

    /**
     * Store or replace competency proof (Opsi A) uploaded by Pegawai.
     */
    public function storeBukti(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isPegawai = $user && $user->isPegawai();

        $rules = [
            'standar_kompetensi' => 'required|string|max:500',
            'file_bukti' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'keterangan_pegawai' => 'nullable|string|max:500',
        ];

        if (! $isPegawai) {
            $rules['nip'] = 'required|string|exists:pegawais,nip';
        }

        $validated = $request->validate($rules);
        $nip = $isPegawai ? $user->nip : $validated['nip'];

        if (empty($nip)) {
            return back()->with('error', 'Akun Anda belum terhubung dengan data NIP Pegawai.');
        }

        $pegawai = Pegawai::where('nip', $nip)->firstOrFail();

        $skjList = $pegawai->skjList();
        $verified = is_array($pegawai->skj_verifikasi) ? $pegawai->skj_verifikasi : [];
        $itemIndex = array_search($validated['standar_kompetensi'], $skjList, true);

        if ($itemIndex === false) {
            return back()->with('error', 'Standar kompetensi tidak ditemukan pada daftar kewajiban jabatan Anda.');
        }

        if ($itemIndex > 0 && ! in_array($skjList[$itemIndex - 1], $verified, true)) {
            return back()->with('error', 'Standar kompetensi #'.$itemIndex.' harus diverifikasi oleh Admin terlebih dahulu sebelum melanjutkan ke standar berikutnya.');
        }

        $existing = SkjBukti::where('nip', $nip)
            ->where('standar_kompetensi', $validated['standar_kompetensi'])
            ->first();

        if ($existing && $existing->file_bukti && Storage::disk('public')->exists($existing->file_bukti)) {
            Storage::disk('public')->delete($existing->file_bukti);
        }

        $filePath = $request->file('file_bukti')->store('skj_bukti', 'public');

        SkjBukti::updateOrCreate(
            [
                'nip' => $nip,
                'standar_kompetensi' => $validated['standar_kompetensi'],
            ],
            [
                'file_bukti' => $filePath,
                'keterangan_pegawai' => $validated['keterangan_pegawai'] ?? null,
                'status' => 'Menunggu Verifikasi',
                'catatan_admin' => null,
                'verifikator_id' => null,
                'verified_at' => null,
            ]
        );

        // If re-uploaded, require fresh Admin verification
        $verified = is_array($pegawai->skj_verifikasi) ? $pegawai->skj_verifikasi : [];
        if (in_array($validated['standar_kompetensi'], $verified, true)) {
            $pegawai->update([
                'skj_verifikasi' => array_values(array_diff($verified, [$validated['standar_kompetensi']])),
            ]);
        }

        return redirect()->back(fallback: route('dashboard'))->with('success', 'Bukti pemenuhan kompetensi berhasil diunggah dan menunggu verifikasi Admin.');
    }

    /**
     * View or download an uploaded SKJ proof file (Admin or owning Pegawai only).
     */
    public function downloadBukti(Request $request, SkjBukti $skjBukti): Response
    {
        $user = $request->user();
        if (! $user || (! $user->isAdmin() && $user->nip !== $skjBukti->nip)) {
            abort(403, 'Anda tidak berwenang mengakses dokumen bukti kompetensi ini.');
        }

        if (empty($skjBukti->file_bukti) || ! Storage::disk('public')->exists($skjBukti->file_bukti)) {
            abort(404, 'File bukti kompetensi tidak ditemukan.');
        }

        return Storage::disk('public')->response($skjBukti->file_bukti);
    }
}
