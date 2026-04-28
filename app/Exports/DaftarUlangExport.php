<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DaftarUlangExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    /**
     * @param  array{tahun_ajaran?: int}  $filters
     */
    public function __construct(private array $filters = []) {}

    public function query(): Builder
    {
        return Mahasiswa::query()
            ->with([
                'jenjangStudi:id,singkatan',
                'jalurPendaftaran:id,nama',
                'seleksi.prodiLulus:id,nama',
                'keuangan:id,mahasiswa_id,va,kode_unik',
            ])
            ->whereHas('seleksi', fn ($q) => $q->where('daftar_ulang', true))
            ->when($this->filters['tahun_ajaran'] ?? null, fn ($q, $v) => $q->where('tahun_ajaran', $v))
            ->orderBy('id');
    }

    public function headings(): array
    {
        return [
            'No. Peserta', 'NIM', 'Nama Lengkap', 'Email', 'No. WA',
            'Prodi Lulus', 'Jalur', 'VA', 'Kode Unik',
            'Tgl Daftar Ulang', 'Verifikasi Berkas',
        ];
    }

    public function map($row): array
    {
        $s = $row->seleksi;

        return [
            $row->no_peserta,
            $row->nim,
            $row->nama_lengkap,
            $row->email,
            $row->no_wa,
            $s?->prodiLulus?->nama ?? '-',
            $row->jalurPendaftaran?->nama,
            $row->keuangan?->va,
            $row->keuangan?->kode_unik,
            $s?->daftar_ulang_tgl?->format('d-m-Y'),
            $s?->verifikasi_berkas ? 'SUDAH' : 'BELUM',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FEF3C7']]],
        ];
    }
}
