<?php

namespace Tests\Feature;

use App\Enums\Channel;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Models\LetterRequest;
use App\Models\LetterType;
use App\Models\Official;
use App\Models\Resident;
use App\Models\User;
use App\Services\LetterNumberService;
use App\Services\LetterRenderService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterGenerationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staf;
    private User $wargaUser;
    private Resident $wargaResident;
    private Official $kadesSigner;
    private Official $nonSigner;
    private LetterType $skuType;
    private int $requestSeq = 1;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Desa',
            'email' => 'admin@gelamjaya.test',
            'password' => bcrypt('password'),
            'role' => Role::ADMIN,
            'is_active' => true,
        ]);

        $this->staf = User::create([
            'name' => 'Staf Pelayanan',
            'email' => 'staf@gelamjaya.test',
            'password' => bcrypt('password'),
            'role' => Role::STAF,
            'is_active' => true,
        ]);

        $this->wargaResident = Resident::create([
            'nik' => '3603120101900001',
            'name' => 'Budi Santoso',
            'birth_place' => 'Tangerang',
            'birth_date' => '1990-01-01',
            'gender' => 'L',
            'religion' => 'Islam',
            'marital_status' => 'Kawin',
            'occupation' => 'Wiraswasta',
            'address' => 'Kp. Gelam RT 001/002',
            'rt' => '001',
            'rw' => '002',
            'citizenship' => 'WNI',
            'is_verified' => true,
        ]);

        $this->wargaUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gelamjaya.test',
            'password' => bcrypt('password'),
            'role' => Role::WARGA,
            'resident_id' => $this->wargaResident->id,
            'is_active' => true,
        ]);

        $this->kadesSigner = Official::create([
            'name' => 'H. Mochamad Nur',
            'position' => 'Kepala Desa',
            'nip' => '197001012000031001',
            'can_sign' => true,
            'is_active' => true,
            'order' => 1,
        ]);

        $this->nonSigner = Official::create([
            'name' => 'Ahmad Staf',
            'position' => 'Kaur Keuangan',
            'nip' => '198501012010011002',
            'can_sign' => false,
            'is_active' => true,
            'order' => 2,
        ]);

        $this->skuType = LetterType::create([
            'code' => 'SKU',
            'name' => 'Surat Keterangan Usaha',
            'description' => 'Surat untuk keperluan usaha',
            'is_active' => true,
            'template' => '<p>Menerangkan bahwa {{nama}} memiliki usaha {{form.nama_usaha}} di bidang {{form.jenis_usaha}}.</p>',
            'form_fields' => [
                [
                    'name' => 'nama_usaha',
                    'label' => 'Nama Usaha',
                    'type' => 'text',
                    'required' => true,
                ],
                [
                    'name' => 'jenis_usaha',
                    'label' => 'Jenis Usaha / Bidang',
                    'type' => 'text',
                    'required' => true,
                ],
            ],
        ]);
    }

    private function createLetterRequest(array $overrides = []): LetterRequest
    {
        $seq = str_pad((string) $this->requestSeq++, 4, '0', STR_PAD_LEFT);

        return LetterRequest::create(array_merge([
            'registration_no' => 'REG-20261129-' . $seq,
            'resident_id' => $this->wargaResident->id,
            'letter_type_id' => $this->skuType->id,
            'submitted_by' => $this->wargaUser->id,
            'channel' => Channel::DARING,
            'status' => RequestStatus::DIPROSES,
            'purpose' => 'Keperluan perizinan usaha',
            'form_data' => [
                'nama_usaha' => 'Toko Berkah',
                'jenis_usaha' => 'Sembako',
            ],
        ], $overrides));
    }

    public function test_letter_number_service_generates_sequential_numbers_per_year(): void
    {
        $service = app(LetterNumberService::class);
        $date = Carbon::create(2026, 11, 15);

        // First letter
        $num1 = $service->generate($this->skuType, $date);
        $this->assertEquals('001/SKU/XI/2026', $num1);

        // Create request with that number
        $this->createLetterRequest([
            'letter_number' => $num1,
            'letter_date' => $date,
            'status' => RequestStatus::SIAP_DIAMBIL,
        ]);

        // Second letter in same year
        $num2 = $service->generate($this->skuType, $date);
        $this->assertEquals('002/SKU/XI/2026', $num2);

        // Next year resets sequence
        $nextYear = Carbon::create(2027, 1, 10);
        $num3 = $service->generate($this->skuType, $nextYear);
        $this->assertEquals('001/SKU/I/2027', $num3);
    }

    public function test_letter_render_service_replaces_placeholders_safely(): void
    {
        $service = app(LetterRenderService::class);

        $request = $this->createLetterRequest([
            'status' => RequestStatus::DIPROSES,
            'purpose' => 'Pengajuan KUR Bank <script>alert("xss")</script>',
            'form_data' => [
                'nama_usaha' => 'Toko Berkah & Sukses',
                'jenis_usaha' => 'Perdagangan Sembako <b>Laris</b>',
            ],
            'letter_number' => '001/SKU/XI/2026',
            'letter_date' => '2026-11-20',
            'signer_id' => $this->kadesSigner->id,
        ]);

        $renderedContent = $service->renderContent($request);

        // Assert placeholders are replaced
        $this->assertStringContainsString('Budi Santoso', $renderedContent);
        $this->assertStringContainsString('Toko Berkah &amp; Sukses', $renderedContent);
        // HTML tags should be escaped
        $this->assertStringNotContainsString('<b>Laris</b>', $renderedContent);
        $this->assertStringContainsString('&lt;b&gt;Laris&lt;/b&gt;', $renderedContent);

        // Test PDF generation produces valid PDF string
        $pdf = $service->renderPdf($request);
        $output = $pdf->output();

        $this->assertNotEmpty($output);
        $this->assertStringStartsWith('%PDF', $output);
    }

    public function test_letter_render_service_formats_income_deduplicates_dusun_and_removes_empty_parentheses(): void
    {
        $hamlet = \App\Models\Hamlet::create(['name' => 'Dusun II', 'head_name' => 'Askol']);
        $this->wargaResident->update(['hamlet_id' => $hamlet->id]);

        $sktmType = LetterType::create([
            'code' => 'SKTM',
            'name' => 'Surat Keterangan Tidak Mampu',
            'description' => 'SKTM',
            'is_active' => true,
            'template' => '<p>Alamat: {{alamat}}</p><p>Penghasilan: {{form.penghasilan_bulanan}}</p><p>Keperluan: {{keperluan}} ({{form.keperluan}})</p>',
            'form_fields' => [],
        ]);

        $service = app(LetterRenderService::class);

        // Numeric income -> Rp 1.500.000,-, Dusun II not duplicated, empty () removed
        $req1 = $this->createLetterRequest([
            'letter_type_id' => $sktmType->id,
            'purpose' => 'Beasiswa Pendidikan',
            'form_data' => ['penghasilan_bulanan' => '1500000'],
        ]);
        $rendered1 = $service->renderContent($req1);
        $this->assertStringContainsString('Dusun II, Desa', $rendered1);
        $this->assertStringNotContainsString('Dusun Dusun II', $rendered1);
        $this->assertStringContainsString('Rp 1.500.000,-', $rendered1);
        $this->assertStringNotContainsString('()', $rendered1);

        // Empty income -> fallback '-'
        $req2 = $this->createLetterRequest([
            'letter_type_id' => $sktmType->id,
            'purpose' => 'Bantuan Sosial',
            'form_data' => [],
        ]);
        $rendered2 = $service->renderContent($req2);
        $this->assertStringContainsString('Penghasilan: -', $rendered2);
    }

    public function test_staf_can_generate_letter_for_daring_request_in_diproses_status(): void
    {
        $request = $this->createLetterRequest([
            'channel' => Channel::DARING,
            'status' => RequestStatus::DIPROSES,
            'letter_number' => null,
            'letter_date' => null,
            'signer_id' => null,
        ]);

        $response = $this->actingAs($this->staf)->post("/staf/pengajuan/{$request->id}/generate", [
            'signer_id' => $this->kadesSigner->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $request->refresh();
        $this->assertNotNull($request->letter_number);
        $this->assertStringContainsString('/SKU/', $request->letter_number);
        $this->assertNotNull($request->letter_date);
        $this->assertEquals($this->kadesSigner->id, $request->signer_id);
        // Daring request automatically transitions to siap_diambil
        $this->assertEquals(RequestStatus::SIAP_DIAMBIL, $request->status);

        // Status log is created
        $this->assertDatabaseHas('request_status_logs', [
            'letter_request_id' => $request->id,
            'to_status' => RequestStatus::SIAP_DIAMBIL->value,
            'changed_by' => $this->staf->id,
        ]);
    }

    public function test_staf_can_generate_letter_for_luring_request(): void
    {
        $request = $this->createLetterRequest([
            'channel' => Channel::LURING,
            'status' => RequestStatus::DIPROSES,
            'letter_number' => null,
            'letter_date' => null,
            'signer_id' => null,
        ]);

        $response = $this->actingAs($this->staf)->post("/staf/pengajuan/{$request->id}/generate", [
            'signer_id' => $this->kadesSigner->id,
        ]);

        $response->assertRedirect();
        $request->refresh();
        $this->assertNotNull($request->letter_number);
        $this->assertEquals($this->kadesSigner->id, $request->signer_id);
        $this->assertNotNull($request->letter_date);
    }

    public function test_cannot_generate_letter_if_status_is_not_diproses(): void
    {
        $request = $this->createLetterRequest([
            'status' => RequestStatus::DIAJUKAN,
            'letter_number' => null,
        ]);

        $response = $this->actingAs($this->staf)->post("/staf/pengajuan/{$request->id}/generate", [
            'signer_id' => $this->kadesSigner->id,
        ]);

        $response->assertSessionHasErrors(['status']);
        $request->refresh();
        $this->assertNull($request->letter_number);
    }

    public function test_cannot_generate_letter_with_non_signing_or_inactive_official(): void
    {
        $request = $this->createLetterRequest([
            'status' => RequestStatus::DIPROSES,
            'letter_number' => null,
        ]);

        // Attempt with nonSigner (can_sign = false)
        $response = $this->actingAs($this->staf)->post("/staf/pengajuan/{$request->id}/generate", [
            'signer_id' => $this->nonSigner->id,
        ]);
        $response->assertSessionHasErrors(['signer_id']);

        // Attempt with inactive signer
        $inactiveSigner = Official::create([
            'name' => 'Sekdes Nonaktif',
            'position' => 'Sekretaris Desa',
            'can_sign' => true,
            'is_active' => false,
            'order' => 3,
        ]);

        $response2 = $this->actingAs($this->staf)->post("/staf/pengajuan/{$request->id}/generate", [
            'signer_id' => $inactiveSigner->id,
        ]);
        $response2->assertSessionHasErrors(['signer_id']);
    }

    public function test_staf_can_download_generated_letter_pdf(): void
    {
        $request = $this->createLetterRequest([
            'status' => RequestStatus::SIAP_DIAMBIL,
            'letter_number' => '001/SKU/XI/2026',
            'letter_date' => '2026-11-20',
            'signer_id' => $this->kadesSigner->id,
        ]);

        $response = $this->actingAs($this->staf)->get("/staf/pengajuan/{$request->id}/letter");

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_cannot_download_letter_if_not_yet_generated(): void
    {
        $request = $this->createLetterRequest([
            'status' => RequestStatus::DIPROSES,
            'letter_number' => null,
        ]);

        $response = $this->actingAs($this->staf)->get("/staf/pengajuan/{$request->id}/letter");

        $response->assertStatus(404);
    }

    public function test_warga_cannot_access_staf_generate_or_letter_endpoint(): void
    {
        $request = $this->createLetterRequest([
            'status' => RequestStatus::DIPROSES,
        ]);

        $response1 = $this->actingAs($this->wargaUser)->post("/staf/pengajuan/{$request->id}/generate", [
            'signer_id' => $this->kadesSigner->id,
        ]);
        $response1->assertStatus(403);

        $response2 = $this->actingAs($this->wargaUser)->get("/staf/pengajuan/{$request->id}/letter");
        $response2->assertStatus(403);
    }
}
