<?php

namespace App\Exports;

use App\Models\LetterRequest;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LetterRequestsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected Collection $records;
    protected int $rowNumber = 0;

    public function __construct(Collection $records)
    {
        $this->records = $records;
    }

    /**
     * @return Collection
     */
    public function collection(): Collection
    {
        return $this->records;
    }

    /**
     * Define header row.
     */
    public function headings(): array
    {
        return [
            'No.',
            'No. Registrasi',
            'Tanggal Pengajuan',
            'NIK Pemohon',
            'Nama Pemohon',
            'Jenis Layanan Surat',
            'Kanal (Channel)',
            'Keperluan',
            'Status',
            'Nomor Surat Resmi',
            'Tanggal Terbit Surat',
            'Penandatangan',
            'Tanggal Selesai',
        ];
    }

    /**
     * Map each row record.
     *
     * @param LetterRequest $req
     */
    public function map($req): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $req->registration_no,
            $req->created_at ? $req->created_at->format('d/m/Y H:i') : '-',
            $req->resident?->nik ? "'" . $req->resident->nik : '-',
            $req->resident?->name ?? '-',
            $req->letterType?->name ?? '-',
            strtoupper($req->channel?->value ?? 'DARING'),
            $req->purpose ?? '-',
            strtoupper(str_replace('_', ' ', $req->status?->value ?? '-')),
            $req->letter_number ?? '-',
            $req->letter_date ? $req->letter_date->format('d/m/Y') : '-',
            $req->signer?->name ?? '-',
            $req->completed_at ? $req->completed_at->format('d/m/Y H:i') : '-',
        ];
    }

    /**
     * Style sheet.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF047857'], // Emerald-700
                ],
            ],
        ];
    }
}
