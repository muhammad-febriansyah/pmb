<?php

namespace App\Console\Commands;

use App\Models\Fakultas;
use App\Models\Jadwal;
use App\Models\JalurPendaftaran;
use App\Models\JenjangStudi;
use App\Models\JurusanSmta;
use App\Models\Mahasiswa;
use App\Models\Master\Agama;
use App\Models\Master\AlatTransportasi;
use App\Models\Master\Darah;
use App\Models\Master\JenisTinggal;
use App\Models\Master\JenjangPendidikan;
use App\Models\Master\Pekerjaan;
use App\Models\Master\Penghasilan;
use App\Models\Master\StatusNikah;
use App\Models\Master\SumberDana;
use App\Models\Master\WargaNegara;
use App\Models\ProgramStudi;
use App\Models\Smta;
use App\Models\TpaAttempt;
use App\Models\TpaSoal;
use App\Models\Wawancara;
use App\Models\Wilayah;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class PmbImportLegacy extends Command
{
    protected $signature = 'pmb:import-legacy
        {sql_path? : Path ke file SQL dump}
        {--legacy-db=pmb_legacy : Nama database tempat menampung dump}
        {--skip-load : Lewati load SQL ke DB legacy (sudah pernah)}
        {--only=* : Hanya import tabel tertentu}
        {--truncate : Truncate tabel target sebelum import}';

    protected $description = 'Import data master & peserta dari dump SQL PMB lama';

    private array $importPlan = [];

    private array $lookupCache = [];

    public function handle(): int
    {
        $this->buildPlan();

        if (! $this->option('skip-load')) {
            if (! $this->loadDumpToLegacy()) {
                return self::FAILURE;
            }
        }

        $only = $this->option('only');
        $tables = $only ?: [...array_keys($this->importPlan), 'mahasiswa', 'informasis', 'pengumumans', 'tpa_soal', 'tpa_attempts', 'wawancaras'];

        foreach ($tables as $table) {
            if ($table === 'mahasiswa') {
                $this->importMahasiswa();

                continue;
            }
            if ($table === 'informasis' || $table === 'pengumumans') {
                $this->importContent($table);

                continue;
            }
            if ($table === 'tpa_soal') {
                $this->importTpaSoal();

                continue;
            }
            if ($table === 'tpa_attempts') {
                $this->importTpaMengerjakan();

                continue;
            }
            if ($table === 'wawancaras') {
                $this->importWawancara();

                continue;
            }

            if (! isset($this->importPlan[$table])) {
                $this->warn("Tabel target {$table} tidak ada di plan, dilewati.");

                continue;
            }
            $this->importTable($table, $this->importPlan[$table]);
        }

        $this->info('Selesai.');

        return self::SUCCESS;
    }

    private function loadDumpToLegacy(): bool
    {
        $sqlPath = $this->argument('sql_path');
        if (! $sqlPath || ! is_readable($sqlPath)) {
            $this->error('SQL dump path tidak valid: '.($sqlPath ?? '<kosong>'));

            return false;
        }

        $legacyDb = $this->option('legacy-db');
        $cfg = config('database.connections.legacy');
        $cfg['database'] = $legacyDb;
        config(['database.connections.legacy' => $cfg]);

        $this->info("Menyiapkan database legacy `{$legacyDb}`...");

        DB::connection('mysql')->statement("DROP DATABASE IF EXISTS `{$legacyDb}`");
        DB::connection('mysql')->statement("CREATE DATABASE `{$legacyDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $cmd = sprintf(
            'mysql -h%s -P%s -u%s %s %s < %s',
            escapeshellarg($cfg['host']),
            escapeshellarg((string) $cfg['port']),
            escapeshellarg($cfg['username']),
            $cfg['password'] !== '' ? '-p'.escapeshellarg($cfg['password']) : '',
            escapeshellarg($legacyDb),
            escapeshellarg($sqlPath)
        );

        $this->info('Memuat dump SQL ke legacy DB (bisa beberapa menit)...');
        $proc = Process::fromShellCommandline($cmd, base_path(), null, null, 600);
        $proc->run(fn ($type, $buf) => $this->output->write($buf));

        if (! $proc->isSuccessful()) {
            $this->error('Gagal load dump: '.$proc->getErrorOutput());

            return false;
        }

        DB::purge('legacy');
        $this->info('Dump berhasil dimuat.');

        return true;
    }

    private function buildPlan(): void
    {
        $yn = fn (string $key) => fn ($row) => ($row->{$key} ?? 'N') === 'Y';

        $this->importPlan = [
            'agamas' => [
                'legacy' => 'agama',
                'model' => Agama::class,
                'map' => [
                    'legacy_id' => 'id_agama',
                    'dikti_code' => 'id_agama_dikti',
                    'nama' => 'nama_agama',
                    'aktif' => $yn('aktif'),
                ],
            ],
            'darahs' => [
                'legacy' => 'darah',
                'model' => Darah::class,
                'map' => [
                    'legacy_id' => 'id_darah',
                    'golongan' => 'golongan_darah',
                ],
            ],
            'status_nikahs' => [
                'legacy' => 'status_nikah',
                'model' => StatusNikah::class,
                'map' => [
                    'legacy_id' => 'status_nikah_id',
                    'nama' => 'status_nikah_nama',
                ],
            ],
            'warga_negaras' => [
                'legacy' => 'warga_negara',
                'model' => WargaNegara::class,
                'map' => [
                    'legacy_id' => 'wnrId',
                    'nama' => 'wnrNegara',
                ],
            ],
            'jenis_tinggals' => [
                'legacy' => 'jenis_tinggal',
                'model' => JenisTinggal::class,
                'map' => [
                    'legacy_id' => 'id_jenis_tinggal',
                    'dikti_code' => 'id_jenis_tinggal_dikti',
                    'nama' => 'nama_jenis_tinggal',
                ],
            ],
            'alat_transportasis' => [
                'legacy' => 'alat_transportasi',
                'model' => AlatTransportasi::class,
                'map' => [
                    'legacy_id' => 'id_alat_transportasi',
                    'dikti_code' => 'id_alat_transportasi_dikti',
                    'nama' => 'nama_alat_transportasi',
                ],
            ],
            'pekerjaans' => [
                'legacy' => 'pekerjaan',
                'model' => Pekerjaan::class,
                'map' => [
                    'legacy_id' => 'id_pekerjaan',
                    'dikti_code' => 'id_pekerjaan_dikti',
                    'nama' => 'nm_pekerjaan',
                ],
            ],
            'penghasilans' => [
                'legacy' => 'penghasilan',
                'model' => Penghasilan::class,
                'map' => [
                    'legacy_id' => 'id_penghasilan',
                    'dikti_code' => 'id_penghasilan_dikti',
                    'nama' => 'nm_penghasilan',
                    'batas_bawah' => 'batas_bawah',
                    'batas_atas' => 'batas_atas',
                ],
            ],
            'sumber_danas' => [
                'legacy' => 'sumber_dana',
                'model' => SumberDana::class,
                'map' => [
                    'legacy_id' => 'sbdnrId',
                    'nama' => 'sbdnNama',
                ],
            ],
            'jenjang_pendidikans' => [
                'legacy' => 'jenjang_pendidikan',
                'model' => JenjangPendidikan::class,
                'map' => [
                    'legacy_id' => 'id_jenj_didik',
                    'dikti_code' => 'id_jenj_didik_dikti',
                    'nama' => 'nm_jenj_didik',
                ],
            ],
            'jenjang_studis' => [
                'legacy' => 'jenjang_studi',
                'model' => JenjangStudi::class,
                'map' => [
                    'legacy_id' => 'jenjang_studi_id',
                    'kode' => 'jenjang_studi_kode',
                    'singkatan' => 'jenjang_studi_singkatan',
                    'nama' => 'jenjang_studi_nama',
                    'aktif' => $yn('jenjang_studi_aktif'),
                ],
            ],
            'fakultas' => [
                'legacy' => 'fakultas',
                'model' => Fakultas::class,
                'map' => [
                    'legacy_id' => 'fakultas_id',
                    'kode' => 'fakultas_kode',
                    'nama' => 'fakultas_nama',
                    'aktif' => fn () => true,
                ],
            ],
            'program_studis' => [
                'legacy' => 'program_studi',
                'model' => ProgramStudi::class,
                'map' => [
                    'legacy_id' => 'prodiKode',
                    'kode_dikti' => 'prodiKodeUm',
                    'fakultas_id' => fn ($r) => $this->lookup(Fakultas::class, $r->fakultas_id),
                    'jenjang_studi_id' => fn ($r) => $this->lookup(JenjangStudi::class, $r->jenjang_studi_id),
                    'nama' => 'prodiNamaResmi',
                    'singkatan' => 'prodiNamaSingkat',
                    'urutan' => 'prodiUrutan',
                    'biaya_pendaftaran' => 'biaya_pendaftaran',
                    'biaya_pra_akademik' => 'biaya_pra_akademik',
                    'biaya_spp' => 'biaya_spp',
                    'biaya_sks' => 'biaya_sks',
                    'biaya_seragam' => 'biaya_seragam',
                    'biaya_registrasi_krs' => 'biaya_registrasi_krs',
                    'jml_sks' => 'jml_sks',
                    'krs_paket' => $yn('krs_paket'),
                    'aktif' => fn () => true,
                ],
            ],
            'jurusan_smtas' => [
                'legacy' => 'smta_jurusan',
                'model' => JurusanSmta::class,
                'map' => [
                    'legacy_id' => 'jursmtarKode',
                    'nama' => 'jursmtarNama',
                    'aktif' => fn () => true,
                ],
            ],
            'program_studi_jurusan_smta' => [
                'legacy' => 'prodi_jurusan',
                'model' => null,
                'pivot' => true,
                'map' => [
                    'program_studi_id' => fn ($r) => $this->lookup(ProgramStudi::class, $r->prodi_id),
                    'jurusan_smta_id' => fn ($r) => $this->lookup(JurusanSmta::class, $r->jurusan_id),
                ],
            ],
            'jalur_pendaftarans' => [
                'legacy' => 'jalur_pendaftaran',
                'model' => JalurPendaftaran::class,
                'map' => [
                    'legacy_id' => 'jalur_pendaftaran_id',
                    'jenjang_studi_id' => fn ($r) => $this->lookup(JenjangStudi::class, $r->jenjang_studi_id),
                    'nama' => 'jalur_pendaftaran_nama',
                    'subnama' => 'jalur_pendaftaran_subnama',
                    'seo' => 'jalur_pendaftaran_seo',
                    'penjelasan' => 'jalur_pendaftaran_penjelasan',
                    'deskripsi' => 'jalur_pendaftaran_deskripsi',
                    'aktif' => $yn('jalur_pendaftaran_aktif'),
                ],
            ],
            'jadwals' => [
                'legacy' => 'jadwal',
                'model' => Jadwal::class,
                'map' => [
                    'legacy_id' => 'jadwal_id',
                    'gelombang' => 'jadwal_gelombang',
                    'tanggal_mulai' => 'tanggal_mulai',
                    'tanggal_selesai' => 'tanggal_selesai',
                    'pengumuman_seleksi' => 'pengumuman_seleksi',
                    'daftar_ulang_mulai' => 'pendaftaran_ulang_tanggal_mulai',
                    'daftar_ulang_selesai' => 'pendaftaran_ulang_tanggal_selesai',
                    'tahun_ajaran' => 'tahun_ajaran',
                    'jalur' => 'jalur',
                    'status_pendaftaran' => $yn('status_pendaftaran'),
                ],
            ],
            'wilayahs' => [
                'legacy' => 'wilayah_data',
                'model' => Wilayah::class,
                'map' => [
                    'legacy_id' => 'id_wil',
                    'dikti_code' => 'id_wil_dikti',
                    'induk_dikti_code' => 'id_induk_wilayah',
                    'nama' => 'nm_wil',
                    'level' => 'id_level_wil',
                    'kode_bps' => 'kode_bps',
                    'kode_dagri' => 'kode_dagri',
                ],
            ],
            'smtas' => [
                'legacy' => 'smta',
                'model' => Smta::class,
                'map' => [
                    'legacy_id' => 'smtaKode',
                    'kota_kode' => 'smtaKotaKode',
                    'wilayah_id' => fn ($r) => $this->lookup(Wilayah::class, $r->id_wil),
                    'nama' => 'smtaNama',
                    'aktif' => fn () => true,
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $cfg
     */
    private function importTable(string $target, array $cfg): void
    {
        $legacy = $cfg['legacy'];
        $isPivot = $cfg['pivot'] ?? false;

        if ($this->option('truncate')) {
            Schema::disableForeignKeyConstraints();
            DB::table($target)->truncate();
            Schema::enableForeignKeyConstraints();
        }

        $count = DB::connection('legacy')->table($legacy)->count();
        if ($count === 0) {
            $this->warn("[{$target}] kosong di legacy `{$legacy}`.");

            return;
        }

        $this->info("[{$target}] importing {$count} rows from `{$legacy}`...");
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        $batch = [];
        DB::connection('legacy')->table($legacy)->orderBy(DB::raw('1'))->chunk(500, function ($rows) use ($cfg, $target, $isPivot, &$batch, $bar) {
            foreach ($rows as $row) {
                $data = [];
                foreach ($cfg['map'] as $newCol => $rule) {
                    $data[$newCol] = is_callable($rule) ? $rule($row) : ($row->{$rule} ?? null);
                }

                $now = now();
                $data['created_at'] = $now;
                $data['updated_at'] = $now;

                $batch[] = $data;

                if (count($batch) >= 500) {
                    $this->writeBatch($target, $batch, $isPivot, $cfg);
                    $batch = [];
                }
                $bar->advance();
            }
        });

        if (! empty($batch)) {
            $this->writeBatch($target, $batch, $isPivot, $cfg);
        }

        $bar->finish();
        $this->newLine();
    }

    /**
     * @param  array<int, array<string, mixed>>  $batch
     * @param  array<string, mixed>  $cfg
     */
    private function writeBatch(string $target, array &$batch, bool $isPivot, array $cfg): void
    {
        if ($isPivot) {
            $batch = array_values(array_filter($batch, fn ($r) => $r['program_studi_id'] && $r['jurusan_smta_id']));
            if (empty($batch)) {
                return;
            }
            DB::table($target)->insertOrIgnore($batch);

            return;
        }

        if (isset($cfg['map']['legacy_id'])) {
            DB::table($target)->upsert(
                $batch,
                ['legacy_id'],
                array_keys(reset($batch))
            );

            return;
        }

        DB::table($target)->insert($batch);
    }

    private function lookup(string $modelClass, $legacyId): ?int
    {
        if ($legacyId === null || $legacyId === '') {
            return null;
        }

        $key = $modelClass.':'.$legacyId;
        if (array_key_exists($key, $this->lookupCache)) {
            return $this->lookupCache[$key];
        }

        /** @var Model $model */
        $model = new $modelClass;
        $row = $model->newQuery()->where('legacy_id', $legacyId)->first(['id']);

        return $this->lookupCache[$key] = $row?->id;
    }

    private function importMahasiswa(): void
    {
        if ($this->option('truncate')) {
            Schema::disableForeignKeyConstraints();
            foreach (['mahasiswa_keuangan', 'mahasiswa_seleksi', 'mahasiswa_pilihan_prodi',
                'mahasiswa_orangtua', 'mahasiswa_pendidikan', 'mahasiswa_alamat', 'mahasiswa'] as $t) {
                DB::table($t)->truncate();
            }
            Schema::enableForeignKeyConstraints();
        }

        $count = DB::connection('legacy')->table('peserta')->count();
        if ($count === 0) {
            $this->warn('[mahasiswa] tabel peserta legacy kosong.');

            return;
        }

        $this->info("[mahasiswa] importing {$count} peserta → 7 tabel mahasiswa...");
        $bar = $this->output->createProgressBar($count);
        $bar->start();
        $usedEmails = [];

        DB::connection('legacy')->table('peserta')->orderBy('id_peserta')
            ->chunk(200, function ($rows) use ($bar, &$usedEmails) {
                DB::transaction(function () use ($rows, $bar, &$usedEmails) {
                    foreach ($rows as $row) {
                        $this->insertOnePeserta($row, $usedEmails);
                        $bar->advance();
                    }
                });
            });

        $bar->finish();
        $this->newLine();
    }

    /**
     * @param  array<string, bool>  $usedEmails
     */
    private function insertOnePeserta(object $row, array &$usedEmails): void
    {
        $email = $this->resolveEmail($row, $usedEmails);

        $mhsId = DB::table('mahasiswa')->insertGetId([
            'legacy_id' => $row->id_peserta,
            'no_peserta' => $this->nullable($row->no_peserta),
            'nim' => $this->nullable($row->nim),
            'nik' => $this->nullable($row->nik),
            'kip' => $this->nullable($row->kip),
            'nisn' => $this->nullable($row->nisn),
            'email' => $email,
            'password' => $row->password ?: bcrypt(Str::random(12)),
            'forget_key' => $this->nullable($row->forget_key),
            'nama_lengkap' => $row->nama_lengkap_peserta ?: 'Tanpa Nama',
            'jenkel' => $this->nullable($row->jenkel_peserta),
            'telp' => $this->nullable($row->telp_peserta),
            'no_wa' => $this->nullable($row->no_wa_peserta),
            'tempat_lahir' => $this->nullable($row->tempat_lahir_peserta_kota),
            'tanggal_lahir' => $this->validDate($row->tanggal_lahir_peserta),
            'tinggi' => $this->nullable($row->tinggi_peserta),
            'berat' => $this->nullable($row->berat_peserta),
            'foto' => $row->foto_peserta ?: 'no_photo.jpg',
            'hobi' => $this->nullable($row->hobi),
            'agama_id' => $this->lookup(Agama::class, $row->agama_peserta),
            'darah_id' => $this->lookup(Darah::class, $row->darah_peserta),
            'status_nikah_id' => $this->lookup(StatusNikah::class, $row->status_nikah_id),
            'warga_negara_id' => $this->lookup(WargaNegara::class, $row->kewarganegaraan_peserta),
            'jenjang_studi_id' => $this->lookup(JenjangStudi::class, $row->jenjang_studi_id),
            'jalur_pendaftaran_id' => $this->lookup(JalurPendaftaran::class, $row->jalur_pendaftaran),
            'gelombang_daftar' => $this->intOrNull($row->gelombang_daftar),
            'tahun_ajaran' => $this->intOrNull($row->tahun_ajaran),
            'tgl_daftar' => $this->validDateTime($row->tgl_daftar),
            'block' => ($row->block ?? 'N') === 'Y',
            'tgl_konfirmasi_akun' => $this->validDateTime($row->tgl_konfirmasi_akun),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('mahasiswa_alamat')->insert([
            'mahasiswa_id' => $mhsId,
            'alamat_asal' => $this->nullable($row->alamat_peserta_asal),
            'alamat_asal_kota_id' => $this->lookup(Wilayah::class, $row->alamat_peserta_asal_kota),
            'alamat_asal_kelurahan' => $this->nullable($row->alamat_peserta_asal_kelurahan),
            'alamat_asal_kodepos' => $this->nullable($row->alamat_peserta_asal_kodepos),
            'alamat_sekarang' => $this->nullable($row->alamat_peserta_skrng),
            'alamat_sekarang_kota_id' => $this->lookup(Wilayah::class, $row->alamat_peserta_skrng_kota),
            'domisili' => $this->intOrNull($row->domisili_peserta),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('mahasiswa_pendidikan')->insert([
            'mahasiswa_id' => $mhsId,
            'jenjang_pendidikan_id' => $this->lookup(JenjangPendidikan::class, $row->pendidikan_peserta),
            'smta_id' => $this->lookup(Smta::class, $row->asal_sekolah_peserta),
            'jurusan_smta_id' => $this->lookup(JurusanSmta::class, $row->jurusan_peserta),
            'alamat_sekolah_kota_id' => $this->lookup(Wilayah::class, $row->alamat_sekolah_kota),
            'alamat_sekolah' => $this->nullable($row->alamat_sekolah_peserta),
            'alamat_sekolah_kelurahan' => $this->nullable($row->alamat_sekolah_kelurahan),
            'jurusan_pasca' => $this->nullable($row->jurusan_peserta_pasca),
            'raport_matematika' => $this->numericOrNull($row->raport_matematika),
            'raport_indonesia' => $this->numericOrNull($row->raport_indonesia),
            'raport_inggris' => $this->numericOrNull($row->raport_inggris),
            'tahun_lulus' => $this->intOrNull($row->tahun_lulus_peserta),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->insertOrangtua($mhsId, $row);
        $this->insertPilihanProdi($mhsId, $row);

        DB::table('mahasiswa_seleksi')->insert([
            'mahasiswa_id' => $mhsId,
            'isi_formulir' => $row->isi_formulir === 'Y',
            'tes_tpa' => $row->tes_tpa === 'Y',
            'input_raport' => $row->input_raport === 'Y',
            'jadwal_wawancara' => $row->jadwal_wawancara === 'Y',
            'isi_berkas' => $row->isi_berkas === 'Y',
            'verifikasi_berkas' => $row->verifikasi_berkas === 'Y',
            'bayar_daftarulang' => $row->bayar_daftarulang === 'Y',
            'daftar_ulang' => $row->daftar_ulang === 'Y',
            'ambil_data_siska' => $row->ambil_data_siska === 'Y',
            'tgl_isi_formulir' => $this->validDate($row->tgl_isi_formulir),
            'tgl_isi_berkas' => $this->validDate($row->tgl_isi_berkas),
            'batas_bayar_daftarulang' => $this->validDateTime($row->batas_bayar_daftarulang),
            'tgl_konfirmasi_daftar_ulang' => $this->validDate($row->tgl_konfirmasi_daftar_ulang),
            'daftar_ulang_tgl' => $this->validDate($row->daftar_ulang_tgl),
            'tgl_verifikasi_berkas' => $this->validDate($row->tgl_verifikasi_berkas),
            'status_seleksi' => $this->nullable($row->status_seleksi),
            'prodi_lulus_id' => $this->lookup(ProgramStudi::class, $row->prodi_lulus),
            'tgl_input_seleksi' => $this->validDateTime($row->tgl_input_seleksi),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('mahasiswa_keuangan')->insert([
            'mahasiswa_id' => $mhsId,
            'va' => $this->nullable($row->va),
            'kode_unik' => $this->nullable($row->kode_unik),
            'kode_refferal' => $this->nullable($row->kode_refferal),
            'kode_registrasi' => $this->nullable($row->kode_registrasi),
            'sumber_dana_id' => $this->lookup(SumberDana::class, $row->sumberdana),
            'biaya_kuliah' => $this->intOrNull($row->biaya_kuliah),
            'no_askes' => $this->nullable($row->noaskes),
            'keinginan' => $this->nullable($row->keinginan),
            'ukuran_jas' => $this->nullable($row->ukuran_jas),
            'info_mengetahui' => $this->nullable($row->informasi_mengetahui_atk),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function insertOrangtua(int $mhsId, object $row): void
    {
        $rows = [];

        if ($row->nama_orangtua_peserta) {
            $rows[] = [
                'mahasiswa_id' => $mhsId,
                'peran' => 'ayah',
                'nama' => $row->nama_orangtua_peserta,
                'status' => $this->intOrNull($row->status_orangtua_peserta),
                'tanggal_wafat' => $this->validDate($row->tanggal_wafat_orangtua_peserta),
                'pendidikan_id' => $this->lookup(JenjangPendidikan::class, $row->pendidikan_orangtua_peserta),
                'pekerjaan_id' => $this->lookup(Pekerjaan::class, $row->pekerjaan_orangtua_peserta),
                'penghasilan_id' => $this->lookup(Penghasilan::class, $row->penghasilan_orangtua_peserta),
                'agama_id' => $this->lookup(Agama::class, $row->agama_orangtua_peserta),
                'alamat' => $this->nullable($row->alamat_orangtua_peserta),
                'kota_id' => $this->lookup(Wilayah::class, $row->kota_orangtua_peserta),
                'kelurahan' => $this->nullable($row->kelurahan_orangtua_peserta),
                'telp' => $this->nullable($row->telp_orangtua_peserta),
                'tanggungan' => $this->intOrNull($row->tanggungan_orangtua_peserta),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($row->ibu_nama) {
            $rows[] = [
                'mahasiswa_id' => $mhsId,
                'peran' => 'ibu',
                'nama' => $row->ibu_nama,
                'status' => $this->intOrNull($row->ibu_status),
                'tanggal_wafat' => $this->validDate($row->ibu_tanggal_wafat),
                'pendidikan_id' => $this->lookup(JenjangPendidikan::class, $row->ibu_pendidikan),
                'pekerjaan_id' => $this->lookup(Pekerjaan::class, $row->ibu_pekerjaan),
                'penghasilan_id' => $this->lookup(Penghasilan::class, $row->ibu_penghasilan),
                'agama_id' => $this->lookup(Agama::class, $row->ibu_agama),
                'alamat' => $this->nullable($row->ibu_alamat),
                'kota_id' => $this->lookup(Wilayah::class, $row->ibu_kota),
                'kelurahan' => $this->nullable($row->ibu_kelurahan),
                'telp' => $this->nullable($row->ibu_ponsel),
                'tanggungan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($row->wali_nama) {
            $rows[] = [
                'mahasiswa_id' => $mhsId,
                'peran' => 'wali',
                'nama' => $row->wali_nama,
                'status' => $this->intOrNull($row->wali_status),
                'tanggal_wafat' => $this->validDate($row->wali_tanggal_wafat),
                'pendidikan_id' => $this->lookup(JenjangPendidikan::class, $row->wali_pendidikan),
                'pekerjaan_id' => $this->lookup(Pekerjaan::class, $row->wali_pekerjaan),
                'penghasilan_id' => $this->lookup(Penghasilan::class, $row->wali_penghasilan),
                'agama_id' => $this->lookup(Agama::class, $row->wali_agama),
                'alamat' => $this->nullable($row->wali_alamat),
                'kota_id' => $this->lookup(Wilayah::class, $row->wali_kota),
                'kelurahan' => $this->nullable($row->wali_kelurahan),
                'telp' => $this->nullable($row->wali_ponsel),
                'tanggungan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (! empty($rows)) {
            DB::table('mahasiswa_orangtua')->insert($rows);
        }
    }

    private function insertPilihanProdi(int $mhsId, object $row): void
    {
        $prodi1 = $this->lookup(ProgramStudi::class, $row->pilihan_pertama);
        if ($prodi1) {
            DB::table('mahasiswa_pilihan_prodi')->insert([
                'mahasiswa_id' => $mhsId,
                'urutan' => 1,
                'program_studi_id' => $prodi1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * @param  array<string, bool>  $usedEmails
     */
    private function resolveEmail(object $row, array &$usedEmails): string
    {
        $email = trim((string) ($row->email_peserta ?? ''));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || isset($usedEmails[$email])) {
            $email = ($row->no_peserta ?: $row->id_peserta).'@pmb.legacy';
        }

        $base = $email;
        $i = 1;
        while (isset($usedEmails[$email])) {
            $email = $base.'.'.($i++);
        }
        $usedEmails[$email] = true;

        return $email;
    }

    private function nullable($value): ?string
    {
        $v = is_string($value) ? trim($value) : $value;

        return ($v === '' || $v === null) ? null : (string) $v;
    }

    private function intOrNull($value): ?int
    {
        if ($value === null || $value === '' || ! is_numeric($value)) {
            return null;
        }

        return (int) $value;
    }

    private function numericOrNull($value): ?float
    {
        if ($value === null || $value === '' || ! is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }

    private function validDate($value): ?string
    {
        $v = $this->nullable($value);
        if (! $v || $v === '0000-00-00') {
            return null;
        }
        $ts = strtotime($v);

        return $ts ? date('Y-m-d', $ts) : null;
    }

    private function validDateTime($value): ?string
    {
        $v = $this->nullable($value);
        if (! $v || str_starts_with($v, '0000-00-00')) {
            return null;
        }
        $ts = strtotime($v);

        return $ts ? date('Y-m-d H:i:s', $ts) : null;
    }

    private function importContent(string $target): void
    {
        $config = match ($target) {
            'informasis' => [
                'legacy' => 'informasi',
                'desc' => 'informasi_description',
                'pk' => 'id_informasi',
                'desc_fk' => 'id_informasi',
            ],
            'pengumumans' => [
                'legacy' => 'pengumuman',
                'desc' => 'pengumuman_description',
                'pk' => 'id_pengumuman',
                'desc_fk' => 'id_pengumuman',
            ],
        };

        if ($this->option('truncate')) {
            DB::table($target)->truncate();
        }

        $count = DB::connection('legacy')->table($config['legacy'])->count();
        if ($count === 0) {
            $this->warn("[{$target}] kosong di legacy.");

            return;
        }

        $this->info("[{$target}] importing {$count} rows from `{$config['legacy']}`...");
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        DB::connection('legacy')->table($config['legacy'])
            ->orderBy($config['pk'])
            ->chunk(200, function ($rows) use ($config, $target, $bar) {
                $batch = [];
                foreach ($rows as $row) {
                    $desc = DB::connection('legacy')->table($config['desc'])
                        ->where($config['desc_fk'], $row->{$config['pk']})
                        ->where('id_language', 1)
                        ->first();

                    $batch[] = [
                        'legacy_id' => $row->{$config['pk']},
                        'slug' => $this->nullable($row->seotitle) ?: 'item-'.$row->{$config['pk']},
                        'judul' => $desc?->title ?? ($row->seotitle ?: 'Tanpa Judul'),
                        'content' => $desc?->content ? html_entity_decode($desc->content) : null,
                        'picture' => $this->nullable($row->picture),
                        'publish_date' => $this->validDateTime($row->publishdate),
                        'hits' => $this->intOrNull($row->hits) ?? 0,
                        'editor_id' => null,
                        'aktif' => ($row->active ?? 'Y') === 'Y',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $bar->advance();
                }

                DB::table($target)->upsert($batch, ['legacy_id'], array_keys($batch[0]));
            });

        $bar->finish();
        $this->newLine();
    }

    private function importTpaSoal(): void
    {
        if (! Schema::connection('legacy')->hasTable('tpa_soal')) {
            $this->warn('[tpa_soal] tabel legacy tidak ditemukan.');

            return;
        }

        if ($this->option('truncate')) {
            DB::table('tpa_soal')->truncate();
        }

        $count = DB::connection('legacy')->table('tpa_soal')->count();
        if ($count === 0) {
            $this->warn('[tpa_soal] kosong di legacy.');

            return;
        }

        $this->info("[tpa_soal] importing {$count} rows...");
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        DB::connection('legacy')->table('tpa_soal')
            ->orderBy('id')
            ->chunk(100, function ($rows) use ($bar) {
                $batch = [];
                foreach ($rows as $row) {
                    $batch[] = [
                        'legacy_id' => $row->id,
                        'bobot' => max(1, (int) ($row->bobot ?? 1)),
                        'soal' => $this->cleanHtml($row->soal),
                        'opsi_a' => $this->cleanOpsi($row->opsi_a),
                        'opsi_b' => $this->cleanOpsi($row->opsi_b),
                        'opsi_c' => $this->cleanOpsi($row->opsi_c),
                        'opsi_d' => $this->cleanOpsi($row->opsi_d),
                        'opsi_e' => $this->cleanOpsi($row->opsi_e),
                        'jawaban' => strtoupper(substr($row->jawaban ?? 'A', 0, 1)),
                        'file' => $this->nullable($row->file),
                        'tipe_file' => $this->nullable($row->tipe_file),
                        'jml_benar' => (int) ($row->jml_benar ?? 0),
                        'jml_salah' => (int) ($row->jml_salah ?? 0),
                        'aktif' => ($row->aktif ?? 'Y') === 'Y',
                        'created_at' => $this->validDateTime($row->tgl_input) ?? now(),
                        'updated_at' => now(),
                    ];
                    $bar->advance();
                }
                DB::table('tpa_soal')->upsert($batch, ['legacy_id'], array_keys($batch[0]));
            });

        $bar->finish();
        $this->newLine();
    }

    private function importTpaMengerjakan(): void
    {
        if (! Schema::connection('legacy')->hasTable('tpa_mengerjakan')) {
            $this->warn('[tpa_attempts] tabel legacy tpa_mengerjakan tidak ditemukan.');

            return;
        }

        if ($this->option('truncate')) {
            DB::table('tpa_attempts')->truncate();
        }

        $count = DB::connection('legacy')->table('tpa_mengerjakan')->count();
        if ($count === 0) {
            $this->warn('[tpa_attempts] kosong di legacy.');

            return;
        }

        $mhsMap = Mahasiswa::query()
            ->whereNotNull('legacy_id')
            ->pluck('id', 'legacy_id');

        $soalMap = TpaSoal::query()
            ->whereNotNull('legacy_id')
            ->pluck('id', 'legacy_id');

        $this->info("[tpa_attempts] importing {$count} rows...");
        $bar = $this->output->createProgressBar($count);
        $bar->start();
        $skipped = 0;

        DB::connection('legacy')->table('tpa_mengerjakan')
            ->orderBy('id')
            ->chunk(100, function ($rows) use ($bar, $mhsMap, $soalMap, &$skipped) {
                $batch = [];
                foreach ($rows as $row) {
                    $bar->advance();
                    $mhsId = $mhsMap[$row->id_peserta] ?? null;
                    if (! $mhsId) {
                        $skipped++;

                        continue;
                    }

                    $soalIds = collect(explode(',', (string) $row->list_soal))
                        ->map(fn ($v) => (int) trim($v))
                        ->filter()
                        ->map(fn ($legacyId) => $soalMap[$legacyId] ?? null)
                        ->filter()
                        ->values()
                        ->all();

                    $jawaban = [];
                    foreach (explode(',', (string) $row->list_jawaban) as $pair) {
                        if (! str_contains($pair, ':')) {
                            continue;
                        }
                        [$legacySoalId, $val] = array_map('trim', explode(':', $pair, 2));
                        $newId = $soalMap[(int) $legacySoalId] ?? null;
                        if ($newId && $val !== '') {
                            $jawaban[(string) $newId] = strtoupper(substr($val, 0, 1));
                        }
                    }

                    $batch[] = [
                        'legacy_id' => $row->id,
                        'mahasiswa_id' => $mhsId,
                        'soal_ids' => json_encode($soalIds),
                        'jawaban' => json_encode($jawaban),
                        'jml_benar' => (int) ($row->jml_benar ?? 0),
                        'nilai' => (float) ($row->nilai ?? 0),
                        'nilai_bobot' => (float) ($row->nilai_bobot ?? 0),
                        'tgl_mulai' => $this->validDateTime($row->tgl_mulai),
                        'tgl_selesai' => $this->validDateTime($row->tgl_selesai),
                        'tahun_ajaran' => $this->intOrNull($row->tahun_ajaran),
                        'selesai' => ($row->status ?? 'N') === 'N',
                        'created_at' => $this->validDateTime($row->tgl_mulai) ?? now(),
                        'updated_at' => now(),
                    ];
                }

                if (! empty($batch)) {
                    DB::table('tpa_attempts')->upsert($batch, ['legacy_id'], array_keys($batch[0]));
                }
            });

        $bar->finish();
        $this->newLine();

        if ($skipped > 0) {
            $this->warn("[tpa_attempts] {$skipped} row dilewati (mahasiswa legacy_id tidak ditemukan).");
        }

        // Tandai mahasiswa yang punya attempt selesai → tes_tpa = true
        $hasAttempt = TpaAttempt::query()
            ->where('selesai', true)
            ->pluck('mahasiswa_id')
            ->unique();

        if ($hasAttempt->isNotEmpty()) {
            DB::table('mahasiswa_seleksi')
                ->whereIn('mahasiswa_id', $hasAttempt)
                ->update(['tes_tpa' => true]);
            DB::table('mahasiswa_seleksi')->insertOrIgnore(
                $hasAttempt
                    ->diff(DB::table('mahasiswa_seleksi')->pluck('mahasiswa_id'))
                    ->map(fn ($id) => ['mahasiswa_id' => $id, 'tes_tpa' => true, 'created_at' => now(), 'updated_at' => now()])
                    ->all()
            );
        }
    }

    private function importWawancara(): void
    {
        if (! Schema::connection('legacy')->hasTable('wawancara')) {
            $this->warn('[wawancaras] tabel legacy wawancara tidak ditemukan.');

            return;
        }

        if ($this->option('truncate')) {
            DB::table('wawancaras')->truncate();
        }

        $count = DB::connection('legacy')->table('wawancara')->count();
        if ($count === 0) {
            $this->warn('[wawancaras] kosong di legacy.');

            return;
        }

        $mhsMap = Mahasiswa::query()
            ->whereNotNull('legacy_id')
            ->pluck('id', 'legacy_id');

        $this->info("[wawancaras] importing {$count} rows...");
        $bar = $this->output->createProgressBar($count);
        $bar->start();
        $skipped = 0;

        DB::connection('legacy')->table('wawancara')
            ->orderBy('jadwal_id')
            ->chunk(200, function ($rows) use ($bar, $mhsMap, &$skipped) {
                $batch = [];
                foreach ($rows as $row) {
                    $bar->advance();
                    $mhsId = $mhsMap[$row->id_peserta] ?? null;
                    if (! $mhsId) {
                        $skipped++;

                        continue;
                    }

                    $batch[] = [
                        'legacy_id' => $row->jadwal_id,
                        'mahasiswa_id' => $mhsId,
                        'jadwal_tanggal' => $this->validDate($row->jadwal_tanggal),
                        'via' => in_array($row->wawancara_via, ['ONLINE', 'OFFLINE'], true) ? $row->wawancara_via : null,
                        'tanggal_penilaian' => $this->validDate($row->tanggal_penilaian),
                        'selesai' => ($row->jadwal_sudah ?? 'N') === 'Y',
                        'nilai' => $this->intOrNull($row->nilai_wawancara),
                        'catatan' => null,
                        'user_penilai_id' => null,
                        'tahun_ajaran' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if (! empty($batch)) {
                    DB::table('wawancaras')->upsert($batch, ['legacy_id'], array_keys($batch[0]));
                }
            });

        $bar->finish();
        $this->newLine();

        if ($skipped > 0) {
            $this->warn("[wawancaras] {$skipped} row dilewati (mahasiswa legacy_id tidak ditemukan).");
        }

        // Tandai mahasiswa_seleksi.jadwal_wawancara untuk yang punya jadwal
        $hasJadwal = Wawancara::query()->pluck('mahasiswa_id')->unique();
        if ($hasJadwal->isNotEmpty()) {
            DB::table('mahasiswa_seleksi')
                ->whereIn('mahasiswa_id', $hasJadwal)
                ->update(['jadwal_wawancara' => true]);
            DB::table('mahasiswa_seleksi')->insertOrIgnore(
                $hasJadwal
                    ->diff(DB::table('mahasiswa_seleksi')->pluck('mahasiswa_id'))
                    ->map(fn ($id) => ['mahasiswa_id' => $id, 'jadwal_wawancara' => true, 'created_at' => now(), 'updated_at' => now()])
                    ->all()
            );
        }
    }

    private function cleanHtml(?string $html): string
    {
        return $html === null ? '' : trim($html);
    }

    /**
     * Legacy menyimpan opsi dengan prefix "#####" yang berasal dari format multi-kolom lama. Buang prefix-nya.
     */
    private function cleanOpsi(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return trim(preg_replace('/^#+/', '', $value) ?? '');
    }
}
