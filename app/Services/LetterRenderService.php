<?php

namespace App\Services;

use App\Models\LetterRequest;
use App\Models\VillageProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfWrapper;
use Carbon\Carbon;
use Illuminate\Support\Str;

class LetterRenderService
{
    /**
     * Render the template body text with all placeholders replaced safely.
     */
    public function renderContent(LetterRequest $letterRequest): string
    {
        $letterRequest->loadMissing([
            'resident.hamlet',
            'letterType',
            'signer',
        ]);

        $resident = $letterRequest->resident;
        $letterType = $letterRequest->letterType;
        $signer = $letterRequest->signer;
        $village = VillageProfile::current();

        $template = $letterType->template ?? '';

        // Format dates in Indonesian locale
        $birthDate = $resident && $resident->birth_date
            ? Carbon::parse($resident->birth_date)->locale('id')->translatedFormat('d F Y')
            : '-';
        $letterDate = $letterRequest->letter_date
            ? Carbon::parse($letterRequest->letter_date)->locale('id')->translatedFormat('d F Y')
            : Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');

        // Format address
        $fullAddress = '';
        if ($resident) {
            $fullAddress = $resident->address;
            if ($resident->rt && $resident->rw) {
                $fullAddress .= " RT {$resident->rt} / RW {$resident->rw}";
            }
            if ($resident->hamlet) {
                $hamletName = trim($resident->hamlet->name);
                if (stripos($hamletName, 'dusun') === 0) {
                    $fullAddress .= ", {$hamletName}";
                } else {
                    $fullAddress .= ", Dusun {$hamletName}";
                }
            }
            $fullAddress .= ", Desa " . ($village->name ?? 'Gelam Jaya');
        }

        // Standard placeholders dictionary
        $replacements = [
            'nama' => $resident?->name ?? '',
            'nik' => $resident?->nik ?? '',
            'tempat_tanggal_lahir' => ($resident?->birth_place ?? '-') . ', ' . $birthDate,
            'jenis_kelamin' => ($resident?->gender === 'L') ? 'Laki-laki' : 'Perempuan',
            'agama' => $resident?->religion ?? '',
            'status_perkawinan' => $resident?->marital_status ?? '',
            'pekerjaan' => $resident?->occupation ?: '-',
            'alamat' => $fullAddress,
            'keperluan' => $letterRequest->purpose ?? '',
            'nomor_surat' => $letterRequest->letter_number ?? '-',
            'tanggal_surat' => $letterDate,
            'nama_desa' => $village->name ?? 'Gelam Jaya',
            'kecamatan' => $village->district ?? 'Pasar Kemis',
            'kabupaten' => $village->regency ?? 'Kabupaten Tangerang',
            'nama_penandatangan' => $signer?->name ?? '-',
            'jabatan_penandatangan' => $signer?->position ?? '-',
        ];

        // Dynamic form_data placeholders
        $formData = $letterRequest->form_data ?? [];
        if (is_array($formData)) {
            foreach ($formData as $k => $v) {
                $val = is_array($v) ? implode(', ', $v) : (string) ($v ?? '');
                if ($k === 'penghasilan_bulanan') {
                    $val = $this->formatRupiah($val);
                }
                $replacements['form.' . $k] = $val;
            }
        }

        if (!array_key_exists('form.penghasilan_bulanan', $replacements)) {
            $replacements['form.penghasilan_bulanan'] = '-';
        }

        // Replace all placeholders matching {{ key }} or {{form.key}}
        $rendered = preg_replace_callback('/\{\{\s*([a-zA-Z0-9_\.]+)\s*\}\}/', function ($matches) use ($replacements) {
            $key = $matches[1];
            if (array_key_exists($key, $replacements)) {
                $val = (string) $replacements[$key];
                return nl2br(htmlspecialchars($val, ENT_QUOTES, 'UTF-8'));
            }

            return '';
        }, $template);

        // Clean up any empty parentheses left by optional placeholders
        return preg_replace('/\s*\(\s*\)/', '', $rendered);
    }

    /**
     * Format numeric income values safely as Rupiah string.
     */
    private function formatRupiah(string $value): string
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return '-';
        }

        $digitsOnly = preg_replace('/[^\d]/', '', $trimmed);
        if ($digitsOnly !== '' && preg_match('/^\d[\d.,\s]*$/', preg_replace('/^rp\.?\s*/i', '', $trimmed))) {
            return 'Rp ' . number_format((float) $digitsOnly, 0, ',', '.') . ',-';
        }

        return $trimmed;
    }

    /**
     * Render the letter PDF document using Barryvdh DomPDF.
     */
    public function renderPdf(LetterRequest $letterRequest): DomPdfWrapper
    {
        $letterRequest->loadMissing([
            'resident.hamlet',
            'letterType',
            'signer',
        ]);

        $renderedContent = $this->renderContent($letterRequest);
        $village = VillageProfile::current();
        $signer = $letterRequest->signer;

        $formattedLetterDate = $letterRequest->letter_date
            ? Carbon::parse($letterRequest->letter_date)->locale('id')->translatedFormat('d F Y')
            : Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');

        $pdf = Pdf::loadView('pdf.letter', [
            'letterRequest' => $letterRequest,
            'renderedContent' => $renderedContent,
            'village' => $village,
            'signer' => $signer,
            'formattedLetterDate' => $formattedLetterDate,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }
}
