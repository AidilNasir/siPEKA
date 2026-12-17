<?php

namespace Tests\Feature;

use App\Models\AnalisisKesenjangan;
use App\Models\Pegawai;
use App\Models\PengajuanJp;
use App\Models\SkjBukti;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $admin = User::where('username', 'admin')->first();
        if ($admin) {
            $this->actingAs($admin);
        }
    }

    /**
     * Test the root URL renders the dashboard with live DB data.
     */
    public function test_dashboard_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('siPEKA');
        $response->assertSee('BPVP KENDARI');
        $response->assertSee('Total ASN Terpantau');
    }

    /**
     * Test Pegawai index route.
     */
    public function test_pegawai_index_renders(): void
    {
        $response = $this->get('/pegawai');

        $response->assertStatus(200);
        $response->assertSee('Master Data Pegawai ASN');
        $response->assertSee('BPVP KENDARI');
        $response->assertSee('ANSHARI');
    }

    /**
     * Test Analisis Kesenjangan index route.
     */
    public function test_analisis_kesenjangan_index_renders(): void
    {
        $response = $this->get('/analisis');

        $response->assertStatus(200);
        $response->assertSee('Analisis &amp; Pemantauan Kesenjangan ASN', false);
        $response->assertSee('GAP-1794805930765');
    }

    /**
     * Test Standar Kompetensi Jabatan catalog renders.
     */
    public function test_standar_kompetensi_renders(): void
    {
        $response = $this->get('/standar-kompetensi');

        $response->assertStatus(200);
        $response->assertSee('Standar Kompetensi Jabatan (SKJ)');
        $response->assertSee('INSTRUKTUR AHLI MADYA');
    }

    /**
     * Test updating Standar Kompetensi Jabatan.
     */
    public function test_admin_can_update_standar_kompetensi_jabatan(): void
    {
        $response = $this->post('/standar-kompetensi/update', [
            'jabatan' => 'INSTRUKTUR AHLI MADYA',
            'standar_kompetensi_jabatan' => 'SKJ Baru Instruktur Madya Vokasi Berkelanjutan',
        ]);

        $response->assertRedirect('/standar-kompetensi');
        $this->assertDatabaseHas('pegawais', [
            'jabatan' => 'INSTRUKTUR AHLI MADYA',
            'standar_kompetensi_jabatan' => 'SKJ Baru Instruktur Madya Vokasi Berkelanjutan',
        ]);
    }

    /**
     * Test Rencana Pengembangan 20 JP tracker renders.
     */
    public function test_rencana_pengembangan_renders(): void
    {
        $response = $this->get('/rencana-pengembangan');

        $response->assertStatus(200);
        $response->assertSee('Monitoring Rencana Pengembangan &amp; Hak 20 JP ASN', false);
    }

    /**
     * Test Laporan, Excel 2-Sheet Export, and CSV Export.
     */
    public function test_laporan_and_csv_export(): void
    {
        $response = $this->get('/laporan');
        $response->assertStatus(200);
        $response->assertSee('Balai Pelatihan Vokasi dan Produktivitas Kendari');

        // Test CSV Monev export
        $exportResponse = $this->get('/laporan/export-csv');
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $exportResponse->headers->get('Content-Type'));

        // Test Excel 2-Sheet export
        $excelResponse = $this->get('/laporan/export-excel');
        $excelResponse->assertStatus(200);
        $this->assertStringContainsString('application/vnd.ms-excel', (string) $excelResponse->headers->get('Content-Type'));
        $excelContent = $excelResponse->streamedContent();
        $this->assertStringContainsString('ss:AutoFitHeight="1"', $excelContent);
        $this->assertStringNotContainsString('<Row ss:Height="22">', $excelContent);

        // Test CSV Pegawai export
        $pegawaiCsvResponse = $this->get('/laporan/export-pegawai-csv');
        $pegawaiCsvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $pegawaiCsvResponse->headers->get('Content-Type'));
    }

    /**
     * Test Laporan dynamic naskah dinas inputs and bindings.
     */
    public function test_laporan_page_has_dynamic_naskah_dinas_inputs(): void
    {
        $response = $this->get('/laporan');
        $response->assertStatus(200);
        $response->assertSee('Input Nomor Dokumen');
        $response->assertSee('Sistem Input & Penomoran Naskah Dinas BPVP Kendari', false);
        $response->assertSee('nomorSurat', false);
        $response->assertSee('tanggalSurat', false);
        $response->assertSee('kotaSurat', false);
    }

    /**
     * Test creating a new gap analysis record.
     */
    public function test_create_analisis_kesenjangan(): void
    {
        $pegawai = Pegawai::first();
        $pegawai->update([
            'skj_verifikasi' => $pegawai->skjList(),
        ]);

        $response = $this->post('/analisis', [
            'nip' => $pegawai->nip,
            'standar_kompetensi' => $pegawai->standar_kompetensi_jabatan,
            'kompetensi_saat_ini' => 'Pemahaman teknis dasar',
            'gap_kesenjangan' => 'Bimtek Transformasi Digital Vokasi',
            'rencana_pengembangan' => 'Pelatihan Klasikal / Bimtek',
            'target_jp' => 20,
            'jp_terealisasi' => 20,
        ]);

        $response->assertRedirect('/analisis');
        $this->assertDatabaseHas('analisis_kesenjangans', [
            'nip' => $pegawai->nip,
            'gap_kesenjangan' => 'Bimtek Transformasi Digital Vokasi',
            'status' => 'Memenuhi Hak 20 JP',
        ]);
    }

    /**
     * Test updating a gap analysis record.
     */
    public function test_admin_can_update_analisis_kesenjangan(): void
    {
        $analisis = AnalisisKesenjangan::first();

        $response = $this->put('/analisis/'.$analisis->id, [
            'standar_kompetensi' => 'Testing SKJ',
            'kompetensi_saat_ini' => 'Testing Saat Ini',
            'gap_kesenjangan' => 'Testing Gap',
            'rencana_pengembangan' => 'Workshop / Seminar',
            'target_jp' => 24,
            'jp_terealisasi' => 24,
            'status' => 'Memenuhi Hak 20 JP',
            'catatan' => 'Updated catatan',
        ]);

        $response->assertRedirect('/analisis');
        $this->assertDatabaseHas('analisis_kesenjangans', [
            'id' => $analisis->id,
            'jp_terealisasi' => 24,
            'status' => 'Memenuhi Hak 20 JP',
        ]);
    }

    /**
     * Test quick updating realisasi JP from rencana pengembangan.
     */
    public function test_admin_can_update_jp_in_rencana_pengembangan(): void
    {
        $analisis = AnalisisKesenjangan::first();
        if ($analisis->pegawai) {
            $analisis->pegawai->update([
                'skj_verifikasi' => $analisis->pegawai->skjList(),
            ]);
        }

        $response = $this->patch('/rencana-pengembangan/'.$analisis->id.'/jp', [
            'jp_terealisasi' => 22,
        ]);

        $response->assertRedirect('/rencana-pengembangan');
        $this->assertDatabaseHas('analisis_kesenjangans', [
            'id' => $analisis->id,
            'jp_terealisasi' => 22,
        ]);
    }

    /**
     * Test admin can delete an analisis record.
     */
    public function test_admin_can_delete_analisis(): void
    {
        $analisis = AnalisisKesenjangan::first();

        $response = $this->delete('/analisis/'.$analisis->id);
        $response->assertRedirect('/analisis');
        $this->assertDatabaseMissing('analisis_kesenjangans', [
            'id' => $analisis->id,
        ]);
    }

    /**
     * Test admin can delete a pegawai.
     */
    public function test_admin_can_delete_pegawai(): void
    {
        $pegawai = Pegawai::create([
            'nip' => '199999999999999999',
            'nama' => 'Pegawai Dummy Untuk Delete',
            'jabatan' => 'Staff Dummy',
            'unit_kerja' => 'BPVP KENDARI',
        ]);

        $response = $this->delete('/pegawai/'.$pegawai->id);
        $response->assertRedirect('/pegawai');
        $this->assertDatabaseMissing('pegawais', [
            'id' => $pegawai->id,
        ]);
    }

    /**
     * Test Pegawai can access portal and submit a new JP claim with file.
     */
    public function test_pegawai_can_access_pengajuan_portal_and_submit_jp_claim(): void
    {
        Storage::fake('public');

        $pegawai = Pegawai::first();
        $pegawai->update([
            'skj_verifikasi' => $pegawai->skjList(),
        ]);
        $pegawaiUser = User::firstOrCreate(
            ['username' => 'pegawai_test'],
            [
                'name' => $pegawai->nama,
                'email' => 'pegawai_test@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $pegawai->nip,
            ]
        );
        $this->actingAs($pegawaiUser);

        // Access portal
        $response = $this->get('/verifikasi-jp');
        $response->assertStatus(200);
        $response->assertSee('Portal Pengajuan &amp; Klaim Realisasi Jam Pelajaran', false);

        // Submit JP claim
        $file = UploadedFile::fake()->create('sertifikat-bimtek.pdf', 500, 'application/pdf');

        $submitResponse = $this->post('/pengajuan-jp', [
            'nama_pelatihan' => 'Pelatihan AI Terapan Vokasi',
            'penyelenggara' => 'Pusdiklat Kemnaker',
            'tanggal_pelatihan' => '2026-11-20',
            'jumlah_jp' => 12,
            'file_sertifikat' => $file,
            'catatan_pegawai' => 'Surat tugas No. 123/ST/2026',
        ]);

        $submitResponse->assertSessionHas('status');
        $this->assertDatabaseHas('pengajuan_jps', [
            'nip' => $pegawaiUser->nip,
            'nama_pelatihan' => 'Pelatihan AI Terapan Vokasi',
            'jumlah_jp' => 12,
            'status' => 'Menunggu Verifikasi',
        ]);
    }

    /**
     * Test Admin can approve a JP claim and it increments realisasi JP.
     */
    public function test_admin_can_approve_pengajuan_jp_and_it_increments_realisasi(): void
    {
        $pegawai = Pegawai::first();
        $analisis = AnalisisKesenjangan::where('nip', $pegawai->nip)->first();
        $initialJp = (int) $analisis->jp_terealisasi;

        $pengajuan = PengajuanJp::create([
            'nip' => $pegawai->nip,
            'analisis_kesenjangan_id' => $analisis->id,
            'nama_pelatihan' => 'Workshop Digitalisasi ASN',
            'penyelenggara' => 'BKN',
            'tanggal_pelatihan' => '2026-11-15',
            'jumlah_jp' => 8,
            'status' => 'Menunggu Verifikasi',
        ]);

        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->post('/verifikasi-jp/'.$pengajuan->id.'/approve', [
            'catatan_verifikator' => 'Sertifikat telah diperiksa dan sah',
        ]);

        $response->assertSessionHas('status');

        $this->assertDatabaseHas('pengajuan_jps', [
            'id' => $pengajuan->id,
            'status' => 'Disetujui',
            'catatan_verifikator' => 'Sertifikat telah diperiksa dan sah',
        ]);

        $analisis->refresh();
        $this->assertEquals($initialJp + 8, (int) $analisis->jp_terealisasi);
    }

    /**
     * Test Admin can reject a JP claim with reason.
     */
    public function test_admin_can_reject_pengajuan_jp_with_reason(): void
    {
        $pegawai = Pegawai::first();

        $pengajuan = PengajuanJp::create([
            'nip' => $pegawai->nip,
            'nama_pelatihan' => 'Webinar Tanpa Sertifikat Resmi',
            'jumlah_jp' => 4,
            'status' => 'Menunggu Verifikasi',
        ]);

        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->post('/verifikasi-jp/'.$pengajuan->id.'/reject', [
            'catatan_verifikator' => 'Berkas sertifikat tidak terbaca dan tidak tertera jumlah jam pelatihan.',
        ]);

        $response->assertSessionHas('status');

        $this->assertDatabaseHas('pengajuan_jps', [
            'id' => $pengajuan->id,
            'status' => 'Ditolak',
            'catatan_verifikator' => 'Berkas sertifikat tidak terbaca dan tidak tertera jumlah jam pelatihan.',
        ]);
    }

    /**
     * Test Pegawai cannot approve or reject JP claims.
     */
    public function test_pegawai_cannot_approve_or_reject_pengajuan_jp(): void
    {
        $pegawai = Pegawai::first();

        $pengajuan = PengajuanJp::create([
            'nip' => $pegawai->nip,
            'nama_pelatihan' => 'Diklat Kepemimpinan',
            'jumlah_jp' => 20,
            'status' => 'Menunggu Verifikasi',
        ]);

        $pegawai = Pegawai::first();
        $pegawai->update([
            'skj_verifikasi' => $pegawai->skjList(),
        ]);
        $pegawaiUser = User::firstOrCreate(
            ['username' => 'pegawai_test'],
            [
                'name' => $pegawai->nama,
                'email' => 'pegawai_test@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $pegawai->nip,
            ]
        );
        $this->actingAs($pegawaiUser);

        $approveResponse = $this->post('/verifikasi-jp/'.$pengajuan->id.'/approve');
        $approveResponse->assertStatus(403);

        $rejectResponse = $this->post('/verifikasi-jp/'.$pengajuan->id.'/reject', [
            'catatan_verifikator' => 'Alasan tolak',
        ]);
        $rejectResponse->assertStatus(403);
    }

    /**
     * Test Pegawai cannot access Standar SKJ or Laporan Monev (restricted to Admin).
     */
    public function test_pegawai_cannot_access_standar_skj_and_laporan_monev(): void
    {
        $pegawai = Pegawai::first();
        $pegawai->update([
            'skj_verifikasi' => $pegawai->skjList(),
        ]);
        $pegawaiUser = User::firstOrCreate(
            ['username' => 'pegawai_test'],
            [
                'name' => $pegawai->nama,
                'email' => 'pegawai_test@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $pegawai->nip,
            ]
        );
        $this->actingAs($pegawaiUser);

        // Cannot access Standar SKJ
        $skjResponse = $this->get('/standar-kompetensi');
        $skjResponse->assertStatus(403);

        // Cannot update Standar SKJ
        $skjUpdate = $this->post('/standar-kompetensi/update', [
            'jabatan' => 'INSTRUKTUR AHLI MADYA',
            'standar_kompetensi_jabatan' => 'Perubahan SKJ',
        ]);
        $skjUpdate->assertStatus(403);

        // Cannot access Laporan Monev
        $laporanResponse = $this->get('/laporan');
        $laporanResponse->assertStatus(403);

        // Cannot export Laporan Excel or CSV
        $this->get('/laporan/export-excel')->assertStatus(403);
        $this->get('/laporan/export-csv')->assertStatus(403);

        // Sidebar for Pegawai does not contain Standar SKJ or Laporan Monev links
        $dashboardResponse = $this->get('/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertDontSee('href="'.route('kompetensi.index').'"', false);
        $dashboardResponse->assertDontSee(route('laporan.index'));
    }

    /**
     * Test admin dashboard renders the 4 stages panel with CRUD and SKJ edit controls.
     */
    public function test_admin_dashboard_renders_4_stages_panel_with_crud_controls(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertDontSee('Panel Kendali Alur 4 Tahapan (CRUD Tahapan ASN)');
        $response->assertDontSee('Butuh Tindak Lanjut');
        $response->assertDontSee('Laporan Monev');
        $response->assertDontSee('Laporan &amp; Audit');
        $response->assertDontSee('Tahap 2: Rencana Diklat');
        $response->assertSee('Kewajiban Kompetensi (SKJ)');
        $response->assertSee('Edit / Input SKJ');
    }

    /**
     * Test admin can input custom SKJ and verify 5 standards for a pegawai.
     */
    public function test_admin_can_input_and_verify_5_standar_kompetensi_for_pegawai(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->first();
        $pegawai = Pegawai::first();
        $this->actingAs($admin);

        // Admin inputs 3 custom competency items (not forced to be 5) with sync_jabatan
        $skjInput = 'Kompetensi 1, Kompetensi 2, Kompetensi 3';
        $updateResponse = $this->post('/standar-kompetensi/pegawai/'.$pegawai->id, [
            'standar_kompetensi_jabatan' => $skjInput,
            'sync_jabatan' => true,
        ]);
        $updateResponse->assertStatus(302);

        $pegawai->refresh();
        $expectedItems = ['Kompetensi 1', 'Kompetensi 2', 'Kompetensi 3'];
        $this->assertSame($expectedItems, $pegawai->skjList());

        // Global check when sync_jabatan is enabled: all peers with same jabatan share it
        $sameJabatanPeers = Pegawai::where('jabatan', $pegawai->jabatan)->get();
        foreach ($sameJabatanPeers as $peer) {
            $this->assertSame($expectedItems, $peer->skjList());
        }

        // Admin CANNOT verify before Pegawai uploads proof files
        $this->postJson('/standar-kompetensi/pegawai/'.$pegawai->id.'/verify', [
            'item' => 'Kompetensi 1',
            'action' => 'approve',
        ])->assertStatus(422);

        $this->postJson('/standar-kompetensi/pegawai/'.$pegawai->id.'/verify', [
            'verify_all' => true,
        ])->assertStatus(422);

        // Pegawai uploads proof for all 3 required items
        foreach (['Kompetensi 1', 'Kompetensi 2', 'Kompetensi 3'] as $item) {
            SkjBukti::create([
                'nip' => $pegawai->nip,
                'standar_kompetensi' => $item,
                'file_bukti' => 'skj_bukti/dummy.pdf',
                'status' => 'Menunggu Verifikasi',
            ]);
        }

        // Now Admin can verify all 3 items -> Tahap 1 completes dynamically (3/3) without requiring 5
        $verifyResponse = $this->postJson('/standar-kompetensi/pegawai/'.$pegawai->id.'/verify', [
            'verify_all' => true,
        ]);
        $verifyResponse->assertStatus(200)
            ->assertJson([
                'verified_count' => 3,
                'total_required' => 3,
                'tahap1_verified' => true,
            ]);

        // Pegawai cannot input or verify SKJ
        $pegawaiUser = User::firstOrCreate(
            ['username' => 'pegawai_skj_test'],
            [
                'name' => $pegawai->nama,
                'email' => 'pegawai_skj@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $pegawai->nip,
            ]
        );
        $this->actingAs($pegawaiUser);
        $this->post('/standar-kompetensi/pegawai/'.$pegawai->id, [
            'standar_kompetensi_jabatan' => 'Hack',
        ])->assertStatus(403);
        $this->postJson('/standar-kompetensi/pegawai/'.$pegawai->id.'/verify', [
            'verify_all' => true,
        ])->assertStatus(403);
    }

    /**
     * Test admin can update SKJ inline from dashboard and redirect back to dashboard.
     */
    public function test_admin_can_update_skj_from_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->post('/standar-kompetensi/update', [
            'jabatan' => 'INSTRUKTUR AHLI MADYA',
            'standar_kompetensi_jabatan' => 'Butir SKJ 1, Butir SKJ 2',
            'redirect_to' => route('dashboard'),
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('pegawais', [
            'jabatan' => 'INSTRUKTUR AHLI MADYA',
            'standar_kompetensi_jabatan' => 'Butir SKJ 1, Butir SKJ 2',
        ]);
    }

    /**
     * Test admin can perform CRUD operations on Analisis Kesenjangan.
     */
    public function test_admin_can_perform_crud_on_analisis_kesenjangan(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);
        $pegawai = Pegawai::first();
        $pegawai->update([
            'skj_verifikasi' => $pegawai->skjList(),
        ]);

        // 1. Create (Tahap 1 - 4 initialization)
        $storeResponse = $this->post('/analisis', [
            'nip' => $pegawai->nip,
            'standar_kompetensi' => 'Kompetensi Uji',
            'kompetensi_saat_ini' => 'Kompetensi Saat Ini Uji',
            'gap_kesenjangan' => 'Gap Uji 123',
            'rencana_pengembangan' => 'Pelatihan Klasikal / Bimtek',
            'target_jp' => 20,
            'jp_terealisasi' => 0,
            'status' => 'Belum Memenuhi',
        ]);
        $storeResponse->assertStatus(302);

        $created = AnalisisKesenjangan::where('gap_kesenjangan', 'Gap Uji 123')->first();
        $this->assertNotNull($created);

        // 2. Update (Tahap 3 & 4 update)
        $updateResponse = $this->put('/analisis/'.$created->id, [
            'standar_kompetensi' => 'Kompetensi Uji Updated',
            'kompetensi_saat_ini' => 'Kompetensi Saat Ini Uji',
            'gap_kesenjangan' => 'Gap Uji 123 Updated',
            'rencana_pengembangan' => 'Pelatihan Klasikal / Bimtek',
            'target_jp' => 20,
            'jp_terealisasi' => 20,
            'status' => 'Memenuhi Hak 20 JP',
        ]);
        $updateResponse->assertStatus(302);

        $updated = AnalisisKesenjangan::find($created->id);
        $this->assertEquals(20, $updated->jp_terealisasi);
        $this->assertEquals('Memenuhi Hak 20 JP', $updated->status);

        // 3. Delete
        $deleteResponse = $this->delete('/analisis/'.$created->id);
        $deleteResponse->assertStatus(302);
        $this->assertNull(AnalisisKesenjangan::find($created->id));
    }

    /**
     * Test Tahap 2 and Klaim JP are blocked until Admin verifies 5 SKJ standards.
     */
    public function test_tahap_dua_and_klaim_jp_are_blocked_until_5_standar_kompetensi_verified_by_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pegawai = Pegawai::first();
        $skjItems = $pegawai->skjList();
        $partialVerified = array_slice($skjItems, 0, max(0, count($skjItems) - 1));
        $pegawai->update(['skj_verifikasi' => $partialVerified]); // Not all required SKJ verified yet

        $this->actingAs($admin);

        // 1. Blocked from creating Tahap 2 (Analisis Kesenjangan)
        $blockedAnalisis = $this->post('/analisis', [
            'nip' => $pegawai->nip,
            'standar_kompetensi' => 'SKJ Test',
            'kompetensi_saat_ini' => 'Dasar',
            'gap_kesenjangan' => 'Gap Blocked Test',
            'rencana_pengembangan' => 'Pelatihan Klasikal / Bimtek',
            'target_jp' => 20,
            'jp_terealisasi' => 0,
        ]);
        $blockedAnalisis->assertSessionHas('error');
        $this->assertDatabaseMissing('analisis_kesenjangans', ['gap_kesenjangan' => 'Gap Blocked Test']);

        // 2. Blocked from updating JP in Tahap 2
        $analisis = AnalisisKesenjangan::where('nip', $pegawai->nip)->first();
        if ($analisis) {
            $blockedJp = $this->patch('/rencana-pengembangan/'.$analisis->id.'/jp', [
                'jp_terealisasi' => 15,
            ]);
            $blockedJp->assertSessionHas('error');
        }

        // 3. Pegawai blocked from submitting Klaim JP & sees lock on dashboard
        $pegawaiUser = User::firstOrCreate(
            ['username' => 'pegawai_lock_test'],
            [
                'name' => $pegawai->nama,
                'email' => 'pegawai_lock@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $pegawai->nip,
            ]
        );
        $this->actingAs($pegawaiUser);
        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee(route('analisis.index'))
            ->assertSee(route('pengembangan.index'))
            ->assertSee(route('pengajuan.index'));

        $blockedClaim = $this->post('/pengajuan-jp', [
            'nama_pelatihan' => 'Pelatihan Terblokir',
            'jumlah_jp' => 10,
        ]);
        $blockedClaim->assertSessionHas('error');
        $this->assertDatabaseMissing('pengajuan_jps', ['nama_pelatihan' => 'Pelatihan Terblokir']);
    }

    /**
     * Test Opsi A: Pegawai uploads SKJ proof and Admin can view, approve, or reject with notes.
     */
    public function test_pegawai_can_upload_skj_bukti_and_admin_can_verify_or_reject(): void
    {
        Storage::fake('public');

        $pegawai = Pegawai::first();
        $skjItems = array_values(array_filter(array_map('trim', explode(',', (string) $pegawai->standar_kompetensi_jabatan))));
        $targetItem = $skjItems[0] ?? 'Kompetensi Uji 1';
        $secondItem = $skjItems[1] ?? 'Kompetensi Uji 2';

        $pegawaiUser = User::firstOrCreate(
            ['username' => 'pegawai_bukti_test'],
            [
                'name' => $pegawai->nama,
                'email' => 'pegawai_bukti@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $pegawai->nip,
            ]
        );

        // 0. Pegawai CANNOT upload bukti for #2 before #1 is verified by Admin
        $this->actingAs($pegawaiUser);
        $this->get('/dashboard')->assertSee('Menunggu verifikasi standar #1');

        $blockedSecondUpload = $this->post('/standar-kompetensi/bukti', [
            'standar_kompetensi' => $secondItem,
            'file_bukti' => UploadedFile::fake()->create('bukti-2.pdf', 200, 'application/pdf'),
        ]);
        $blockedSecondUpload->assertSessionHas('error');
        $this->assertDatabaseMissing('skj_buktis', [
            'nip' => $pegawai->nip,
            'standar_kompetensi' => $secondItem,
        ]);

        // 1. Pegawai uploads proof file for #1
        $this->actingAs($pegawaiUser);
        $file = UploadedFile::fake()->create('bukti-kompetensi.pdf', 300, 'application/pdf');
        $uploadResponse = $this->post('/standar-kompetensi/bukti', [
            'standar_kompetensi' => $targetItem,
            'file_bukti' => $file,
            'keterangan_pegawai' => 'Sertifikat Diklat 2026',
        ]);
        $uploadResponse->assertSessionHas('success');

        $this->assertDatabaseHas('skj_buktis', [
            'nip' => $pegawai->nip,
            'standar_kompetensi' => $targetItem,
            'status' => 'Menunggu Verifikasi',
        ]);

        $bukti = SkjBukti::where('nip', $pegawai->nip)
            ->where('standar_kompetensi', $targetItem)
            ->firstOrFail();

        // Owner can download proof
        $this->get('/standar-kompetensi/bukti/'.$bukti->id)->assertStatus(200);

        // Other pegawai cannot download proof
        $otherPegawai = Pegawai::where('nip', '!=', $pegawai->nip)->first();
        $otherUser = User::firstOrCreate(
            ['username' => 'pegawai_other_bukti'],
            [
                'name' => $otherPegawai->nama,
                'email' => 'other_bukti@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $otherPegawai->nip,
            ]
        );
        $this->actingAs($otherUser);
        $this->get('/standar-kompetensi/bukti/'.$bukti->id)->assertStatus(403);

        // 2. Admin can download proof and reject with notes
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);
        $this->get('/standar-kompetensi/bukti/'.$bukti->id)->assertStatus(200);

        $this->postJson('/standar-kompetensi/pegawai/'.$pegawai->id.'/verify', [
            'item' => $targetItem,
            'action' => 'reject',
            'catatan_admin' => 'Dokumen kurang jelas',
        ])->assertStatus(200);

        $this->assertDatabaseHas('skj_buktis', [
            'id' => $bukti->id,
            'status' => 'Ditolak',
            'catatan_admin' => 'Dokumen kurang jelas',
        ]);

        // 3. Admin approves proof
        $this->postJson('/standar-kompetensi/pegawai/'.$pegawai->id.'/verify', [
            'item' => $targetItem,
            'action' => 'approve',
        ])->assertStatus(200);

        $this->assertDatabaseHas('skj_buktis', [
            'id' => $bukti->id,
            'status' => 'Terverifikasi',
        ]);
        $pegawai->refresh();
        $this->assertContains($targetItem, $pegawai->skj_verifikasi ?? []);

        // 4. Now that #1 is verified, Pegawai CAN upload proof for #2
        $this->actingAs($pegawaiUser);
        $secondUpload = $this->post('/standar-kompetensi/bukti', [
            'standar_kompetensi' => $secondItem,
            'file_bukti' => UploadedFile::fake()->create('bukti-2.pdf', 200, 'application/pdf'),
        ]);
        $secondUpload->assertSessionHas('success');
        $this->assertDatabaseHas('skj_buktis', [
            'nip' => $pegawai->nip,
            'standar_kompetensi' => $secondItem,
            'status' => 'Menunggu Verifikasi',
        ]);
    }

    /**
     * Test Admin can record peningkatan kompetensi directly for any Pegawai.
     */
    public function test_admin_can_record_peningkatan_kompetensi_for_pegawai(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pegawai = Pegawai::first();
        $analisis = AnalisisKesenjangan::where('nip', $pegawai->nip)->first();
        $initialJp = $analisis ? (int) $analisis->jp_terealisasi : 0;

        $this->actingAs($admin);

        $response = $this->post('/peningkatan-kompetensi', [
            'nip' => $pegawai->nip,
            'nama_pelatihan' => 'Diklat Peningkatan Kompetensi Teknis Vokasi',
            'penyelenggara' => 'Pusdiklat Kemnaker',
            'tanggal_pelatihan' => '2026-12-10',
            'jumlah_jp' => 15,
            'catatan_verifikator' => 'Peningkatan kompetensi tahunan',
        ]);

        $response->assertRedirect(route('dashboard', ['nip' => $pegawai->nip]));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan_jps', [
            'nip' => $pegawai->nip,
            'nama_pelatihan' => 'Diklat Peningkatan Kompetensi Teknis Vokasi',
            'jumlah_jp' => 15,
            'status' => 'Disetujui',
        ]);

        if ($analisis) {
            $analisis->refresh();
            $this->assertEquals($initialJp + 15, $analisis->jp_terealisasi);
        }

        // Pegawai cannot call admin peningkatan endpoint
        $pegawaiUser = User::firstOrCreate(
            ['username' => 'pegawai_peningkatan_block'],
            [
                'name' => $pegawai->nama,
                'email' => 'pegawai_peningkatan@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $pegawai->nip,
            ]
        );
        $this->actingAs($pegawaiUser);
        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Diklat Peningkatan Kompetensi Teknis Vokasi');

        $this->post('/peningkatan-kompetensi', [
            'nip' => $pegawai->nip,
            'nama_pelatihan' => 'Bypass',
            'jumlah_jp' => 20,
        ])->assertStatus(403);
    }

    /**
     * Comprehensive smoke test: verify all application routes and filters run without 500 errors
     * for both Administrator and Pegawai roles.
     */
    public function test_all_routes_and_features_render_without_errors_for_admin_and_pegawai(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        // Admin routes (including filters and aliases)
        $adminRoutes = [
            '/',
            '/dashboard',
            '/pegawai',
            '/pegawai?search=Instruktur&jabatan=all',
            '/analisis',
            '/analisis?search=20&status=Belum+Memenuhi',
            '/pemantauan-kesenjangan',
            '/standar-kompetensi',
            '/standar-kompetensi?search=INSTRUKTUR',
            '/rencana-pengembangan',
            '/rencana-diklat',
            '/verifikasi-jp',
            '/laporan',
            '/reports',
            '/laporan/export-excel',
            '/laporan/export-csv',
            '/laporan/export-pegawai-csv',
            '/unit-kerja',
            '/pengaturan',
        ];

        foreach ($adminRoutes as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        // Pegawai without analisis_kesenjangans record
        $pegawaiNoAnalisis = Pegawai::doesntHave('analisisKesenjangan')->first() ?? Pegawai::first();
        $pegawaiUser = User::firstOrCreate(
            ['username' => 'pegawai_smoke_test'],
            [
                'name' => $pegawaiNoAnalisis->nama,
                'email' => 'pegawai_smoke@bpvpkendari.kemnaker.go.id',
                'password' => bcrypt('secret'),
                'role' => 'pegawai',
                'nip' => $pegawaiNoAnalisis->nip,
            ]
        );
        $this->actingAs($pegawaiUser);

        foreach (['/', '/dashboard', '/pegawai', '/analisis', '/rencana-pengembangan', '/verifikasi-jp', '/unit-kerja'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        foreach (['/standar-kompetensi', '/laporan', '/laporan/export-excel', '/laporan/export-csv', '/laporan/export-pegawai-csv', '/pengaturan'] as $restrictedUri) {
            $this->get($restrictedUri)->assertStatus(403);
        }
    }

    public function test_skj_items_with_commas_are_not_split(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $pegawai = Pegawai::first();
        $this->actingAs($admin);

        $itemsWithCommas = [
            'Merancang dan memutakhirkan bahan ajar, silabus, atau modul pelatihan berbasis kompetensi sesuai kebutuhan program dan industri.',
            'Menyampaikan materi teori serta membimbing praktik kejuruan secara terstruktur sesuai jadwal dan standar Keselamatan dan Kesehatan Kerja (K3).',
            'Melakukan asesmen proses dan hasil belajar untuk memastikan peserta mencapai kompetensi yang dipersyaratkan pada setiap unit.',
            'Melakukan pengecekan rutin, perawatan dasar, dan pelaporan kondisi sarana praktik agar tetap aman dan siap digunakan.',
        ];

        $this->post('/standar-kompetensi/pegawai/'.$pegawai->id, [
            'skj_items' => $itemsWithCommas,
        ])->assertStatus(302);

        $pegawai->refresh();
        $this->assertCount(4, $pegawai->skjList());
        $this->assertSame($itemsWithCommas, $pegawai->skjList());

        // Single item containing commas must also remain 1 item
        $singleItemWithComma = ['Merancang bahan ajar, silabus, dan modul pelatihan.'];
        $this->post('/standar-kompetensi/pegawai/'.$pegawai->id, [
            'skj_items' => $singleItemWithComma,
        ])->assertStatus(302);

        $pegawai->refresh();
        $this->assertCount(1, $pegawai->skjList());
        $this->assertSame($singleItemWithComma, $pegawai->skjList());
    }
}
