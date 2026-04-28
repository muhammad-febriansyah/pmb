<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\Setting;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class KartuPesertaService
{
    public function render(Mahasiswa $mhs): Response
    {
        $mhs->loadMissing([
            'jenjangStudi:id,nama,singkatan',
            'jalurPendaftaran:id,nama',
            'pilihanProdi.programStudi:id,nama,singkatan',
        ]);

        $qrPayload = json_encode([
            'no' => $mhs->no_peserta,
            'nim' => $mhs->nim,
            'nm' => $mhs->nama_lengkap,
            'th' => $mhs->tahun_ajaran,
        ]);

        // Generate SVG via <rect> per modul — DomPDF gagal render <g transform="scale(...)">
        // dari simple-qrcode default, dan PNG butuh imagick.
        $qrSvg = $this->buildQrSvg($qrPayload, 19);

        $fotoPath = $this->resolveFotoPath($mhs->foto);

        $pdf = Pdf::loadView('pdf.kartu-peserta', [
            'mhs' => $mhs,
            'qrSvg' => $qrSvg,
            'fotoPath' => $fotoPath,
            'institusi' => Setting::getValue('web_name', 'PMB'),
            'alamat' => Setting::getValue('address', ''),
            'kontak' => Setting::getValue('panitia_wa', '') ?: Setting::getValue('telephone', ''),
        ])->setPaper([0, 0, 297.64, 419.53]); // A6 portrait points (105×148mm)

        $filename = 'kartu-peserta-'.($mhs->no_peserta ?: $mhs->id).'.pdf';

        return $pdf->stream($filename);
    }

    /**
     * Build QR sebagai SVG `<rect>` per modul. DomPDF render-friendly
     * (tanpa `<g transform="scale">` yang error di DomPDF).
     */
    private function buildQrSvg(string $payload, int $sizeMm): string
    {
        $matrix = Encoder::encode($payload, ErrorCorrectionLevel::M())->getMatrix();
        $modules = $matrix->getWidth();
        $cell = round($sizeMm / $modules, 4);
        $size = $cell * $modules;

        $rects = '';
        for ($y = 0; $y < $modules; $y++) {
            for ($x = 0; $x < $modules; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $rx = round($x * $cell, 4);
                    $ry = round($y * $cell, 4);
                    $rects .= '<rect x="'.$rx.'" y="'.$ry.'" width="'.$cell.'" height="'.$cell.'" fill="#052e1a"/>';
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'mm" height="'.$size.'mm" viewBox="0 0 '.$size.' '.$size.'">'
            .'<rect width="'.$size.'" height="'.$size.'" fill="#ffffff"/>'
            .$rects
            .'</svg>';
    }

    private function resolveFotoPath(?string $foto): ?string
    {
        if (! $foto || $foto === 'no_photo.jpg') {
            return null;
        }
        $candidates = [
            public_path('uploads/'.$foto),
            public_path('uploads/peserta/'.$foto),
            public_path('storage/'.$foto),
            storage_path('app/public/'.$foto),
        ];
        foreach ($candidates as $p) {
            if (is_file($p)) {
                return $p;
            }
        }

        return null;
    }
}
