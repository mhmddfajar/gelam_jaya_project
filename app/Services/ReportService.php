<?php

namespace App\Services;

use App\Enums\Channel;
use App\Enums\RequestStatus;
use App\Models\LetterRequest;
use App\Models\LetterType;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ReportService
{
    /**
     * Build base query with applied filters.
     */
    public function buildQuery(array $filters): Builder
    {
        $query = LetterRequest::with(['resident', 'letterType', 'signer'])
            ->latest('created_at');

        // Filter rentang tanggal (start_date & end_date)
        if (!empty($filters['start_date'])) {
            $startDate = Carbon::parse($filters['start_date'])->startOfDay();
            $query->where('created_at', '>=', $startDate);
        }

        if (!empty($filters['end_date'])) {
            $endDate = Carbon::parse($filters['end_date'])->endOfDay();
            $query->where('created_at', '<=', $endDate);
        }

        // Filter jenis surat
        if (!empty($filters['letter_type_id'])) {
            $query->where('letter_type_id', $filters['letter_type_id']);
        }

        // Filter status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter channel (daring / luring)
        if (!empty($filters['channel'])) {
            $query->where('channel', $filters['channel']);
        }

        // Search query (nomor registrasi atau nama pemohon)
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function (Builder $q) use ($search) {
                $q->where('registration_no', 'like', "%{$search}%")
                  ->orWhere('letter_number', 'like', "%{$search}%")
                  ->orWhereHas('resident', function (Builder $resQ) use ($search) {
                      $resQ->where('name', 'like', "%{$search}%")
                           ->orWhere('nik', 'like', "%{$search}%");
                  });
            });
        }

        return $query;
    }

    /**
     * Get paginated report records for UI display.
     */
    public function getPaginatedData(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($filters)->paginate($perPage)->withQueryString();
    }

    /**
     * Get full collection for file export (Excel / PDF).
     */
    public function getAllData(array $filters): Collection
    {
        return $this->buildQuery($filters)->get();
    }

    /**
     * Calculate summary metrics based on applied filters.
     */
    public function getSummary(array $filters): array
    {
        $query = $this->buildQuery($filters);

        $all = $query->get();
        $total = $all->count();

        $daring = $all->where('channel', Channel::DARING)->count();
        $luring = $all->where('channel', Channel::LURING)->count();

        $diajukan = $all->where('status', RequestStatus::DIAJUKAN)->count();
        $diverifikasi = $all->where('status', RequestStatus::DIVERIFIKASI)->count();
        $diproses = $all->where('status', RequestStatus::DIPROSES)->count();
        $perluPerbaikan = $all->where('status', RequestStatus::PERLU_PERBAIKAN)->count();
        $siapDiambil = $all->where('status', RequestStatus::SIAP_DIAMBIL)->count();
        $selesai = $all->where('status', RequestStatus::SELESAI)->count();
        $ditolak = $all->where('status', RequestStatus::DITOLAK)->count();

        return [
            'total' => $total,
            'daring' => $daring,
            'luring' => $luring,
            'diajukan' => $diajukan,
            'diproses' => $diverifikasi + $diproses,
            'perlu_perbaikan' => $perluPerbaikan,
            'siap_diambil' => $siapDiambil,
            'selesai' => $selesai,
            'ditolak' => $ditolak,
            'daring_percentage' => $total > 0 ? round(($daring / $total) * 100, 1) : 0,
            'luring_percentage' => $total > 0 ? round(($luring / $total) * 100, 1) : 0,
            'completion_rate' => $total > 0 ? round(($selesai / $total) * 100, 1) : 0,
        ];
    }
}
