<?php

namespace Tests\Feature;

use App\Enums\Channel;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Exports\LetterRequestsExport;
use App\Models\LetterRequest;
use App\Models\LetterType;
use App\Models\Resident;
use App\Models\User;
use App\Models\VillageProfile;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class DashboardAndReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staf;
    private User $wargaUser;
    private Resident $resident;
    private LetterType $skuType;
    private LetterType $skdType;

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

        $this->resident = Resident::create([
            'nik' => '3603120101900001',
            'name' => 'Budi Santoso',
            'birth_place' => 'Tangerang',
            'birth_date' => '1990-01-01',
            'gender' => 'L',
            'religion' => 'Islam',
            'marital_status' => 'Kawin',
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
            'resident_id' => $this->resident->id,
            'is_active' => true,
        ]);

        VillageProfile::create([
            'name' => 'Gelam Jaya',
            'district' => 'Pasar Kemis',
            'regency' => 'Kabupaten Tangerang',
            'province' => 'Banten',
            'postal_code' => '15560',
            'address' => 'Jl. Villa Regency Tangerang II No. 01',
        ]);

        $this->skuType = LetterType::create([
            'code' => 'SKU',
            'name' => 'Surat Keterangan Usaha',
            'description' => 'Izin usaha',
            'is_active' => true,
            'template' => 'Surat SKU untuk {{nama}}',
            'form_fields' => [],
        ]);

        $this->skdType = LetterType::create([
            'code' => 'SKD',
            'name' => 'Surat Keterangan Domisili',
            'description' => 'Keterangan domisili',
            'is_active' => true,
            'template' => 'Surat SKD untuk {{nama}}',
            'form_fields' => [],
        ]);
    }

    public function test_admin_and_staf_can_access_dashboard_with_metrics(): void
    {
        // 1. Guest access redirects to login
        $this->get('/dashboard')->assertRedirect('/login');

        // Create sample requests
        LetterRequest::create([
            'registration_no' => 'REG-20261129-0001',
            'resident_id' => $this->resident->id,
            'letter_type_id' => $this->skuType->id,
            'submitted_by' => $this->wargaUser->id,
            'channel' => Channel::DARING,
            'status' => RequestStatus::DIAJUKAN,
            'purpose' => 'Usaha',
        ]);

        LetterRequest::create([
            'registration_no' => 'REG-20261129-0002',
            'resident_id' => $this->resident->id,
            'letter_type_id' => $this->skdType->id,
            'submitted_by' => $this->staf->id,
            'channel' => Channel::LURING,
            'status' => RequestStatus::SELESAI,
            'purpose' => 'Kerja',
        ]);

        // 2. Admin access /dashboard
        $responseAdmin = $this->actingAs($this->admin)->get('/dashboard');
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertInertia(fn ($page) => $page
            ->component('Admin/Dashboard')
            ->has('metrics')
            ->has('recentRequests')
            ->has('hamletDistribution')
        );

        // 3. Staf access /dashboard
        $responseStaf = $this->actingAs($this->staf)->get('/dashboard');
        $responseStaf->assertStatus(200);
        $responseStaf->assertInertia(fn ($page) => $page
            ->component('Staf/Dashboard')
            ->has('metrics')
            ->has('recentRequests')
        );

        // 4. Warga access /dashboard redirects to /warga/pengajuan
        $responseWarga = $this->actingAs($this->wargaUser)->get('/dashboard');
        $responseWarga->assertRedirect('/warga/pengajuan');
    }

    public function test_staf_and_admin_can_filter_service_reports(): void
    {
        // Request 1: SKU, Daring, Selesai, 10 days ago
        $req1 = LetterRequest::create([
            'registration_no' => 'REG-20261119-0001',
            'resident_id' => $this->resident->id,
            'letter_type_id' => $this->skuType->id,
            'submitted_by' => $this->wargaUser->id,
            'channel' => Channel::DARING,
            'status' => RequestStatus::SELESAI,
            'purpose' => 'Usaha',
        ]);
        $req1->created_at = Carbon::now()->subDays(10);
        $req1->saveQuietly();

        // Request 2: SKD, Luring, Diproses, today
        $req2 = LetterRequest::create([
            'registration_no' => 'REG-20261129-0002',
            'resident_id' => $this->resident->id,
            'letter_type_id' => $this->skdType->id,
            'submitted_by' => $this->staf->id,
            'channel' => Channel::LURING,
            'status' => RequestStatus::DIPROSES,
            'purpose' => 'Domisili',
        ]);

        // Access report without filter (total 2 records)
        $response = $this->actingAs($this->staf)->get('/staf/laporan');
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Staf/Reports/Index')
            ->has('records.data', 2)
            ->where('summary.total', 2)
        );

        // Filter by channel = daring (only 1 record)
        $responseDaring = $this->actingAs($this->staf)->get('/staf/laporan?channel=daring');
        $responseDaring->assertInertia(fn ($page) => $page
            ->has('records.data', 1)
            ->where('records.data.0.registration_no', 'REG-20261119-0001')
        );

        // Filter by letter_type_id = SKD (only 1 record)
        $responseSkd = $this->actingAs($this->staf)->get("/staf/laporan?letter_type_id={$this->skdType->id}");
        $responseSkd->assertInertia(fn ($page) => $page
            ->has('records.data', 1)
            ->where('records.data.0.registration_no', 'REG-20261129-0002')
        );

        // Filter by date range (only today) -> only req2
        $todayStr = Carbon::now()->format('Y-m-d');
        $responseDate = $this->actingAs($this->staf)->get("/staf/laporan?start_date={$todayStr}&end_date={$todayStr}");
        $responseDate->assertInertia(fn ($page) => $page
            ->has('records.data', 1)
            ->where('records.data.0.registration_no', 'REG-20261129-0002')
        );
    }

    public function test_staf_can_export_reports_to_excel_and_pdf(): void
    {
        $this->freezeTime();

        LetterRequest::create([
            'registration_no' => 'REG-20261129-0001',
            'resident_id' => $this->resident->id,
            'letter_type_id' => $this->skuType->id,
            'submitted_by' => $this->wargaUser->id,
            'channel' => Channel::DARING,
            'status' => RequestStatus::SELESAI,
            'purpose' => 'Ekspor Test',
            'letter_number' => '001/SKU/XI/2026',
            'letter_date' => Carbon::now(),
        ]);

        // Export Excel (.xlsx) using Excel::fake()
        Excel::fake();
        $excelResponse = $this->actingAs($this->staf)->get('/staf/laporan/export?format=excel');
        $excelResponse->assertStatus(200);
        Excel::assertDownloaded('laporan-pelayanan-desa-gelam-jaya-' . Carbon::now()->format('Ymd_His') . '.xlsx', function (LetterRequestsExport $export) {
            return $export->collection()->count() === 1;
        });

        // Export PDF (.pdf)
        $pdfResponse = $this->actingAs($this->staf)->get('/staf/laporan/export?format=pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_warga_cannot_access_reports_or_export(): void
    {
        $this->actingAs($this->wargaUser)->get('/staf/laporan')->assertStatus(403);
        $this->actingAs($this->wargaUser)->get('/staf/laporan/export')->assertStatus(403);
    }

    public function test_admin_can_access_and_update_village_settings(): void
    {
        // Admin access /admin/pengaturan
        $response = $this->actingAs($this->admin)->get('/admin/pengaturan');
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Village/Identity')
            ->has('profile')
        );

        // Admin update /admin/pengaturan
        $updateResponse = $this->actingAs($this->admin)->put('/admin/pengaturan', [
            'name' => 'Gelam Jaya Baru',
            'district' => 'Pasar Kemis',
            'regency' => 'Kabupaten Tangerang',
            'province' => 'Banten',
            'address' => 'Jl. Merdeka No. 99',
            'phone' => '0215901234',
            'email' => 'admin@gelamjaya.desa.id',
            'postal_code' => '15560',
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('village_profiles', [
            'name' => 'Gelam Jaya Baru',
            'phone' => '0215901234',
        ]);

        // Staf forbidden from /admin/pengaturan
        $this->actingAs($this->staf)->get('/admin/pengaturan')->assertStatus(403);
        $this->actingAs($this->staf)->put('/admin/pengaturan', [])->assertStatus(403);

        // Warga forbidden from /admin/pengaturan
        $this->actingAs($this->wargaUser)->get('/admin/pengaturan')->assertStatus(403);
    }

    public function test_admin_cannot_deactivate_or_delete_own_account(): void
    {
        // Toggle active self
        $toggleResponse = $this->actingAs($this->admin)->patch("/admin/pengguna/{$this->admin->id}/toggle-active");
        $toggleResponse->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);

        // Delete self
        $deleteResponse = $this->actingAs($this->admin)->delete("/admin/pengguna/{$this->admin->id}");
        $deleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }
}
