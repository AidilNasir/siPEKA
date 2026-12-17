<?php

namespace Database\Seeders;

use App\Models\AnalisisKesenjangan;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Default Administrator (username: admin, password: admin)
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator BPVP',
                'email' => 'admin@bpvpkendari.kemnaker.go.id',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'nip' => null,
            ]
        );

        $pegawais = [
            ['nip' => '198108022009121001', 'nama' => 'M.A. HABIBI KADIR,S.T., M.M.', 'jabatan' => 'KEPALA BPVP KENDARI', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Kepemimpinan strategis organisasi vokasi, Kebijakan kemitraan industri & DUDI, Akuntabilitas kinerja instansi pemerintah (SAKIP), Manajemen mutu lembaga pelatihan'],
            ['nip' => '197707312003121007', 'nama' => 'ANSHARI, S.Sos., M.Ak', 'jabatan' => 'KEPALA SUB BAGIAN UMUM', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Manajemen ketatausahaan & kerumahtanggaan, Pengawasan pengelolaan BMN dan logistik, Disiplin aparatur dan protokol kedinasan'],
            ['nip' => '198309062006041007', 'nama' => 'YULIUS GATOPAN, ST', 'jabatan' => 'INSTRUKTUR AHLI MADYA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan rencana pelatihan, Pengelolaan kegiatan pelatihan, evaluasi program, Pengembangan program pelatihan'],
            ['nip' => '19741105 199802 1 001', 'nama' => 'SUHARMAN, S.SOS.,M.M', 'jabatan' => 'INSTRUKTUR AHLI MADYA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan rencana pelatihan vokasi lanjutan, Pengelolaan program pelatihan kerja terakreditasi, Evaluasi dampak pelatihan, Pengembangan kurikulum dan silabus vokasi'],
            ['nip' => '19680406 200701 2 033', 'nama' => 'Dra. ROSNIA', 'jabatan' => 'INSTRUKTUR AHLI MADYA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan rencana pelatihan vokasi lanjutan, Pengelolaan program pelatihan kerja terakreditasi, Evaluasi dampak pelatihan, Pengembangan kurikulum dan silabus vokasi'],
            ['nip' => '19750313 201001 2 003', 'nama' => 'HASTUTY, S.E', 'jabatan' => 'INSTRUKTUR AHLI MADYA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan rencana pelatihan vokasi lanjutan, Pengelolaan program pelatihan kerja terakreditasi, Evaluasi dampak pelatihan, Pengembangan kurikulum dan silabus vokasi'],
            ['nip' => '19831106 201101 2 013', 'nama' => 'MARSI NOVILIA RINGAN, ST', 'jabatan' => 'INSTRUKTUR AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar peserta, Pemeliharaan peralatan bengkel/workshop'],
            ['nip' => '19790122 201001 1 015', 'nama' => 'ZANUAR IKHSAN, ST', 'jabatan' => 'INSTRUKTUR AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar peserta, Pemeliharaan peralatan bengkel/workshop'],
            ['nip' => '19710211 200701 2 014', 'nama' => 'EFRAT IPONA, S.Pd', 'jabatan' => 'INSTRUKTUR AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar peserta, Pemeliharaan peralatan bengkel/workshop'],
            ['nip' => '19760312 200701 2 020', 'nama' => 'NUNUNG HERDINA, S.E', 'jabatan' => 'INSTRUKTUR AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar peserta, Pemeliharaan peralatan bengkel/workshop'],
            ['nip' => '19790611200901 1 006', 'nama' => 'AMIRULLAH, S.E', 'jabatan' => 'INSTRUKTUR AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar peserta, Pemeliharaan peralatan bengkel/workshop'],
            ['nip' => '19821229 201503 2 002', 'nama' => 'ESTY NURSETA DIANING RATRI, S.E .,M.M', 'jabatan' => 'INSTRUKTUR AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar peserta, Pemeliharaan peralatan bengkel/workshop'],
            ['nip' => '19750202 201411 1 001', 'nama' => 'ADI KURNIAWAN.,S.T', 'jabatan' => 'INSTRUKTUR AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar peserta, Pemeliharaan peralatan bengkel/workshop'],
            ['nip' => '19790410 201101 1 004', 'nama' => 'MATTULILING, M.,S.KOM', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19800311 200604 2 012', 'nama' => 'RACHMA SARI, S.SOS', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19880211 201902 1 002', 'nama' => 'LA ODE MUHAMAD SAFRUDIN, S.KOM', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19960202 201902 1 002', 'nama' => 'ANDI ABDUL JALIL, S.Pd', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19950812 201902 1 005', 'nama' => 'IBNU MAULANA, S.Pd', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19870218 201902 2 002', 'nama' => 'HARISMA DEWI, S.Pd', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19930510 201902 1 004', 'nama' => 'MUH.LUKMANUL HAKIM,S.Pd', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19950202 202012 1 011', 'nama' => 'FABRYAN GUNALDI PERSADA,S.M', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19970207 202012 1 010', 'nama' => 'MUHAMAD AZWAR FAIT, S.Tr.T', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19910702 202012 1 013', 'nama' => 'INDIRWAN,S.E., M.M', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19850817 202012 1 009', 'nama' => 'AGUS SETIYA,S.E', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19951110 202012 1 016', 'nama' => 'JUSNO HALIFA,S.Pd', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19891218 202012 2 012', 'nama' => 'DESRYANI AYULIN INTHE,S.E', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19870605 202012 2 020', 'nama' => 'HERNI BUNGA BANGA LANGKE,S.T.', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19880911 202012 1 013', 'nama' => 'REZA PRASETYO,S.T', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19951223 202012 2 030', 'nama' => 'NURUL IZZA, S.E', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19891129 202012 1 015', 'nama' => 'RICHARD NAINGGOLAN, S.T', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19820723 202321 1 009', 'nama' => 'ARDIAN PRITRA PUTRA, S.T', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19981225 202421 2 016', 'nama' => 'KRISNATALIA LIMBONG S.Pd.', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19961122 202421 1 009', 'nama' => 'AMRUN TANTOWI S.T', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19990829 202505 1 002', 'nama' => 'MUHAMMAD ANIS IDRIS, S.Tr.Par', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19971027 202505 1 003', 'nama' => 'FAHIR, S.T.', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19980730 202505 1 004', 'nama' => 'TRIADI KURNIAWAN, S.T.', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19901105 201503 2 005', 'nama' => 'MURSYIDAH RUSDI, S.T.', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19910122 202012 2 016', 'nama' => 'RISKY AMALIAH S.Pd.', 'jabatan' => 'INSTRUKTUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana pelatihan'],
            ['nip' => '19840609 201502 1 001', 'nama' => 'SEM RANTEBUA.,S.E.,M.E', 'jabatan' => 'PRANATA KEUANGAN APBN PENYELIA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengendalian kas DIPA, Rekonsiliasi internal dan eksternal perbendaharaan, Monitoring penyerapan anggaran BLK/BPVP'],
            ['nip' => '19870209 200903 2 003', 'nama' => 'FIRA FEBRIANTI, S.Si., M.M.', 'jabatan' => 'PENGEMBANG TEKNOLOGI PEMBELAJARAN AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengembangan konten multimedia e-learning vokasi, Desain instruksional pembelajaran hibrida, Evaluasi efektivitas media digital'],
            ['nip' => '19840306 201902 2 004', 'nama' => 'MARWATI, S.IP.,M.M', 'jabatan' => 'ANALIS SDM DAN APARATUR AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Analisis jabatan dan beban kerja (Anjab/ABK), Pengelolaan data SIASN BKN, Evaluasi kinerja pegawai bulanan/tahunan (E-Kinerja), Fasilitasi mutasi dan promosi'],
            ['nip' => '19950408 202505 1 002', 'nama' => 'YUSLAN, S.T.', 'jabatan' => 'PENATA KELOLA SISTEM DAN TEKNOLOGI INFORMASI', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan operasional SPBE, Administrasi server lokal, Penanganan insiden siber dasar, Dukungan teknis portal pelatihan SIAPkerja'],
            ['nip' => '19931216 202505 1 004', 'nama' => 'HAMSARI, S.kom', 'jabatan' => 'PENATA KELOLA SISTEM DAN TEKNOLOGI INFORMASI', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan operasional SPBE, Administrasi server lokal, Penanganan insiden siber dasar, Dukungan teknis portal pelatihan SIAPkerja'],
            ['nip' => '2000040120 2505 1 006', 'nama' => 'APRIALDI, S.ST', 'jabatan' => 'TEKNISI SARANA DAN PRASARANA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pemeliharaan instalasi listrik dan mekanikal workshop balai, Perawatan rutin gedung dan utilitas pelatihan, Penanganan kerusakan sarana fisik'],
            ['nip' => '19910430 202505 1 001', 'nama' => 'KHAERUL IHSAN, S.T.', 'jabatan' => 'TEKNISI SARANA DAN PRASARANA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pemeliharaan instalasi listrik dan mekanikal workshop balai, Perawatan rutin gedung dan utilitas pelatihan, Penanganan kerusakan sarana fisik'],
            ['nip' => '1999031820 2505 2 007', 'nama' => 'NIRMALA MANOHARA HARNANDA, S.Psi', 'jabatan' => 'KONSELOR SDM', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Konseling pengembangan karier pegawai, Asesmen potensi psikologis, Pemetaan kesejahteraan dan motivasi kerja aparatur'],
            ['nip' => '19930624 202505 2 001', 'nama' => 'YULIANI, S.E.', 'jabatan' => 'ANALIS PENGELOLAAN KEUANGAN APBN AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Analisis kebutuhan belanja negara, Verifikasi tagihan dan penerbitan SPP/SPM, Pengoperasian aplikasi SAKTI, Penyusunan LPJ perbendaharaan'],
            ['nip' => '19880304 201101 1 007', 'nama' => 'ABDUL JALIL BAR, S.Komp. MM', 'jabatan' => 'ARSIPARIS AHLI MUDA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penyusunan pedoman pengelolaan arsip dinamis, Pengawasan kearsipan internal BPVP, Pengelolaan arsip inaktif dan vital'],
            ['nip' => '19890110 202012 1 008', 'nama' => 'DZULFIQAR JUMARDI,SH', 'jabatan' => 'ARSIPARIS AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pencatatan dan pemberkasan naskah dinas, Pengelolaan aplikasi kearsipan digital SRIKANDI, Pemeliharaan fisik arsip kelembagaan'],
            ['nip' => '19951206 202012 2 022', 'nama' => 'ARDILA PRADITA,S.Sos', 'jabatan' => 'ARSIPARIS AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pencatatan dan pemberkasan naskah dinas, Pengelolaan aplikasi kearsipan digital SRIKANDI, Pemeliharaan fisik arsip kelembagaan'],
            ['nip' => '19880604 202012 1 007', 'nama' => 'ANTARES GITA KENCANA,S.Pd', 'jabatan' => 'PENGANTAR KERJA AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Analisis pasar kerja lokal dan regional Sulawesi Tenggara, Penyelenggaraan Job Fair dan bursa kerja khusus, Penyuluhan dan bimbingan karier lulusan vokasi'],
            ['nip' => '19930113 202321 2 039', 'nama' => 'SUKRIANI, S.H', 'jabatan' => 'PENGANTAR KERJA AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Analisis pasar kerja lokal dan regional Sulawesi Tenggara, Penyelenggaraan Job Fair dan bursa kerja khusus, Penyuluhan dan bimbingan karier lulusan vokasi'],
            ['nip' => '19941221 202321 1 013', 'nama' => 'NURICHSAN, S.Psi', 'jabatan' => 'PENGANTAR KERJA AHLI PERTAMA', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Analisis pasar kerja lokal dan regional Sulawesi Tenggara, Penyelenggaraan Job Fair dan bursa kerja khusus, Penyuluhan dan bimbingan karier lulusan vokasi'],
            ['nip' => '19910608 202321 1 023', 'nama' => 'SUSINO RUMBI, ST', 'jabatan' => 'AHLI PERTAMA PRANATA KOMPUTER', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Tata kelola arsitektur SPBE, Pengembangan sistem informasi kelembagaan, Keamanan informasi dan jaringan, Manajemen basis data'],
            ['nip' => '19920418 202321 1 013', 'nama' => 'LA ODE ASLIMIN, S.SI', 'jabatan' => 'AHLI PERTAMA PRANATA KOMPUTER', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Tata kelola arsitektur SPBE, Pengembangan sistem informasi kelembagaan, Keamanan informasi dan jaringan, Manajemen basis data'],
            ['nip' => '19871112 202321 1 025', 'nama' => 'RINALDIN, A.MD, KOM', 'jabatan' => 'TERAMPIL PRANATA KOMPUTER', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pemeliharaan perangkat keras & jaringan, Instalasi sistem operasi dan utilitas, Pengelolaan backup data dan troubleshooting IT'],
            ['nip' => '19830415 202321 1 024', 'nama' => 'PERDANA, A.Md', 'jabatan' => 'TERAMPIL PRANATA KOMPUTER', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pemeliharaan perangkat keras & jaringan, Instalasi sistem operasi dan utilitas, Pengelolaan backup data dan troubleshooting IT'],
            ['nip' => '1998122120 2505 2 004', 'nama' => 'RISDAWATI, A.Md.M', 'jabatan' => 'PRANATA KEUANGAN APBN TERAMPIL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penatausahaan bukti transaksi kas, Verifikasi kuitansi dan SPM, Pembukuan buku kas umum (BKU) bendahara'],
            ['nip' => '20010529 202505 2 005', 'nama' => 'SELFIANI, A.Md.A.B', 'jabatan' => 'PENATA LAKSANA BARANG TERAMPIL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Inventarisasi BMN aplikasi SIMAN, Pengelolaan barang persediaan, Pengamanan dan pemeliharaan aset fisik balai'],
            ['nip' => '19740227 200701 1 011', 'nama' => 'MUHAMAD ADLAN ABBAS, SE.,MM', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19811029 201001 2 016', 'nama' => 'IKA SURA\'YAH NSKD.,S.TP', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19820331 200901 2 005', 'nama' => 'SARLIAN, SE', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19690321 199103 1 006', 'nama' => 'AGUNG BUDIMAN', 'jabatan' => 'OPERATOR LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengoperasian sarana perkantoran, Layanan operasional harian balai, Pemeliharaan ketertiban administrasi ruang kerja'],
            ['nip' => '19990303 202521 1 006', 'nama' => 'L M IQAMATUDDIN POLONDU', 'jabatan' => 'PENGADMINISTRASI PERKANTORAN', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penerimaan dan pendistribusian surat masuk/keluar, Penggandaan dan pengarsipan berkas dinas, Layanan administrasi umum'],
            ['nip' => '19900612 202521 1 017', 'nama' => 'MOHAMAD USMAN WAHYU PUTRA', 'jabatan' => 'PENGADMINISTRASI PERKANTORAN', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Penerimaan dan pendistribusian surat masuk/keluar, Penggandaan dan pengarsipan berkas dinas, Layanan administrasi umum'],
            ['nip' => '19971011 202521 1 007', 'nama' => 'OKTAVIAN DWI ANUGRAH, S.I.KOM', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19930209 202521 1 016', 'nama' => 'KHOIRUL NUR ARIFIN, S.Pd', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19930719 202521 1 014', 'nama' => 'DERVI SADITYA, SH', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19900919 202521 2 014', 'nama' => 'LIDYA DWI MONIKA, S.SI', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19820329 202521 2 008', 'nama' => 'ATHIRA KARTIKA A. MAKASSAU, ST', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19880313 202521 1 017', 'nama' => 'JEVON RAISSA MANGIRI, S.KOM', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19880515 202521 1 031', 'nama' => 'L.M FITHRAH, SH', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19910710 202521 1 014', 'nama' => 'YUSNIUS GAMER DURUKA, ST', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19920529 202521 1 015', 'nama' => 'RINALDI SIRANDE MATANDUNG, S.Kom', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19960227 202521 1 007', 'nama' => 'MUHAMMAD HASBI AKBAR, S.S.', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19900407 202521 1 015', 'nama' => 'SYAHRUL, S.Kom', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19850909 202521 1 010', 'nama' => 'LA ODE SHARIDIN, SH', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19960812 202521 1 007', 'nama' => 'ASWAN, S.SOS', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19940705 202521 1 012', 'nama' => 'LA DEDI MULO. S.I.Kom', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19920910 202521 1 016', 'nama' => 'LA ODE TARLIN, S.Pd', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19961203 202521 1 007', 'nama' => 'MUHAMMAD FHADIL SULUNG, S.E', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19920418 202521 1 015', 'nama' => 'BAYU DEWA LUMANGA, S.H.,M.KN', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
            ['nip' => '19851109 202521 2 011', 'nama' => 'HASNIDAR MAMMA, S.SOS.,M.A.P', 'jabatan' => 'PENATA LAYANAN OPERASIONAL', 'unit_kerja' => 'BPVP KENDARI', 'standar_kompetensi_jabatan' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP'],
        ];

        $globalSkjByJabatan = [
            'KEPALA BPVP KENDARI' => 'Kepemimpinan strategis organisasi vokasi, Kebijakan kemitraan industri & DUDI, Akuntabilitas kinerja instansi pemerintah (SAKIP), Manajemen mutu lembaga pelatihan, Pengambilan keputusan strategis berbasis data',
            'KEPALA SUB BAGIAN UMUM' => 'Manajemen ketatausahaan & kerumahtanggaan, Pengawasan pengelolaan BMN dan logistik, Disiplin aparatur dan protokol kedinasan, Koordinasi administrasi kepegawaian, Pengelolaan anggaran operasional perkantoran',
            'INSTRUKTUR AHLI MADYA' => 'Penyusunan rencana pelatihan vokasi lanjutan, Pengelolaan program pelatihan kerja terakreditasi, Evaluasi dampak dan mutu pelatihan, Pengembangan kurikulum dan silabus vokasi, Pembinaan dan supervisi instruktur jenjang di bawahnya',
            'INSTRUKTUR AHLI MUDA' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar peserta, Pemeliharaan peralatan bengkel/workshop, Pengelolaan uji kompetensi berbasis SKKNI',
            'INSTRUKTUR AHLI PERTAMA' => 'Pelaksanaan kegiatan pelatihan vokasi dasar, Penilaian kompetensi peserta didik, Fasilitasi uji kompetensi teknis, Pengoperasian sarana dan prasarana pelatihan, Penyusunan bahan ajar dan jobsheet pelatihan',
            'ARSIPARIS AHLI MUDA' => 'Penyusunan pedoman pengelolaan arsip dinamis, Pengawasan kearsipan internal BPVP, Pengelolaan arsip inaktif dan vital, Penyusutan dan pemusnahan arsip sesuai JRA, Pengelolaan sistem kearsipan elektronik terpadu',
            'ARSIPARIS AHLI PERTAMA' => 'Pencatatan dan pemberkasan naskah dinas, Pengelolaan aplikasi kearsipan digital SRIKANDI, Pemeliharaan fisik arsip kelembagaan, Klasifikasi dan indeksing surat masuk/keluar, Layanan peminjaman dan temu balik arsip',
            'ANALIS PENGELOLAAN KEUANGAN APBN AHLI PERTAMA' => 'Analisis kebutuhan belanja negara, Verifikasi tagihan dan penerbitan SPP/SPM, Pengoperasian aplikasi SAKTI, Penyusunan LPJ perbendaharaan, Pengendalian realisasi anggaran DIPA',
            'ANALIS SDM DAN APARATUR AHLI PERTAMA' => 'Analisis jabatan dan beban kerja (Anjab/ABK), Pengelolaan data SIASN BKN, Evaluasi kinerja pegawai bulanan/tahunan (E-Kinerja), Fasilitasi mutasi dan promosi, Pemetaan kesenjangan kompetensi dan IDP ASN',
            'PRANATA KEUANGAN APBN PENYELIA' => 'Pengendalian kas DIPA, Rekonsiliasi internal dan eksternal perbendaharaan, Monitoring penyerapan anggaran BLK/BPVP, Verifikasi pertanggungjawaban belanja negara, Penyusunan laporan keuangan tingkat satker',
            'PRANATA KEUANGAN APBN TERAMPIL' => 'Penatausahaan bukti transaksi kas, Verifikasi kuitansi dan SPM, Pembukuan buku kas umum (BKU) bendahara, Pengelolaan administrasi perpajakan belanja, Pengarsipan dokumen pertanggungjawaban keuangan',
            'PENGEMBANG TEKNOLOGI PEMBELAJARAN AHLI MUDA' => 'Pengembangan konten multimedia e-learning vokasi, Desain instruksional pembelajaran hibrida, Evaluasi efektivitas media digital, Pengelolaan Learning Management System (LMS), Inovasi teknologi pembelajaran berbasis industri',
            'PENATA KELOLA SISTEM DAN TEKNOLOGI INFORMASI' => 'Pengelolaan operasional SPBE, Administrasi server lokal, Penanganan insiden siber dasar, Dukungan teknis portal pelatihan SIAPkerja, Pemeliharaan basis data dan jaringan internal',
            'TEKNISI SARANA DAN PRASARANA' => 'Pemeliharaan instalasi listrik dan mekanikal workshop balai, Perawatan rutin gedung dan utilitas pelatihan, Penanganan kerusakan sarana fisik, Kalibrasi dan pengecekan kelayakan alat praktik, Pengelolaan K3 lingkungan fasilitas pelatihan',
            'KONSELOR SDM' => 'Konseling pengembangan karier pegawai, Asesmen potensi psikologis, Pemetaan kesejahteraan dan motivasi kerja aparatur, Pendampingan penyelesaian masalah kinerja, Fasilitasi pembinaan mental dan etos kerja',
            'PENGANTAR KERJA AHLI PERTAMA' => 'Analisis pasar kerja lokal dan regional Sulawesi Tenggara, Penyelenggaraan Job Fair dan bursa kerja khusus, Penyuluhan dan bimbingan karier lulusan vokasi, Penempatan tenaga kerja dan kemitraan DUDI, Pengelolaan informasi pasar kerja SIAPkerja',
            'AHLI PERTAMA PRANATA KOMPUTER' => 'Tata kelola arsitektur SPBE, Pengembangan sistem informasi kelembagaan, Keamanan informasi dan jaringan, Manajemen basis data, Integrasi layanan digital pelatihan vokasi',
            'TERAMPIL PRANATA KOMPUTER' => 'Pemeliharaan perangkat keras & jaringan, Instalasi sistem operasi dan utilitas, Pengelolaan backup data dan troubleshooting IT, Dukungan teknis perangkat komputer laboratorium, Pemantauan konektivitas infrastruktur jaringan',
            'PENATA LAKSANA BARANG TERAMPIL' => 'Inventarisasi BMN aplikasi SIMAN, Pengelolaan barang persediaan, Pengamanan dan pemeliharaan aset fisik balai, Pencatatan mutasi dan penghapusan BMN, Penyusunan laporan barang milik negara berkala',
            'PENATA LAYANAN OPERASIONAL' => 'Pengelolaan administrasi peserta pelatihan, Layanan helpdesk dan registrasi pelatihan vokasi, Penyiapan dokumen sertifikasi BNSP, Koordinasi jadwal dan ruang kelas pelatihan, Pelaporan data penyelenggaraan pelatihan',
            'PENGADMINISTRASI PERKANTORAN' => 'Penerimaan dan pendistribusian surat masuk/keluar, Penggandaan dan pengarsipan berkas dinas, Layanan administrasi umum, Penyiapan kebutuhan rapat dan kedinasan, Pengelolaan agenda pimpinan dan tata persuratan',
            'OPERATOR LAYANAN OPERASIONAL' => 'Pengoperasian sarana perkantoran, Layanan operasional harian balai, Pemeliharaan ketertiban administrasi ruang kerja, Dukungan logistik kegiatan pelatihan, Pelayanan informasi dasar tamu dan peserta',
        ];

        foreach ($pegawais as $data) {
            if (isset($globalSkjByJabatan[$data['jabatan']])) {
                $data['standar_kompetensi_jabatan'] = $globalSkjByJabatan[$data['jabatan']];
            }
            Pegawai::updateOrCreate(['nip' => $data['nip']], $data);
        }

        // Seed comprehensive gap analyses
        $analyses = [
            [
                'id_monev' => 'GAP-1794805930765',
                'nip' => '198309062006041007',
                'standar_kompetensi' => 'Penyusunan rencana pelatihan vokasi lanjutan, Pengelolaan program pelatihan kerja terakreditasi, Evaluasi program, Pengembangan metodologi pelatihan kerja',
                'kompetensi_saat_ini' => 'Penguasaan instruksi teknis kejuruan, pendampingan uji kompetensi peserta',
                'gap_kesenjangan' => 'Diklat Manajemen Pelatihan & Kepemimpinan Instruktur Madya',
                'rencana_pengembangan' => 'Pelatihan Klasikal / Bimtek',
                'target_jp' => 20,
                'jp_terealisasi' => 20,
                'status' => 'Memenuhi Hak 20 JP',
                'catatan' => 'Telah menyelesaikan Bimtek Manajemen Mutu Pelatihan Vokasi',
            ],
            [
                'id_monev' => 'GAP-1794805930766',
                'nip' => '198108022009121001',
                'standar_kompetensi' => 'Kepemimpinan strategis organisasi vokasi, Kebijakan kemitraan industri & DUDI, Akuntabilitas kinerja (SAKIP), Manajemen mutu lembaga pelatihan',
                'kompetensi_saat_ini' => 'Kepemimpinan manajerial, koordinasi lintas instansi ketenagakerjaan',
                'gap_kesenjangan' => 'Penguatan Kemitraan Strategis Dunia Usaha dan Dunia Industri (DUDI) Berkelanjutan',
                'rencana_pengembangan' => 'Pelatihan Klasikal / Workshop',
                'target_jp' => 30,
                'jp_terealisasi' => 30,
                'status' => 'Memenuhi Hak 20 JP',
                'catatan' => 'Selesai mengikuti Forum Kemitraan Vokasi Nasional Kemnaker',
            ],
            [
                'id_monev' => 'GAP-1794805930767',
                'nip' => '197707312003121007',
                'standar_kompetensi' => 'Manajemen ketatausahaan & kerumahtanggaan, Pengawasan pengelolaan BMN dan logistik, Disiplin aparatur',
                'kompetensi_saat_ini' => 'Pengelolaan administrasi kepegawaian internal dan operasional umum',
                'gap_kesenjangan' => 'Manajemen Pengadaan Barang/Jasa Pemerintah Tingkat Lanjutan',
                'rencana_pengembangan' => 'Pelatihan Klasikal / Bimtek',
                'target_jp' => 24,
                'jp_terealisasi' => 12,
                'status' => 'Belum Memenuhi',
                'catatan' => 'Sedang mengikuti e-learning LKPP PBJ Tingkat 1',
            ],
            [
                'id_monev' => 'GAP-1794805930768',
                'nip' => '19741105 199802 1 001',
                'standar_kompetensi' => 'Penyusunan rencana pelatihan vokasi lanjutan, Evaluasi dampak pelatihan, Pengembangan kurikulum',
                'kompetensi_saat_ini' => 'Instruksi praktikum bengkel mesin dan pengelasan',
                'gap_kesenjangan' => 'Sertifikasi Asesor Kompetensi Metodologi Pelatihan BNSP Terkini',
                'rencana_pengembangan' => 'Pelatihan Klasikal / Sertifikasi',
                'target_jp' => 20,
                'jp_terealisasi' => 0,
                'status' => 'Belum Memenuhi',
                'catatan' => 'Prioritas jadwal sertifikasi triwulan I 2026',
            ],
            [
                'id_monev' => 'GAP-1794805930769',
                'nip' => '19831106 201101 2 013',
                'standar_kompetensi' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan, Evaluasi hasil belajar',
                'kompetensi_saat_ini' => 'Pengajaran teori dan praktik kejuruan teknik otomotif',
                'gap_kesenjangan' => 'Pelatihan Teknologi Kendaraan Listrik (Electric Vehicle Training)',
                'rencana_pengembangan' => 'Magang / Praktek Kerja Industri',
                'target_jp' => 40,
                'jp_terealisasi' => 40,
                'status' => 'Memenuhi Hak 20 JP',
                'catatan' => 'Menyelesaikan magang industri di ATPM Otomotif 40 JP',
            ],
            [
                'id_monev' => 'GAP-1794805930770',
                'nip' => '19790122 201001 1 015',
                'standar_kompetensi' => 'Penyusunan modul pelatihan vokasi, Fasilitasi uji kompetensi, Pemeliharaan peralatan',
                'kompetensi_saat_ini' => 'Instruksi kejuruan teknologi informasi dan desain',
                'gap_kesenjangan' => 'Pengembangan Kurikulum Kecerdasan Buatan (AI for Vocational Training)',
                'rencana_pengembangan' => 'Pelatihan Non-Klasikal / E-learning',
                'target_jp' => 20,
                'jp_terealisasi' => 10,
                'status' => 'Belum Memenuhi',
                'catatan' => 'Sedang menyelesaikan modul MOOC AI Kemnaker',
            ],
            [
                'id_monev' => 'GAP-1794805930771',
                'nip' => '19710211 200701 2 014',
                'standar_kompetensi' => 'Penyusunan modul pelatihan vokasi, Pelaksanaan instruksi teknis kejuruan',
                'kompetensi_saat_ini' => 'Instruksi kejuruan pariwisata dan tata boga',
                'gap_kesenjangan' => 'Standarisasi Higiene Sanitasi Makanan & HACCP Internasional',
                'rencana_pengembangan' => 'Pelatihan Klasikal / Bimtek',
                'target_jp' => 20,
                'jp_terealisasi' => 20,
                'status' => 'Memenuhi Hak 20 JP',
                'catatan' => 'Sertifikat HACCP terbit dari Badan Nasional',
            ],
            [
                'id_monev' => 'GAP-1794805930772',
                'nip' => '19680406 200701 2 033',
                'standar_kompetensi' => 'Penyusunan rencana pelatihan vokasi, Evaluasi program pelatihan kerja',
                'kompetensi_saat_ini' => 'Pengajaran vokasi garmen & tata busana tingkat dasar',
                'gap_kesenjangan' => 'Digital Pattern Making & Fashion CAD Software',
                'rencana_pengembangan' => 'Pelatihan Klasikal / Bimtek',
                'target_jp' => 25,
                'jp_terealisasi' => 0,
                'status' => 'Kesenjangan Kritis',
                'catatan' => 'Perlu percepatan pengenalan software desain garmen',
            ],
            [
                'id_monev' => 'GAP-1794805930773',
                'nip' => '19750313 201001 2 003',
                'standar_kompetensi' => 'Pengelolaan program pelatihan terakreditasi, Evaluasi program',
                'kompetensi_saat_ini' => 'Administrasi dan evaluasi peserta diklat vokasi',
                'gap_kesenjangan' => 'Peningkatan Kemampuan Audit Mutu Internal Pelatihan Kerja (LA-LPK)',
                'rencana_pengembangan' => 'Pelatihan Klasikal / Sertifikasi',
                'target_jp' => 20,
                'jp_terealisasi' => 20,
                'status' => 'Memenuhi Hak 20 JP',
                'catatan' => 'Lulus Auditor Internal Lembaga Pelatihan Kerja',
            ],
        ];

        foreach ($analyses as $item) {
            AnalisisKesenjangan::updateOrCreate(['id_monev' => $item['id_monev']], $item);
        }
    }
}
