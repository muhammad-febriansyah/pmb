<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MahasiswaExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(
        private readonly ?int $tahun = null,
        private readonly ?int $jalur = null,
        private readonly ?int $jenjang = null,
        private readonly ?string $status = null,
    ) {}

    public function query()
    {
        return Mahasiswa::query()
            ->with(['jenjangStudi', 'jalurPendaftaran', 'seleksi.prodiLulus'])
            ->when($this->tahun, fn($q) => $q->where('tahun_ajaran', $this->tahun))
            ->when($this->jalur, fn($q) => $q->where('jalur_pendaftaran_id', $this->jalur))
            ->when($this->jenjang, fn($q) => $q->where('jenjang_studi_id', $this->jenjang))
            ->when($this->status, fn($q) => $q->whereHas('seleksi', fn($sq) => $sq->where('status_seleksi', $this->status)));
    }

    public function headings(): array
    {
        return [
            'No. Peserta',
            'NIM',
            'Nama Lengkap',
            'Email',
            'Jenis Kelamin',
            'Tahun Ajaran',
            'Jenjang',
            'Jalur Pendaftaran',
            'Status Seleksi',
            'Prodi Kelulusan',
            'Verifikasi Berkas',
            'Daftar Ulang',
            'Tgl Daftar',
        ];
    }

    /**
     * @param Mahasiswa $row
     */
    public function map($row): array
    {
        return [
            $row->no_peserta,
            $row->nim,
            $row->nama_lengkap,
            $row->email,
            $row->jenkel,
            $row->tahun_ajaran,
            $row->jenjangStudi?->nama,
            $row->jalurPendaftaran?->nama,
            $row->seleksi?->status_seleksi ?? 'Belum',
            $row->seleksi?->prodiLulus?->nama ?? '-',
            $row->seleksi?->verifikasi_berkas ? 'Ya' : 'Tidak',
            $row->seleksi?->daftar_ulang ? 'Ya' : 'Tidak',
            $row->tgl_daftar,
        ];
    }
}
