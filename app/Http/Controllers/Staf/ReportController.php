<?php

namespace App\Http\Controllers\Staf;

use App\Enums\Channel;
use App\Enums\RequestStatus;
use App\Exports\LetterRequestsExport;
use App\Http\Controllers\Controller;
use App\Models\LetterType;
use App\Models\VillageProfile;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class ReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display service reports page with filters & summary metrics.
     */
    public function index(Request $request): Response
    {
        $filters = $request->only(['start_date', 'end_date', 'letter_type_id', 'status', 'channel', 'search']);

        $records = $this->reportService->getPaginatedData($filters);
        $summary = $this->reportService->getSummary($filters);

        $letterTypes = LetterType::where('is_active', true)
            ->select('id', 'name', 'code')
            ->orderBy('name')
            ->get();

        $statuses = array_map(fn (RequestStatus $status) => [
            'value' => $status->value,
            'label' => $status->label(),
        ], RequestStatus::cases());

        $channels = array_map(fn (Channel $channel) => [
            'value' => $channel->value,
            'label' => $channel->label(),
        ], Channel::cases());

        return Inertia::render('Staf/Reports/Index', [
            'records' => $records,
            'summary' => $summary,
            'filters' => $filters,
            'letterTypes' => $letterTypes,
            'statuses' => $statuses,
            'channels' => $channels,
        ]);
    }

    /**
     * Export service report data to Excel (.xlsx) or PDF.
     */
    public function export(Request $request): BinaryFileResponse|HttpResponse
    {
        $filters = $request->only(['start_date', 'end_date', 'letter_type_id', 'status', 'channel', 'search']);
        $format = strtolower($request->input('format', 'excel'));

        $records = $this->reportService->getAllData($filters);
        $summary = $this->reportService->getSummary($filters);
        $village = VillageProfile::first() ?? new VillageProfile([
            'name' => 'Gelam Jaya',
            'district' => 'Pasar Kemis',
            'regency' => 'Kabupaten Tangerang',
        ]);

        $timestamp = Carbon::now()->format('Ymd_His');

        if ($format === 'pdf') {
            $periodText = 'Semua Periode';
            if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
                $periodText = Carbon::parse($filters['start_date'])->format('d/m/Y') . ' - ' . Carbon::parse($filters['end_date'])->format('d/m/Y');
            } elseif (!empty($filters['start_date'])) {
                $periodText = 'Mulai ' . Carbon::parse($filters['start_date'])->format('d/m/Y');
            } elseif (!empty($filters['end_date'])) {
                $periodText = 'Sampai ' . Carbon::parse($filters['end_date'])->format('d/m/Y');
            }

            $user = Auth::user();

            $pdf = Pdf::loadView('pdf.report', [
                'records' => $records,
                'summary' => $summary,
                'village' => $village,
                'periodText' => $periodText,
                'printedAt' => Carbon::now()->isoFormat('D MMMM Y, HH:mm') . ' WIB',
                'formattedCurrentDate' => Carbon::now()->isoFormat('D MMMM Y'),
                'printedBy' => $user?->name ?? 'Staf Pelayanan',
            ])->setPaper('a4', 'landscape');

            return $pdf->download("laporan-pelayanan-desa-gelam-jaya-{$timestamp}.pdf");
        }

        // Default: Excel Export (.xlsx)
        return Excel::download(
            new LetterRequestsExport($records),
            "laporan-pelayanan-desa-gelam-jaya-{$timestamp}.xlsx"
        );
    }
}
