<?php

use App\Http\Controllers\Admin\DaftarUlangController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HasilSeleksiController;
use App\Http\Controllers\Admin\InformasiController;
use App\Http\Controllers\Admin\KartuPesertaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LookupController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\Master\AgamaController;
use App\Http\Controllers\Admin\Master\AlatTransportasiController;
use App\Http\Controllers\Admin\Master\DarahController;
use App\Http\Controllers\Admin\Master\FakultasController;
use App\Http\Controllers\Admin\Master\JalurPendaftaranController;
use App\Http\Controllers\Admin\Master\JenisTinggalController;
use App\Http\Controllers\Admin\Master\JenjangStudiController;
use App\Http\Controllers\Admin\Master\JurusanSmtaController;
use App\Http\Controllers\Admin\Master\ProgramStudiController;
use App\Http\Controllers\Admin\Master\SmtaController;
use App\Http\Controllers\Admin\Master\StatusNikahController;
use App\Http\Controllers\Admin\Master\WargaNegaraController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\RegistrasiController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StatistikController;
use App\Http\Controllers\Admin\TpaHasilController;
use App\Http\Controllers\Admin\TpaSettingController;
use App\Http\Controllers\Admin\TpaSoalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VerifikasiBerkasController;
use App\Http\Controllers\Admin\WawancaraController;
use App\Http\Controllers\Admin\WilayahController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Camaba\AuthController as CamabaAuthController;
use App\Http\Controllers\Camaba\BiodataController as CamabaBiodataController;
use App\Http\Controllers\Camaba\DashboardController as CamabaDashboardController;
use App\Http\Controllers\Camaba\InfoController as CamabaInfoController;
use App\Http\Controllers\Camaba\KartuController as CamabaKartuController;
use App\Http\Controllers\Camaba\TpaController as CamabaTpaController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showForm'])->name('login');
    Route::post('login', [LoginController::class, 'attempt'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::middleware('permission:role.view')->group(function () {
            Route::get('role/datatable', [RoleController::class, 'datatable'])->name('role.datatable');
            Route::resource('role', RoleController::class)->except(['show']);
        });

        Route::middleware('permission:user.view')->group(function () {
            Route::get('user/datatable', [UserController::class, 'datatable'])->name('user.datatable');
            Route::post('user/{user}/toggle-block', [UserController::class, 'toggleBlock'])->name('user.toggle-block');
            Route::resource('user', UserController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:menu.view')->group(function () {
            Route::post('menu/reorder', [MenuController::class, 'reorder'])->name('menu.reorder');
            Route::resource('menu', MenuController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:fakultas.view')->group(function () {
            Route::get('fakultas/datatable', [FakultasController::class, 'datatable'])->name('fakultas.datatable');
            Route::resource('fakultas', FakultasController::class)
                ->parameters(['fakultas' => 'fakulta'])
                ->except(['create', 'edit']);
        });

        Route::middleware('permission:jenjang.view')->group(function () {
            Route::get('jenjang/datatable', [JenjangStudiController::class, 'datatable'])->name('jenjang.datatable');
            Route::resource('jenjang', JenjangStudiController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:prodi.view')->group(function () {
            Route::get('prodi/datatable', [ProgramStudiController::class, 'datatable'])->name('prodi.datatable');
            Route::resource('prodi', ProgramStudiController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:jalur.view')->group(function () {
            Route::get('jalur/datatable', [JalurPendaftaranController::class, 'datatable'])->name('jalur.datatable');
            Route::resource('jalur', JalurPendaftaranController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:agama.view')->group(function () {
            Route::get('agama/datatable', [AgamaController::class, 'datatable'])->name('agama.datatable');
            Route::resource('agama', AgamaController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:darah.view')->group(function () {
            Route::get('darah/datatable', [DarahController::class, 'datatable'])->name('darah.datatable');
            Route::resource('darah', DarahController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:status-nikah.view')->group(function () {
            Route::get('status-nikah/datatable', [StatusNikahController::class, 'datatable'])->name('status_nikah.datatable');
            Route::resource('status-nikah', StatusNikahController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:warga-negara.view')->group(function () {
            Route::get('warga-negara/datatable', [WargaNegaraController::class, 'datatable'])->name('warga_negara.datatable');
            Route::resource('warga-negara', WargaNegaraController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:jenis-tinggal.view')->group(function () {
            Route::get('jenis-tinggal/datatable', [JenisTinggalController::class, 'datatable'])->name('jenis_tinggal.datatable');
            Route::resource('jenis-tinggal', JenisTinggalController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:alat-transportasi.view')->group(function () {
            Route::get('alat-transportasi/datatable', [AlatTransportasiController::class, 'datatable'])->name('alat_transportasi.datatable');
            Route::resource('alat-transportasi', AlatTransportasiController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:jurusan.view')->group(function () {
            Route::get('jurusan-smta/datatable', [JurusanSmtaController::class, 'datatable'])->name('jurusan_smta.datatable');
            Route::resource('jurusan-smta', JurusanSmtaController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:wilayah.view')->group(function () {
            Route::get('wilayah/datatable', [WilayahController::class, 'datatable'])->name('wilayah.datatable');
            Route::get('wilayah/get-sub', [WilayahController::class, 'getSub'])->name('wilayah.get-sub');
            Route::resource('wilayah', WilayahController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:mahasiswa.view')->group(function () {
            Route::get('mahasiswa/datatable', [MahasiswaController::class, 'datatable'])->name('mahasiswa.datatable');
            Route::post('mahasiswa/{mahasiswa}/toggle-block', [MahasiswaController::class, 'toggleBlock'])->name('mahasiswa.toggle-block');
            Route::post('mahasiswa/{mahasiswa}/konfirmasi-akun', [MahasiswaController::class, 'konfirmasiAkun'])->name('mahasiswa.konfirmasi-akun');
            Route::post('mahasiswa/{mahasiswa}/impersonate', [MahasiswaController::class, 'impersonate'])->name('mahasiswa.impersonate');
            Route::post('mahasiswa/{mahasiswa}/verifikasi-berkas', [MahasiswaController::class, 'verifikasiBerkas'])->name('mahasiswa.verifikasi-berkas');
            Route::post('mahasiswa/{mahasiswa}/input-seleksi', [MahasiswaController::class, 'inputSeleksi'])->name('mahasiswa.input-seleksi');
            Route::get('mahasiswa/{mahasiswa}/kartu', [KartuPesertaController::class, 'show'])->name('mahasiswa.kartu');

            Route::resource('mahasiswa', MahasiswaController::class);

            // Select2 lookup endpoints (dipakai oleh form mahasiswa)
            Route::get('lookup/smta', [LookupController::class, 'smta'])->name('lookup.smta');
            Route::get('lookup/wilayah', [LookupController::class, 'wilayah'])->name('lookup.wilayah');
        });

        Route::middleware('permission:smta.view')->group(function () {
            Route::get('smta/datatable', [SmtaController::class, 'datatable'])->name('smta.datatable');
            Route::resource('smta', SmtaController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:statistik.view')->group(function () {
            Route::get('statistik', [StatistikController::class, 'index'])->name('statistik.index');
            Route::get('statistik/data', [StatistikController::class, 'data'])->name('statistik.data');
        });

        Route::middleware('permission:registrasi.view')->group(function () {
            Route::get('registrasi', [RegistrasiController::class, 'index'])->name('registrasi.index');
            Route::get('registrasi/datatable', [RegistrasiController::class, 'datatable'])->name('registrasi.datatable');
        });

        Route::middleware('permission:verifikasiberkas.view')->group(function () {
            Route::get('verifikasi-berkas', [VerifikasiBerkasController::class, 'index'])->name('verifikasiberkas.index');
            Route::get('verifikasi-berkas/datatable', [VerifikasiBerkasController::class, 'datatable'])->name('verifikasiberkas.datatable');
        });

        Route::middleware('permission:hasilseleksi.view')->group(function () {
            Route::get('hasil-seleksi', [HasilSeleksiController::class, 'index'])->name('hasilseleksi.index');
            Route::get('hasil-seleksi/datatable', [HasilSeleksiController::class, 'datatable'])->name('hasilseleksi.datatable');
        });

        Route::middleware('permission:daftarulang.view')->group(function () {
            Route::get('daftar-ulang', [DaftarUlangController::class, 'index'])->name('daftarulang.index');
            Route::get('daftar-ulang/datatable', [DaftarUlangController::class, 'datatable'])->name('daftarulang.datatable');
            Route::post('daftar-ulang/{mahasiswa}/konfirmasi', [DaftarUlangController::class, 'confirm'])->name('daftarulang.confirm');
            Route::post('daftar-ulang/{mahasiswa}/generate-va', [DaftarUlangController::class, 'generateVa'])->name('daftarulang.generate-va');
        });

        Route::middleware('permission:tpa.view')->group(function () {
            // Bank soal
            Route::get('tpa-soal/datatable', [TpaSoalController::class, 'datatable'])->name('tpa-soal.datatable');
            Route::post('tpa-soal/{soal}/toggle-aktif', [TpaSoalController::class, 'toggleAktif'])->name('tpa-soal.toggle-aktif');
            Route::resource('tpa-soal', TpaSoalController::class)
                ->parameters(['tpa-soal' => 'soal'])
                ->except(['create', 'edit']);

            // Setting tes
            Route::get('tpa-setting', [TpaSettingController::class, 'index'])->name('tpa-setting.index');
            Route::put('tpa-setting', [TpaSettingController::class, 'update'])->name('tpa-setting.update');

            // Hasil tes
            Route::get('tpa-hasil/datatable', [TpaHasilController::class, 'datatable'])->name('tpa-hasil.datatable');
            Route::get('tpa-hasil', [TpaHasilController::class, 'index'])->name('tpa-hasil.index');
            Route::get('tpa-hasil/{attempt}', [TpaHasilController::class, 'show'])->name('tpa-hasil.show');
        });

        Route::middleware('permission:wawancara.view')->group(function () {
            Route::get('wawancara/datatable', [WawancaraController::class, 'datatable'])->name('wawancara.datatable');
            Route::post('wawancara/{wawancara}/input-nilai', [WawancaraController::class, 'inputNilai'])->name('wawancara.input-nilai');
            Route::resource('wawancara', WawancaraController::class)->except(['create', 'edit']);

            // Lookup mahasiswa untuk Select2 di modal jadwalkan
            Route::get('lookup/mahasiswa', [LookupController::class, 'mahasiswa'])->name('lookup.mahasiswa');
        });

        // Placeholders for coming soon modules
        Route::middleware('permission:laporan.view')->group(function () {
            Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
            Route::get('laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
        });
        Route::middleware('permission:pengumuman.view')->group(function () {
            Route::get('pengumuman/datatable', [PengumumanController::class, 'datatable'])->name('pengumuman.datatable');
            Route::resource('pengumuman', PengumumanController::class)->except(['create', 'edit']);
        });

        Route::middleware('permission:informasi.view')->group(function () {
            Route::get('informasi/datatable', [InformasiController::class, 'datatable'])->name('informasi.datatable');
            Route::resource('informasi', InformasiController::class)->except(['create', 'edit']);
        });
        Route::middleware('permission:setting.view')->group(function () {
            Route::get('setting', [SettingController::class, 'index'])->name('setting.index');
            Route::post('setting', [SettingController::class, 'update'])->name('setting.update');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Portal Camaba (calon mahasiswa baru) — guard 'mahasiswa'
|--------------------------------------------------------------------------
*/
Route::prefix('camaba')->name('camaba.')->group(function () {
    Route::middleware('guest:mahasiswa')->group(function () {
        Route::get('login', [CamabaAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [CamabaAuthController::class, 'login'])->name('login.attempt');
        Route::get('register', [CamabaAuthController::class, 'showRegister'])->name('register');
        Route::post('register', [CamabaAuthController::class, 'register'])->name('register.attempt');
    });

    Route::post('impersonate/exit', [CamabaAuthController::class, 'impersonateExit'])->name('impersonate.exit');

    Route::middleware('auth:mahasiswa')->group(function () {
        Route::post('logout', [CamabaAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', CamabaDashboardController::class)->name('dashboard');

        // Tahap 2: info pembayaran (tidak butuh akun aktif)
        Route::get('pembayaran', [CamabaInfoController::class, 'pembayaran'])->name('pembayaran');

        // Tahap 3+: butuh akun aktif (sudah konfirmasi pembayaran)
        Route::middleware('camaba.aktif')->group(function () {
            // Tahap 3: Edit biodata (multi-tab wizard)
            Route::get('biodata', [CamabaBiodataController::class, 'edit'])->name('biodata');
            Route::put('biodata', [CamabaBiodataController::class, 'update'])->name('biodata.update');

            // Lookup endpoints untuk Select2 di form biodata
            Route::get('lookup/smta', [LookupController::class, 'smta'])->name('lookup.smta');
            Route::get('lookup/wilayah', [LookupController::class, 'wilayah'])->name('lookup.wilayah');

            // Tahap 4: Tes TPA
            Route::prefix('tpa')->name('tpa.')->group(function () {
                Route::get('intro', [CamabaTpaController::class, 'intro'])->name('intro');
                Route::post('start', [CamabaTpaController::class, 'start'])->name('start');
                Route::get('test', [CamabaTpaController::class, 'test'])->name('test');
                Route::post('jawab', [CamabaTpaController::class, 'jawab'])->name('jawab');
                Route::post('submit', [CamabaTpaController::class, 'submit'])->name('submit');
                Route::get('hasil', [CamabaTpaController::class, 'hasil'])->name('hasil');
            });

            Route::get('wawancara', [CamabaInfoController::class, 'wawancara'])->name('wawancara');
            Route::get('seleksi', [CamabaInfoController::class, 'seleksi'])->name('seleksi');
            Route::get('verifikasi-berkas', [CamabaInfoController::class, 'verifikasiBerkas'])->name('verifikasi-berkas');
            Route::get('daftar-ulang', [CamabaInfoController::class, 'daftarUlang'])->name('daftar-ulang');

            // Kartu Peserta PDF (download/cetak)
            Route::get('kartu', CamabaKartuController::class)->name('kartu');
        });
    });
});
