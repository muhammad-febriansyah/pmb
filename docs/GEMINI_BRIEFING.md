# Briefing untuk Gemini CLI — Proyek PMB Laravel 13

Dokumen ini self-contained. Baca **sampai habis** sebelum mulai task apa pun. Jangan menyimpang dari pattern yang sudah ditetapkan — konsistensi lebih penting daripada kreativitas.

---

## 1. Konteks Proyek

Migrasi sistem **Penerimaan Mahasiswa Baru (PMB)** dari aplikasi PHP procedural lama ke Laravel 13. Source dump: `/Users/muhammadfebriansyah/Downloads/towa8492_pmb.sql` (~17MB, 70+ tabel, ribuan baris peserta).

- Working dir: `/Applications/laravel/pmb`
- DB target: MySQL `pmb` (user `root`, pass `root`, host 127.0.0.1)
- Login admin: `admin` / `admin123`
- Server lokal: `php artisan serve` (port 8000)

Rencana lengkap & mapping tabel lama→baru ada di [`docs/FLOW.md`](FLOW.md). **Wajib dibaca** sebelum sentuh schema.

---

## 2. Stack

| Layer | Tools |
|---|---|
| Framework | Laravel 13, PHP 8.4 |
| RBAC | `spatie/laravel-permission` v7 |
| DataTable | `yajra/laravel-datatables-oracle` v13 (server-side) |
| UI | Blade + template **DeskApp 2** (asset di `public/src/` dan `public/vendors/`) — Bootstrap 4, jQuery, font Dripicons (`dw-*`) |
| AJAX | jQuery |
| Notifikasi | **SweetAlert2** (CDN, helper di `public/js/helpers/swal.js`) |
| Format | Laravel Pint |
| Testing | Pest 4 (belum ditulis) |

---

## 3. Konvensi WAJIB (jangan dilanggar)

### 3.1 Arsitektur

```
Request → Controller → FormRequest (validasi) → Service (business logic) → Model
```

- **Controller**: thin, hanya orchestrate. Inject Service via constructor.
- **Service**: di `app/Services/`. Berisi DB transaction, cross-model logic.
- **FormRequest**: di `app/Http/Requests/Admin/`. Authorize via `$user->can('resource.action')`.
- **Repository**: TIDAK dipakai default. Hanya kalau query lintas modul kompleks.

### 3.2 Eloquent

- `Model::preventLazyLoading()` aktif di non-prod (`AppServiceProvider`). Setiap query yang sentuh relasi **wajib** `with()` atau `withCount()`.
- Saat eager-load, **selalu pilih kolom**: `with(['relasi:id,nama'])` — kurangi payload.
- Pakai `select()` di DataTable controller untuk batasi kolom utama.
- Index kolom yang sering difilter (lihat migrations existing).

### 3.3 RBAC

- Naming permission: `{resource}.{action}` — action enum: `view`, `create`, `update`, `delete`, `export`.
- Resource list ada di `database/seeders/PermissionSeeder.php::RESOURCES`.
- Role `superadmin` bypass semua (registered di `AppServiceProvider` via `Gate::before`).
- Route group pakai middleware `permission:resource.view`.
- Blade: `@can('resource.update')` untuk show/hide tombol.

### 3.4 List Page → DataTable Server-Side

**Wajib pakai pola ini untuk SEMUA halaman list:**

Route:
```php
Route::get('foo/datatable', [FooController::class, 'datatable'])->name('foo.datatable');
Route::resource('foo', FooController::class)->except(['create', 'edit']);
```

Controller method:
```php
public function datatable()
{
    $query = Foo::query()
        ->with(['relasi:id,nama'])           // eager load + pilih kolom
        ->select(['id', 'kolom_a', 'kolom_b']);

    return DataTables::eloquent($query)       // bukan ::of()
        ->addColumn('action', fn ($r) => view('admin.foo.partials.action', ['row' => $r])->render())
        ->editColumn('created_at', fn ($r) => $r->created_at?->format('d M Y'))
        ->rawColumns(['action'])
        ->toJson();
}
```

JS init (di Blade `@push('scripts')`):
```js
makeDataTable('#dt-foo', {
    ajax: '{{ route('admin.foo.datatable') }}',
    columns: [
        { data: 'id', name: 'id', width: '60px' },
        // ...
        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' },
    ],
});
```

`makeDataTable` adalah helper global (ada di `public/js/helpers/datatable.js`) — sudah set default Indonesian, server-side, responsive, page length 10.

### 3.5 CRUD → AJAX + SweetAlert2

**Tidak boleh pakai full-page form submit** untuk create/edit/delete. Wajib AJAX:

- **Create/Edit**: modal Bootstrap, form serialize, POST/PUT, success → `swalToast('success', msg)` + `reloadDataTable('#dt-foo')`.
- **Delete**: `swalConfirm({text}).then(r => if r.isConfirmed → DELETE → swalToast)`.
- **Toggle/aksi lain**: AJAX, response → SweetAlert toast.
- **Show**: GET ke endpoint show (return JSON), populate modal field.

Helper global di `public/js/helpers/swal.js`:
- `swalToast(icon, msg)` — toast kanan atas (3 detik)
- `swalSuccess(msg)`, `swalError(msg)` — modal dialog
- `swalConfirm(opts)` — confirm dialog (returns Promise)
- `swalLoading(msg)`, `swalClose()` — loading state
- `handleAjaxError(xhr)` — auto-handle 422 validation, 500 server error

CSRF setup sudah otomatis via `$.ajaxSetup` di `layouts/admin.blade.php`.

### 3.6 Response JSON Konvensi

```php
// success
return response()->json(['ok' => true, 'message' => 'X dibuat.', 'data' => $row]);

// error 422 (auto via FormRequest validation)
// error 500 (auto via abort/exception)
abort(422, 'Pesan custom');
```

### 3.7 Pint

Setiap selesai modifikasi PHP, **wajib jalan**:
```bash
vendor/bin/pint --dirty --format agent
```

Hasil harus `{"tool":"pint","result":"passed"}`.

### 3.8 Convention Lain

- Migration: pakai `$table->id()` autoincrement + tambah `$table->unsignedBigInteger('legacy_id')->nullable()->unique()` untuk import data lama.
- Model attribute: pakai PHP 8 attribute `#[Fillable([...])]` (Laravel 13 syntax), bukan property `$fillable`.
- Casts: pakai `protected function casts(): array { return [...]; }`.
- Naming: snake_case di DB, camelCase di kode, route name `admin.{resource}.{action}`.
- View: extend `layouts.admin`, push asset/script via `@push`.

---

## 4. Struktur Folder

```
app/
├── Console/Commands/
│   └── PmbImportLegacy.php          # `php artisan pmb:import-legacy`
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── MenuController.php
│   │   │   ├── RoleController.php
│   │   │   ├── UserController.php
│   │   │   └── Master/              # Master data CRUD
│   │   │       ├── FakultasController.php
│   │   │       ├── JenjangStudiController.php
│   │   │       ├── ProgramStudiController.php
│   │   │       └── JalurPendaftaranController.php
│   │   ├── Auth/LoginController.php  # rehash MD5 → bcrypt
│   │   └── Controller.php
│   └── Requests/Admin/               # FormRequest tiap resource
│       ├── RoleRequest.php
│       ├── UserRequest.php
│       ├── MenuRequest.php
│       ├── FakultasRequest.php
│       ├── JenjangStudiRequest.php
│       ├── ProgramStudiRequest.php
│       └── JalurPendaftaranRequest.php
├── Models/
│   ├── User.php                      # HasRoles trait
│   ├── Menu.php, MenuGroup.php
│   ├── Fakultas.php, JenjangStudi.php
│   ├── ProgramStudi.php, JurusanSmta.php
│   ├── JalurPendaftaran.php, Jadwal.php
│   ├── Smta.php, Wilayah.php
│   └── Master/                       # Lookup kecil
│       ├── Agama.php, Darah.php
│       ├── StatusNikah.php, WargaNegara.php
│       ├── JenisTinggal.php, AlatTransportasi.php
│       ├── Pekerjaan.php, Penghasilan.php
│       ├── SumberDana.php, JenjangPendidikan.php
├── Providers/AppServiceProvider.php  # preventLazyLoading + Gate::before
└── Services/
    ├── MenuService.php               # render sidebar per user
    ├── RoleService.php
    └── UserService.php

bootstrap/app.php                     # middleware alias 'permission' & 'role'
config/database.php                   # connection 'mysql' (default) + 'legacy'

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php  # extend default + legacy cols
│   ├── 2026_04_27_184127_create_permission_tables.php  # Spatie default
│   ├── 2026_04_27_184148_create_menu_groups_table.php
│   ├── 2026_04_27_184148_create_menus_table.php
│   ├── 2026_04_27_185643_create_master_lookup_tables.php   # 10 lookup
│   ├── 2026_04_27_185643_create_master_struktur_tables.php # 7 struktural
│   ├── 2026_04_27_185643_create_smta_tables.php
│   └── 2026_04_27_185643_create_wilayah_table.php
└── seeders/
    ├── DatabaseSeeder.php            # superadmin user + call sub-seeders
    ├── PermissionSeeder.php          # 39 resource × 5 action = 195 perms
    ├── RoleSeeder.php                # 11 roles
    ├── MenuSeeder.php                # admin sidebar
    └── FakultasSeeder.php            # default 2 fakultas (legacy kosong)

public/
├── js/helpers/
│   ├── swal.js                       # SweetAlert helpers
│   └── datatable.js                  # DataTable defaults
├── src/                              # Asset DeskApp (plugins, fonts, dst)
└── vendors/                          # Asset DeskApp (styles, scripts, images)

resources/views/
├── layouts/
│   ├── admin.blade.php               # Main layout (loads DeskApp + helpers)
│   └── partials/
│       ├── topbar.blade.php
│       ├── sidebar.blade.php         # Render dari MenuService
│       ├── menu-item.blade.php       # Recursive submenu
│       └── footer.blade.php
├── auth/login.blade.php
├── admin/
│   ├── dashboard.blade.php
│   ├── role/
│   │   ├── index.blade.php
│   │   └── partials/{action,form-modal}.blade.php
│   ├── user/
│   │   ├── index.blade.php
│   │   └── partials/{action,form-modal}.blade.php
│   ├── menu/
│   │   ├── index.blade.php
│   │   └── partials/{tree-node,form-modal}.blade.php
│   └── master/
│       ├── partials/action.blade.php # Reusable action dropdown
│       ├── fakultas/index.blade.php
│       ├── jenjang/index.blade.php
│       ├── prodi/index.blade.php
│       └── jalur/index.blade.php

routes/web.php                        # Semua route (auth + admin group)
docs/
├── FLOW.md                           # Rencana lengkap migrasi (BACA INI)
└── GEMINI_BRIEFING.md                # File ini
```

---

## 5. Status Implementasi

### ✅ Phase 1 — Foundation (DONE)
- Login + dashboard
- Layout admin (DeskApp)
- Helper JS (swal, datatable)
- LoginController dengan **rehash MD5 otomatis** untuk password legacy

### ✅ Phase 2 — RBAC + Menu Manager (DONE)
- 195 permissions, 11 roles seeded
- CRUD Role (DataTable + checkbox grid permission per resource + toggle-all)
- CRUD User (DataTable + multi-role + block/unblock)
- Menu Manager dengan **drag-and-drop** Sortable.js + AJAX reorder

### ✅ Phase 3 — Master Data (DONE)
- 17 tabel master (lookup + struktural + SMTA + wilayah)
- Importer command `pmb:import-legacy` (load SQL → temp DB → copy via Eloquent dengan FK lookup cache)
- Data terimport: agama, darah, pekerjaan, penghasilan, sumber_dana, jenjang_pendidikan, jenjang_studi, program_studi, jurusan_smta, jalur_pendaftaran, jadwal, **8358 wilayah**, **25109 SMTA**
- CRUD UI 4 master utama: Fakultas, Jenjang, Prodi, Jalur

### 🟡 Phase 4 — Mahasiswa (TODO)
1. Migrations 7 tabel: `mahasiswa`, `mahasiswa_alamat`, `mahasiswa_pendidikan`, `mahasiswa_orangtua`, `mahasiswa_pilihan_prodi`, `mahasiswa_seleksi`, `mahasiswa_keuangan`
2. Models + relasi (BelongsTo, HasOne, HasMany)
3. `MahasiswaService` (createWithRelations, updateSeleksi, dll)
4. `MahasiswaController` + `StoreMahasiswaRequest`/`UpdateMahasiswaRequest`
5. List page (DataTable eager-load `programStudi`, `jalurPendaftaran`, `seleksi`)
6. Form multi-step (data diri → pendidikan → orangtua → pilihan prodi → berkas)
7. Detail page + tombol aksi (verifikasi berkas, input seleksi) via AJAX+SweetAlert
8. Import dari `peserta` lama via extend `pmb:import-legacy`

### 🟡 Phase 5 — Modul lain (TODO)
- CRUD master lain: Wawancara, TPA, Pengumuman, Informasi, Document
- CRUD master kecil sisa: 6 lookup table (Agama, Darah, Status Nikah, Warga Negara, Jenis Tinggal, Alat Transportasi)
- CRUD SMTA (DataTable dengan filter wilayah — 25K rows perlu paginasi)
- CRUD Wilayah (tree view 4 level)
- Halaman Statistik (chart)
- Halaman Laporan (export Excel)

### 🟡 Phase 6 — Hardening (TODO)
- Re-enable cache di `MenuService` (saat ini disabled karena issue serialization Eloquent → cache database driver. Solusi: cache plain array bukan model object)
- Pest test untuk: login MD5, permission gate, menu rendering, CRUD happy path
- Index DB tambahan
- Optimisasi query DataTable yang besar

---

## 6. Cara Pakai Importer

```bash
# Full import (drop+create pmb_legacy, load SQL, copy ke pmb)
php artisan pmb:import-legacy /Users/muhammadfebriansyah/Downloads/towa8492_pmb.sql --truncate

# Re-import 1 tabel saja, tanpa reload SQL (DB pmb_legacy harus sudah ada)
php artisan pmb:import-legacy --skip-load --only=program_studis --truncate

# Lihat plan import (extend di method `buildPlan()`)
# File: app/Console/Commands/PmbImportLegacy.php
```

Untuk extend importer untuk tabel baru (mis. `mahasiswa` dari `peserta`):
1. Tambah entry di `$this->importPlan` array di method `buildPlan()`.
2. Map kolom lama → baru (string langsung, atau closure untuk transform).
3. Pakai `$this->lookup(ModelClass::class, $row->fk_lama_id)` untuk resolve FK via legacy_id.

---

## 7. Common Commands

```bash
# Migrate fresh + seed
php artisan migrate:fresh --seed

# Format
vendor/bin/pint --dirty --format agent

# Test
php artisan test --compact

# Server lokal
php artisan serve

# Clear cache (kalau ada __PHP_Incomplete_Class error)
php artisan cache:clear && php artisan view:clear

# Inspect routes
php artisan route:list | grep admin

# DB query
php artisan db:table {nama_tabel}
```

---

## 8. Gotchas Penting

### Icon DeskApp
Pakai class `dw-*` (Dripicons), **BUKAN** FontAwesome (`fa-*`). Cek class valid via:
```bash
grep -oE "\.dw-[a-z0-9-]+" public/vendors/styles/icon-font.min.css | sort -u
```

Contoh class umum: `dw-house-1`, `dw-school`, `dw-bar-chart`, `dw-folder`, `dw-file`, `dw-megaphone`, `dw-settings2`, `dw-edit2`, `dw-delete-3`, `dw-add`, `dw-more`.

### Password Legacy
User lama pakai MD5. `LoginController::passwordMatches()` deteksi 32-char hex → verify md5 → **rehash bcrypt** di login pertama. Jangan ubah ini.

### MenuService Cache
Cache **disabled** sementara di method `forUser()` karena Eloquent collection di cache database driver gagal di-deserialize jadi `__PHP_Incomplete_Class`. Akan dipasang di Phase 6 dengan strategi cache plain array. Jangan re-add `Cache::remember` tanpa rebuild jadi array.

### Spatie Permission Middleware
Alias `permission` & `role` registered di `bootstrap/app.php`. Kalau ada error "Target class [permission] does not exist", cek file ini.

### Migration "Default Stub"
Saat `php artisan make:migration`, file dibuat dengan stub default. Kalau lupa edit, dia bakal create table dengan nama dari filename (mis. `master_lookup_tables`). Selalu rewrite isi file sebelum migrate.

### Eager Loading Wajib
`Model::preventLazyLoading()` aktif. Kalau ada query yang hit relasi tanpa `with()`, akan throw `LazyLoadingViolationException` di non-prod. Selalu eager-load.

### `dispatch DB legacy`
Connection `legacy` di `config/database.php` punya default `pmb_legacy`. Importer auto-create DB ini sebelum load SQL. Kalau credentials beda, set env `LEGACY_DB_*` di `.env`.

---

## 9. Template Kode (COPY untuk modul baru)

### 9.1 Service skeleton
```php
<?php

namespace App\Services;

use App\Models\Foo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class FooService
{
    public function query(): Builder
    {
        return Foo::query()
            ->with(['relasi:id,nama'])
            ->select(['id', 'a', 'b']);
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): Foo
    {
        return DB::transaction(fn () => Foo::create($data));
    }

    /** @param array<string, mixed> $data */
    public function update(Foo $foo, array $data): Foo
    {
        return DB::transaction(function () use ($foo, $data) {
            $foo->update($data);
            return $foo->fresh();
        });
    }

    public function delete(Foo $foo): void
    {
        $foo->delete();
    }
}
```

### 9.2 FormRequest skeleton
```php
<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FooRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'foo.create' : 'foo.update') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $id = $this->route('foo')?->id;
        return [
            'nama' => ['required', 'string', 'max:255', Rule::unique('foos', 'nama')->ignore($id)],
            // ...
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['aktif' => $this->boolean('aktif', true)]);
    }
}
```

### 9.3 Controller skeleton
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FooRequest;
use App\Models\Foo;
use App\Services\FooService;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class FooController extends Controller
{
    public function __construct(private readonly FooService $service) {}

    public function index() { return view('admin.foo.index'); }

    public function datatable()
    {
        return DataTables::eloquent($this->service->query())
            ->addColumn('action', fn (Foo $r) => view('admin.foo.partials.action', ['row' => $r])->render())
            ->editColumn('created_at', fn (Foo $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(Foo $foo): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $foo]);
    }

    public function store(FooRequest $request): JsonResponse
    {
        $foo = $this->service->create($request->validated());
        return response()->json(['ok' => true, 'message' => "Foo {$foo->nama} dibuat."]);
    }

    public function update(FooRequest $request, Foo $foo): JsonResponse
    {
        $this->service->update($foo, $request->validated());
        return response()->json(['ok' => true, 'message' => 'Foo diperbarui.']);
    }

    public function destroy(Foo $foo): JsonResponse
    {
        $this->service->delete($foo);
        return response()->json(['ok' => true, 'message' => 'Foo dihapus.']);
    }
}
```

### 9.4 Routes
```php
Route::middleware('permission:foo.view')->group(function () {
    Route::get('foo/datatable', [FooController::class, 'datatable'])->name('foo.datatable');
    Route::resource('foo', FooController::class)->except(['create', 'edit']);
});
```

### 9.5 Blade skeleton
Lihat referensi konkret di `resources/views/admin/master/fakultas/index.blade.php`. Pattern:
- `@extends('layouts.admin')` + `@section('title')` + `@section('content')`.
- Tombol "Tambah" di header dengan `@can('foo.create')`.
- `<table id="dt-foo">` thead + JS init di `@push('scripts')`.
- Modal form dengan `<form id="form-foo">`.
- Action partial reusable: `resources/views/admin/master/partials/action.blade.php` (dipakai dengan param `permission`, `editClass`, `deleteClass`).

### 9.6 Migration skeleton
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('parent_id')->nullable()->constrained('parents')->nullOnDelete();
            $table->string('nama', 100);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['parent_id', 'aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foos');
    }
};
```

### 9.7 Model skeleton
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['legacy_id', 'parent_id', 'nama', 'aktif'])]
class Foo extends Model
{
    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Parent::class);
    }
}
```

---

## 10. Sub-Task Modular untuk Gemini

Tiap sub-task self-contained. Kerjain salah satu, lalu commit & lapor.

### Task A — CRUD 6 master kecil (2-3 jam)
Resource: `agama`, `darah`, `statusnikah`, `wargangara`, `jenistinggal`, `transportasi`. Pattern persis sama dengan `fakultas`. Per resource: 1 controller + 1 FormRequest + 1 view (modal sederhana karena hanya field `nama`).

**Output:** 6 controller di `app/Http/Controllers/Admin/Master/`, 6 FormRequest, 6 view, route registered.

### Task B — CRUD JurusanSMTA + pivot Prodi-Jurusan (2-3 jam)
Tabel `jurusan_smtas` + pivot `program_studi_jurusan_smta`. CRUD dengan multi-select prodi. Permission: `jurusan.*`.

### Task C — CRUD Wilayah (tree 4 level) (3-4 jam)
Tabel `wilayahs`. UI tree dengan filter parent (propinsi → kab/kota → kecamatan). Pakai DataTable dengan filter `level` & search. Permission: `wilayah.*`.

### Task D — CRUD SMTA dengan filter wilayah (2-3 jam)
Tabel `smtas` (25K rows). DataTable server-side dengan filter dropdown Wilayah. Permission: `smta.*`.

### Task E — Migrasi tabel Mahasiswa (Phase 4 step 1) (3-4 jam)
Buat 7 migration sesuai schema di [`docs/FLOW.md`](FLOW.md) section 3.4. Buat 7 model + relasi. **Jangan** sentuh controller/view dulu. Output: schema + models siap pakai.

### Task F — Importer extend untuk peserta → mahasiswa (4-6 jam)
Setelah Task E selesai. Extend `PmbImportLegacy::buildPlan()` untuk peserta. Mapping 120+ kolom ke 7 tabel (split). Test: import sample 100 row pertama dulu.

### Task G — Halaman Pengumuman + Informasi (2-3 jam)
Tabel `pengumumans`, `informasis`. Migrasi + model + CRUD UI dengan rich text editor (TinyMCE atau Quill). Permission: `pengumuman.*`, `informasi.*`.

### Task H — Halaman Statistik (chart Camaba) (3-4 jam)
View only. Pakai library chart (ApexCharts sudah include di DeskApp). Data: jumlah pendaftar per prodi, per jalur, per status seleksi, per gelombang. Endpoint JSON `admin/statistik/data`.

### Task I — Pest test foundation (2-3 jam)
- `tests/Feature/Auth/LoginTest.php`: login bcrypt + login MD5 (rehash check).
- `tests/Feature/Admin/RoleTest.php`: CRUD role + permission attach.
- `tests/Feature/Admin/MenuTest.php`: render sidebar per role.
- Database: SQLite in-memory (faster). Pakai `RefreshDatabase`.

---

## 11. Pesan untuk Gemini

- **Jangan ubah pattern**. Konsistensi > kreativitas. Kalau tidak yakin, cek modul existing (Role, User, Menu, Master).
- **Jangan skip Pint**. Jalankan setiap selesai modifikasi PHP.
- **Jangan add dependency baru tanpa konfirmasi user**.
- **Jangan ubah `MenuService` cache** kecuali ada task khusus untuk Phase 6 hardening.
- **Jangan create file dokumentasi baru** (`.md`) kecuali user explicit minta.
- **Jangan bikin verification script standalone** — pakai Pest test.
- Pakai `php artisan make:*` command untuk generate file (dengan `--no-interaction`).
- Pakai Boost MCP tool kalau tersedia (`search-docs`, `database-schema`, `database-query`, dll). Lebih akurat daripada training cutoff.
- Setiap selesai task, **lapor**: file yang dibuat/diubah, command yang dijalankan, hasil test (200/JSON sample). Jangan claim "done" tanpa verify end-to-end.

Selamat bekerja. Kalau ada hal yang ambigu, **tanya user dulu** daripada asumsi.
