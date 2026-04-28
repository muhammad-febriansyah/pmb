<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapProdiExport implements FromCollection, ShouldAutoSize, WithHeadings, WithStyles
{
    /**
     * @param  array{tahun_ajaran?: int}  $filters
     */
    public function __construct(private array $filters = []) {}

    public function collection(): Collection
    {
        return DB::table('program_studis')
            ->select([
                'program_studis.kode_dikti',
                'program_studis.nama as prodi',
                'jenjang_studis.singkatan as jenjang',
                DB::raw('COUNT(DISTINCT mpp.mahasiswa_id) as pendaftar'),
                DB::raw('COUNT(DISTINCT CASE WHEN LOWER(ms.status_seleksi) = "lulus" THEN ms.mahasiswa_id END) as lulus'),
                DB::raw('COUNT(DISTINCT CASE WHEN ms.daftar_ulang = 1 THEN ms.mahasiswa_id END) as daftar_ulang'),
            ])
            ->leftJoin('jenjang_studis', 'jenjang_studis.id', '=', 'program_studis.jenjang_studi_id')
            ->leftJoin('mahasiswa_pilihan_prodi as mpp', function ($j) {
                $j->on('mpp.program_studi_id', '=', 'program_studis.id')->where('mpp.urutan', 1);
            })
            ->leftJoin('mahasiswa as m', 'm.id', '=', 'mpp.mahasiswa_id')
            ->leftJoin('mahasiswa_seleksi as ms', 'ms.mahasiswa_id', '=', 'm.id')
            ->when($this->filters['tahun_ajaran'] ?? null, fn ($q, $v) => $q->where('m.tahun_ajaran', $v))
            ->groupBy('program_studis.id', 'program_studis.kode_dikti', 'program_studis.nama', 'jenjang_studis.singkatan')
            ->orderBy('program_studis.nama')
            ->get();
    }

    public function headings(): array
    {
        return ['Kode Dikti', 'Program Studi', 'Jenjang', 'Pendaftar', 'Lulus', 'Daftar Ulang'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]],
        ];
    }
}
