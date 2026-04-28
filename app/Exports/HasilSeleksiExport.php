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

class HasilSeleksiExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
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
                'seleksi.userInputSeleksi:id,name',
            ])
            ->whereHas('seleksi', fn ($q) => $q->whereNotNull('status_seleksi'))
            ->when($this->filters['tahun_ajaran'] ?? null, fn ($q, $v) => $q->where('tahun_ajaran', $v))
            ->orderBy('id');
    }

    public function headings(): array
    {
        return [
            'No. Peserta', 'Nama Lengkap', 'Jenjang', 'Jalur',
            'Status', 'Prodi Lulus', 'Tgl Input', 'Petugas',
            'Tahun Ajaran',
        ];
    }

    public function map($row): array
    {
        $s = $row->seleksi;

        return [
            $row->no_peserta,
            $row->nama_lengkap,
            $row->jenjangStudi?->singkatan,
            $row->jalurPendaftaran?->nama,
            $s?->status_seleksi,
            $s?->prodiLulus?->nama ?? '-',
            $s?->tgl_input_seleksi?->format('d-m-Y H:i'),
            $s?->userInputSeleksi?->name ?? '-',
            $row->tahun_ajaran,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'D1FAE5']]],
        ];
    }
}
