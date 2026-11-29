<?php

namespace Database\Seeders;

use App\Enums\Channel;
use App\Enums\RequestStatus;
use App\Models\LetterRequest;
use App\Models\LetterType;
use App\Models\Official;
use App\Models\RequestStatusLog;
use App\Models\Resident;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LetterRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $residents = Resident::where('is_verified', true)->get();
        if ($residents->isEmpty()) {
            return;
        }

        $letterTypes = LetterType::where('is_active', true)->get();
        if ($letterTypes->isEmpty()) {
            return;
        }

        $signer = Official::where('can_sign', true)->where('is_active', true)->first();
        $staf = User::where('role', \App\Enums\Role::STAF)->first() ?? User::first();
        $wargaUser = User::where('role', \App\Enums\Role::WARGA)->first() ?? User::first();

        $sampleData = [
            [
                'code' => 'SKU',
                'status' => RequestStatus::SELESAI,
                'channel' => Channel::DARING,
                'purpose' => 'Pengajuan Pinjaman Modal Usaha KUR BRI',
                'form_data' => ['nama_usaha' => 'Warung Kelontong Berkah', 'jenis_usaha' => 'Perdagangan Sembako', 'alamat_usaha' => 'Kp. Gelam RT 001/002'],
                'letter_number' => '001/SKU/XI/2026',
                'days_ago' => 12,
                'completed' => true,
            ],
            [
                'code' => 'SKD',
                'status' => RequestStatus::SELESAI,
                'channel' => Channel::LURING,
                'purpose' => 'Persyaratan Melamar Pekerjaan PT Panarub',
                'form_data' => ['alamat_domisili' => 'Perum Permata Gelam Blok A1 No. 5 RT 002/003'],
                'letter_number' => '002/SKD/XI/2026',
                'days_ago' => 9,
                'completed' => true,
            ],
            [
                'code' => 'SKTM',
                'status' => RequestStatus::SIAP_DIAMBIL,
                'channel' => Channel::DARING,
                'purpose' => 'Pengajuan Beasiswa Kuliah Mahasiswa Berprestasi',
                'form_data' => ['nama_orang_tua' => 'Suryanto', 'pekerjaan_orang_tua' => 'Buruh Lepas', 'penghasilan_orang_tua' => 'Rp 1.500.000', 'nama_sekolah' => 'Universitas Indonesia', 'jurusan' => 'Teknik Informatika'],
                'letter_number' => '003/SKTM/XI/2026',
                'days_ago' => 5,
                'completed' => false,
            ],
            [
                'code' => 'SKCK',
                'status' => RequestStatus::DIPROSES,
                'channel' => Channel::DARING,
                'purpose' => 'Pendaftaran CPNS Kemenkumham RI 2026',
                'form_data' => ['keperluan_skck' => 'Melengkapi Berkas Seleksi CPNS RI'],
                'letter_number' => null,
                'days_ago' => 3,
                'completed' => false,
            ],
            [
                'code' => 'SKBM',
                'status' => RequestStatus::DIAJUKAN,
                'channel' => Channel::DARING,
                'purpose' => 'Persyaratan Administrasi Pendaftaran Pernikahan di KUA Pasar Kemis',
                'form_data' => ['keperluan' => 'Pernikahan'],
                'letter_number' => null,
                'days_ago' => 1,
                'completed' => false,
            ],
            [
                'code' => 'SKU',
                'status' => RequestStatus::DIAJUKAN,
                'channel' => Channel::LURING,
                'purpose' => 'Pembukaan Rekening Giro Bank Mandiri',
                'form_data' => ['nama_usaha' => 'Bengkel Motor Gelam Jaya', 'jenis_usaha' => 'Jasa Servis Otomotif', 'alamat_usaha' => 'Jl. Raya Gelam Pasar Kemis'],
                'letter_number' => null,
                'days_ago' => 0,
                'completed' => false,
            ],
            [
                'code' => 'SKP',
                'status' => RequestStatus::DITOLAK,
                'channel' => Channel::DARING,
                'purpose' => 'Pindah ke Surabaya',
                'form_data' => ['alamat_tujuan' => 'Surabaya', 'alasan_pindah' => 'Kerja', 'jumlah_pengikut' => 1],
                'letter_number' => null,
                'days_ago' => 7,
                'completed' => false,
                'note' => 'Lampiran Kartu Keluarga asli belum diunggah dan foto KTP buram.',
            ],
        ];

        foreach ($sampleData as $idx => $sample) {
            $type = $letterTypes->firstWhere('code', $sample['code']) ?? $letterTypes->first();
            $res = $residents[$idx % $residents->count()];
            $createdDate = Carbon::now()->subDays($sample['days_ago'])->setHour(9 + $idx)->setMinute(15);
            $seqNo = str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT);
            $regNo = 'REG-' . $createdDate->format('Ymd') . '-' . $seqNo;

            $req = LetterRequest::firstOrCreate(
                ['registration_no' => $regNo],
                [
                    'resident_id' => $res->id,
                    'letter_type_id' => $type->id,
                    'submitted_by' => $sample['channel'] === Channel::DARING ? $wargaUser->id : $staf->id,
                    'channel' => $sample['channel'],
                    'status' => $sample['status'],
                    'purpose' => $sample['purpose'],
                    'form_data' => $sample['form_data'],
                    'status_note' => $sample['note'] ?? null,
                    'letter_number' => $sample['letter_number'],
                    'letter_date' => $sample['letter_number'] ? $createdDate->copy()->addDays(1) : null,
                    'signer_id' => $sample['letter_number'] ? $signer?->id : null,
                    'completed_at' => $sample['completed'] ? $createdDate->copy()->addDays(2) : null,
                    'created_at' => $createdDate,
                    'updated_at' => $createdDate->copy()->addDays(1),
                ]
            );

            // Create initial status log
            RequestStatusLog::firstOrCreate(
                [
                    'letter_request_id' => $req->id,
                    'to_status' => $sample['status']->value,
                ],
                [
                    'from_status' => null,
                    'note' => $sample['note'] ?? 'Status awal tercatat di sistem.',
                    'changed_by' => $staf->id,
                    'created_at' => $createdDate,
                ]
            );
        }
    }
}
