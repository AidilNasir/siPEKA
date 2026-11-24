<?php

namespace Tests\Feature;

use App\Models\AnalisisKesenjangan;
use App\Models\Pegawai;
use App\Models\PengajuanJp;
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
        $dashboardResponse->assertDontSee(route('kompetensi.index'));
        $dashboardResponse->assertDontSee(route('laporan.index'));
    }
}
