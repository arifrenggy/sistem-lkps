<?php

namespace Tests\Feature;

use App\Models\LkpsEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnggahDanTinjauBerkasTest extends TestCase
{
    use RefreshDatabase;

    private function kaprodi(): User
    {
        return User::create([
            'name' => 'Kaprodi Uji', 'email' => 'kaprodi.uji@kampus.ac.id',
            'password' => bcrypt('password'), 'role' => 'kaprodi', 'prodi' => 'Teknik Informatika',
        ]);
    }

    private function dosen(): User
    {
        return User::create([
            'name' => 'Dosen Uji', 'email' => 'dosen.uji@kampus.ac.id',
            'password' => bcrypt('password'), 'role' => 'dosen', 'prodi' => 'Teknik Informatika',
        ]);
    }

    public function test_kaprodi_unggah_berkas_bukti_pada_form_lkps(): void
    {
        Storage::fake('public');

        $this->actingAs($this->kaprodi())
            ->post('/kaprodi/kelola-prodi/1.A.2', [
                'sumber_pendanaan' => 'DRTPM',
                'dana_ts2' => 100, 'dana_ts1' => 150, 'dana_ts' => 200,
                'berkas_bukti' => UploadedFile::fake()->create('bukti.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect();

        $entry = LkpsEntry::where('kode_tabel', '1.A.2')->first();
        $this->assertNotNull($entry, 'Entri 1.A.2 tidak tersimpan');
        $this->assertNotEmpty($entry->berkas_bukti, 'Nama berkas tidak tersimpan di database');
        Storage::disk('public')->assertExists($entry->berkas_bukti);
    }

    public function test_dosen_unggah_berkas_pada_instrumen(): void
    {
        Storage::fake('public');

        $this->actingAs($this->dosen())
            ->post('/dosen/instrumen/3.A.2', [
                'nama_dtpr' => 'Dosen Uji',
                'judul_penelitian' => 'Deteksi Karhutla',
                'jumlah_mahasiswa' => 2,
                'berkas_bukti' => UploadedFile::fake()->create('bukti.pdf', 90, 'application/pdf'),
            ])
            ->assertRedirect();

        $entry = LkpsEntry::where('kode_tabel', '3.A.2')->first();
        $this->assertNotNull($entry);
        $this->assertNotEmpty($entry->judul, 'Judul penelitian wajib tersimpan');
        $this->assertNotEmpty($entry->berkas_bukti);
    }

    public function test_berkas_bisa_ditinjau_lewat_rute_kaprodi(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('bukti-lkps/contoh.pdf', 'isi');

        $this->actingAs($this->kaprodi())
            ->get('/kaprodi/berkas/contoh.pdf')
            ->assertOk();
    }

    public function test_berkas_unggahan_dosen_bisa_ditinjau(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('berkas_dosen/bukti-dosen.pdf', 'isi');

        $this->actingAs($this->kaprodi())
            ->get('/kaprodi/berkas/bukti-dosen.pdf')
            ->assertOk();
    }

    public function test_berkas_tidak_dikenal_menghasilkan_404(): void
    {
        Storage::fake('public');

        $this->actingAs($this->kaprodi())
            ->get('/kaprodi/berkas/tidak-ada.pdf')
            ->assertNotFound();
    }

    public function test_ekspor_dokumen_tiga_format(): void
    {
        Storage::fake('public');

        $dosen = $this->dosen();
        \App\Models\LecturerSubmission::create([
            'user_id' => $dosen->id,
            'kode_tabel' => '3.A.2',
            'nama_modul' => 'Penelitian',
            'judul_kegiatan' => 'Ekspor uji',
            'tahun_periode' => 'TS',
            'jumlah_mahasiswa' => 1,
            'status_verifikasi' => 'Pending',
        ]);

        $staf = User::create([
            'name' => 'Staf Uji', 'email' => 'staf.uji@kampus.ac.id',
            'password' => bcrypt('password'), 'role' => 'staf', 'prodi' => 'Teknik Informatika',
        ]);

        $sub = \App\Models\LecturerSubmission::first();

        foreach (['PDF', 'Excel', 'Word'] as $format) {
            $res = $this->actingAs($staf)->get('/staf/export-dokumen?sumber=dosen&id=' . $sub->id . '&format=' . $format);
            $res->assertOk();
            $this->assertStringContainsString('attachment', (string) $res->headers->get('content-disposition'));
        }
    }

    public function test_pengajuan_dosen_lama_dengan_berkas_tetap_berjalan(): void
    {
        Storage::fake('public');

        $dosen = $this->dosen();

        $this->actingAs($dosen)
            ->post('/dosen/pengajuan', [
                'kode_tabel' => '3.A.2',
                'nama_modul' => 'Penelitian',
                'judul_kegiatan' => 'Uji pengajuan lama',
                'tahun_periode' => 'TS',
                'jumlah_mahasiswa' => 1,
                'berkas_bukti' => UploadedFile::fake()->create('bukti.pdf', 50, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('lecturer_submissions', 1);
    }
}
