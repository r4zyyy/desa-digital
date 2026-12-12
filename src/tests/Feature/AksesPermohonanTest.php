<?php

namespace Tests\Feature;

use App\Models\Permohonan;
use App\Models\User;
use App\Models\JenisLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AksesPermohonanTest extends TestCase
{
    use RefreshDatabase;

        protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }
    private function buatUser(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function buatPermohonan(User $pemilik, string $status = 'draft'): Permohonan
    {
        $layanan = JenisLayanan::create(['nama' => 'Layanan '.Str::random(5)]);

        $p = new Permohonan(['jenis_layanan_id' => $layanan->id, 'keperluan' => 'uji']);
        $p->forceFill([
            'nomor' => 'SIM-'.Str::upper(Str::random(8)),
            'user_id' => $pemilik->id,
            'status' => $status,
        ])->save();

        return $p;
    }

    public function test_hanya_pemilik_yang_boleh_membuka_permohonan(): void
    {
        $a = $this->buatUser('warga');
        $b = $this->buatUser('warga');
        $petugas = $this->buatUser('petugas');
        $p = $this->buatPermohonan($a);

        $this->actingAs($a)->get("/permohonan/{$p->id}")->assertOk();
        $this->actingAs($b)->get("/permohonan/{$p->id}")->assertForbidden();
        $this->actingAs($petugas)->get("/permohonan/{$p->id}")->assertForbidden(); // masih draft
    }

    public function test_petugas_boleh_membuka_permohonan_yang_sudah_diajukan(): void
    {
        $a = $this->buatUser('warga');
        $petugas = $this->buatUser('petugas');
        $p = $this->buatPermohonan($a, 'diajukan');

        $this->actingAs($petugas)->get("/permohonan/{$p->id}")->assertOk();
    }

    public function test_warga_tidak_boleh_masuk_halaman_petugas(): void
    {
        $warga = $this->buatUser('warga');

        $this->actingAs($warga)->get('/petugas/layanan')->assertForbidden();
        $this->actingAs($warga)->get('/petugas/permohonan')->assertForbidden();
    }

    public function test_warga_tidak_boleh_memverifikasi(): void
    {
        $a = $this->buatUser('warga');
        $p = $this->buatPermohonan($a, 'diajukan');

        $this->actingAs($a)
            ->post("/petugas/permohonan/{$p->id}/verifikasi", ['keputusan' => 'disetujui'])
            ->assertForbidden();

        $this->assertSame('diajukan', $p->fresh()->status);
    }

    public function test_pdf_hanya_untuk_pemilik_dan_setelah_disetujui(): void
    {
        $a = $this->buatUser('warga');
        $b = $this->buatUser('warga');
        $draft = $this->buatPermohonan($a, 'draft');
        $setuju = $this->buatPermohonan($a, 'disetujui');

        $this->actingAs($a)->get("/permohonan/{$draft->id}/pdf")->assertForbidden();
        $this->actingAs($b)->get("/permohonan/{$setuju->id}/pdf")->assertForbidden();
        $this->actingAs($a)->get("/permohonan/{$setuju->id}/pdf")->assertOk();
    }

    public function test_upload_berkas_divalidasi(): void
    {
        Storage::fake('local');

        $a = $this->buatUser('warga');
        $p = $this->buatPermohonan($a);
        $syarat = $p->layanan->persyaratan()->create(['nama' => 'Surat RT', 'wajib' => true]);

        $this->actingAs($a)
            ->post("/permohonan/{$p->id}/berkas", [
                'persyaratan_id' => $syarat->id,
                'file' => UploadedFile::fake()->create('virus.exe', 10),
            ])
            ->assertSessionHasErrors('file');

        $this->actingAs($a)
            ->post("/permohonan/{$p->id}/berkas", [
                'persyaratan_id' => $syarat->id,
                'file' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionDoesntHaveErrors();

        $this->assertDatabaseCount('berkas', 1);
    }
}