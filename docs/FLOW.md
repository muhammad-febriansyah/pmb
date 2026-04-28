# Flow Migrasi Sistem PMB ke Laravel 13

Dokumen rencana implementasi migrasi sistem PMB lama (`towa8492_pmb.sql`) ke aplikasi Laravel 13 yang baru. Disusun sebelum coding agar arsitektur, scope, dan urutan kerja jelas.

---

## 1. Tujuan & Scope

**Tujuan**
- Memindahkan sistem PMB legacy (PHP procedural, MySQL) ke Laravel 13 yang bersih, terstruktur, dan dapat diperluas.
- Mempertahankan data peserta yang sudah ada (peserta → `mahasiswa`).
- Menyediakan Menu Manager dinamis dan Role-Permission yang fleksibel.

**In-scope (Phase saat ini)**
- Migrations + Models untuk tabel inti PMB.
- Import data penting dari SQL lama (master data + peserta → mahasiswa + users).
- Menu Manager (CRUD + drag-and-drop tree).
- Role & Permission (Spatie) + import dari `user_level` lama.
- Admin panel berbasis template `deskapp2-master`.

**Out-of-scope**
- Modul CMS lama: `post*`, `pages*`, `widget*`, `slideshow`, `traffic`, `oauth`, `theme`, `language`, `tag`, `testimoni`, `video`, `comment`, `agenda*`, `category*`, `component`, `refferal`, `berkas_mau_hapus`, `*_mau_hapus`, `perguruan_tinggi` (huge), `prestasiakademik/ekskul`, `smta_status_akreditasi`, `smta_sttb`, `pekerjaan_mhs`.
- Frontend pendaftar (UI mahasiswa) — phase berikutnya.

---

## 2. Stack & Konvensi

| Layer | Tools |
|---|---|
| Framework | Laravel 13, PHP 8.4 |
| Auth & Role | Laravel Auth + `spatie/laravel-permission` |
| DataTable | `yajra/laravel-datatables` (server-side) |
| UI Layout | Blade + template **deskapp2-master** (asset di `public/src/`) |
| AJAX | jQuery (sudah dibundle deskapp2) + Axios opsional |
| Notif | **SweetAlert2** untuk semua sukses / error / konfirmasi |
| Styling | Tailwind v4 (sudah ada) untuk komponen baru, deskapp2 untuk layout |
| Testing | Pest 4 |
| Format | Pint (`vendor/bin/pint --dirty --format agent`) |

**Konvensi penting**
- **Clean architecture berbasis Service layer**: `Controller → FormRequest → Service → Model`.
- **Eager loading wajib**: setiap query yang menyentuh relasi harus pakai `with()` / `withCount()`. Aktifkan `Model::preventLazyLoading()` di `AppServiceProvider` (env `local`/`testing`).
- **Resource collection**: response JSON pakai `JsonResource` agar konsisten.
- **Repository hanya bila perlu** (untuk query kompleks lintas modul). Default-nya cukup Service.
- **Naming**: snake_case di DB & migration, camelCase di kode, route name `admin.{resource}.{action}`.

---

## 3. Mapping Tabel Lama → Baru

### 3.1 Auth & RBAC
| Lama | Baru | Catatan |
|---|---|---|
| `users` | `users` (extend default Laravel) | Tambah: `nama_lengkap`, `no_telp`, `bio`, `picture`, `username`, `block`, `locktype`. Password MD5 → rehash bcrypt saat login pertama. |
| `user_level` | `roles` (Spatie) | JSON `role` lama di-parse → di-attach ke `permissions`. |
| (derived) | `permissions` (Spatie) | Format: `{component}.{action}` mis. `mahasiswa.read`, `mahasiswa.create`, dst. |

### 3.2 Menu
| Lama | Baru | Catatan |
|---|---|---|
| `menu` | `menus` | + `permission_name` (auto-filter), + `route_name`, `icon`, `position`, parent nested. |
| `menu_group` | `menu_groups` | `admin`, `mahasiswa`, `public`. |

### 3.3 Master Data
| Lama | Baru |
|---|---|
| `agama` | `agamas` |
| `darah` | `darahs` |
| `status_nikah` | `status_nikahs` |
| `warga_negara` | `warga_negaras` |
| `pekerjaan` | `pekerjaans` |
| `penghasilan` | `penghasilans` |
| `sumber_dana` | `sumber_danas` |
| `jenis_tinggal` | `jenis_tinggals` |
| `alat_transportasi` | `alat_transportasis` |
| `jenjang_pendidikan` | `jenjang_pendidikans` |
| `jenjang_studi` | `jenjang_studis` |
| `fakultas` | `fakultas` (jamak = singular) |
| `program_studi` | `program_studis` |
| `prodi_jurusan` | `program_studi_jurusan` (pivot prodi ↔ jurusan SMTA) |
| `jalur_pendaftaran` | `jalur_pendaftarans` |
| `smta` | `smtas` |
| `smta_jurusan` | `smta_jurusans` |
| `wilayah_data` + `wilayah_level` | `wilayahs` (kolom `level` enum: prov/kab/kec/kel) |
| `setting_pmb` | `setting_pmbs` (key-value atau singleton row) |

### 3.4 Mahasiswa & Seleksi (split tabel `peserta` 120+ kolom)
| Baru | Isi |
|---|---|
| `mahasiswa` | Identitas inti: nama, NIK, NIM, no_peserta, email, telp, foto, JK, TTL, agama, darah, kewarganegaraan, status_nikah, jenjang_studi_id, jalur_pendaftaran_id, gelombang, tahun_ajaran, status (enum), timestamps. |
| `mahasiswa_alamat` | Alamat asal + sekarang (kota, kelurahan, kodepos), domisili. |
| `mahasiswa_pendidikan` | Asal sekolah, NISN, jurusan SMTA, tahun_lulus, raport. |
| `mahasiswa_orangtua` | Polymorphic / 1:N dengan kolom `peran` (ayah/ibu/wali): nama, status, pendidikan, pekerjaan, penghasilan, agama, alamat, telp. |
| `mahasiswa_pilihan_prodi` | Pilihan ke-1, ke-2 (1:N ke `program_studi`). |
| `mahasiswa_seleksi` | Tahapan: isi_formulir, tes_tpa, input_raport, jadwal_wawancara, isi_berkas, verifikasi_berkas, bayar_daftarulang, daftar_ulang + status_seleksi, prodi_lulus, user_input_seleksi, tanggal-tanggal. |
| `mahasiswa_keuangan` | va, kode_unik, sumber_dana, biaya_kuliah, batas_bayar_daftarulang. |
| `raports` | nilai matematika/indo/inggris per peserta per tahun ajaran. |
| `wawancaras` | jadwal & hasil wawancara (1:N ke mahasiswa). |
| `jadwals` | jadwal tes / wawancara global. |
| `documents` | upload berkas peserta (foto, ijazah, dll). |

### 3.5 Tabel pendukung (opsional, dibawa kalau dipakai)
- `informasis`, `pengumumans`, `daftar_ulang_infos`, `contacts`.

---

## 4. Strategi Auth

- **Guard `web`** (default) → admin & staff (tabel `users`).
- **Guard `mahasiswa`** (phase berikutnya) → pendaftar (tabel `mahasiswa`).
- **Password legacy**: di `LoginController@authenticate`, deteksi hash 32-char hex (MD5). Jika cocok, login sukses → langsung `$user->password = Hash::make($plain); $user->save();`. Login berikutnya pakai bcrypt.

---

## 5. Role & Permission (Spatie)

**Role yang akan diseed** (dari `user_level` lama):
`superadmin`, `admin`, `maba`, `yayasan`, `akademik`, `sekolah`, `pewawancara`, `keuangan`, `kemahasiswaan`, `rektorat`, `eksekutif`.

**Permission naming**: `{resource}.{action}`
- Resource: `mahasiswa`, `user`, `role`, `menu`, `prodi`, `jalur`, `smta`, `seleksi`, `daftarulang`, `wawancara`, `tpa`, `informasi`, `pengumuman`, `setting`, `laporan`, `statistik`, `document`, dst.
- Action: `view`, `create`, `update`, `delete`, `export`.

**Seeder flow**
1. Generate semua permission dari daftar resource × action.
2. Buat role dari `user_level` lama.
3. Parse kolom JSON `role` lama → map `component+action(create/read/update/delete)` → permission baru → `$role->givePermissionTo()`.
4. Superadmin diberi `Gate::before` di `AuthServiceProvider` (auto-allow semua).

**Penegakan**
- Middleware `permission:mahasiswa.view` di route group.
- `@can('mahasiswa.update')` di Blade (untuk show/hide tombol).
- Policy untuk model-level check kalau perlu owner-based.

---

## 6. Menu Manager

**Schema `menus`**
```
id, parent_id (nullable), group_id, title, icon, route_name (nullable),
url (nullable), position (int), target enum('_self','_blank'), active bool,
permission_name (nullable), created_at, updated_at
```

**Logika tampil**
- Query: `Menu::with('children')->whereNull('parent_id')->where('group_id', $groupId)->where('active', true)->orderBy('position')->get()`.
- Filter di accessor `getVisibleAttribute()`: kalau `permission_name` null → tampil; kalau ada → cek `auth()->user()->can($permission_name)`.
- Result di-cache per role (`Cache::remember("menu.role.{roleId}", 3600, ...)`), di-flush saat ada CRUD menu.

**UI Menu Manager**
- Halaman `/admin/menu`: tree view dengan **jstree** atau **Sortable.js** untuk drag-and-drop.
- Reorder via AJAX → endpoint `POST /admin/menu/reorder` (kirim flat array `[{id, parent_id, position}]`).
- CRUD modal pakai SweetAlert2 (form input di modal Bootstrap, submit AJAX, response → toast SweetAlert).

---

## 7. UI/UX Patterns (wajib diikuti semua modul)

### 7.1 List page → DataTable Server-Side
Setiap halaman list resource memakai pola:
```
GET  /admin/mahasiswa            → halaman dengan <table id="dt-mahasiswa">
GET  /admin/mahasiswa/datatable  → JSON server-side (yajra)
```

**Controller**
```php
public function datatable(Request $request)
{
    $query = Mahasiswa::query()
        ->with(['programStudi:id,nama', 'jalurPendaftaran:id,nama'])
        ->select(['id','nama_lengkap','nim','no_peserta','program_studi_id','jalur_pendaftaran_id','status_seleksi','created_at']);

    return DataTables::eloquent($query)
        ->addColumn('action', fn($row) => view('admin.mahasiswa.partials.action', compact('row'))->render())
        ->editColumn('created_at', fn($row) => $row->created_at->format('d M Y'))
        ->rawColumns(['action'])
        ->toJson();
}
```

**Aturan**
- Pakai `DataTables::eloquent()` (bukan `of()`) agar eager load dipertahankan.
- `select()` kolom yang dibutuhkan saja → kurangi payload.
- `with()` selalu pilih kolom relasi (`relasi:id,nama`).
- Filter & search via parameter request, hindari `whereRaw` dengan input user.
- Render action column dari partial Blade (lebih maintainable).

### 7.2 Create / Update / Delete → AJAX + SweetAlert2
Pola standar untuk tombol aksi:
```js
// Delete
Swal.fire({
  title: 'Hapus data?',
  text: 'Tindakan ini tidak bisa dibatalkan.',
  icon: 'warning',
  showCancelButton: true,
  confirmButtonText: 'Ya, hapus',
  cancelButtonText: 'Batal'
}).then((r) => {
  if (!r.isConfirmed) return;
  $.ajax({
    url: route, method: 'DELETE',
    headers: { 'X-CSRF-TOKEN': csrf },
    success: (res) => {
      Swal.fire('Berhasil', res.message, 'success');
      $('#dt-mahasiswa').DataTable().ajax.reload(null, false);
    },
    error: (xhr) => Swal.fire('Gagal', xhr.responseJSON?.message ?? 'Server error', 'error')
  });
});
```

**Helper global** (`resources/js/helpers/swal.js`)
- `swalToast(type, message)` → toast pojok kanan atas.
- `swalConfirm(opts)` → returns Promise.
- `swalLoading()` / `swalClose()` → saat request panjang.

**Response JSON konvensi**
```
200 { ok: true,  message: 'Data tersimpan', data: {...} }
422 { ok: false, message: 'Validasi gagal', errors: {...} }
500 { ok: false, message: 'Server error' }
```

### 7.3 Form Modal
- Semua create/edit pakai modal (kecuali resource besar mis. mahasiswa multi-step).
- Submit pakai `FormData` + `processData:false, contentType:false` agar dukung upload file.
- Validasi error otomatis di-render ke `<span class="invalid-feedback">` di samping input via plugin kecil custom (`renderErrors(errors)`).

### 7.4 Eager Loading & Performance
- `Model::preventLazyLoading(! app()->isProduction())` di `AppServiceProvider::boot`.
- Pakai `withCount('relasi')` saat hanya butuh jumlah.
- Index kolom yang sering difilter (`nim`, `no_peserta`, `nik`, `email`, `status_seleksi`, `tahun_ajaran`, `jalur_pendaftaran_id`, `program_studi_id`).
- Hindari `Mahasiswa::all()` di view; pakai pagination atau DataTable.

---

## 8. Arsitektur Folder

```
app/
├── Models/                      # Eloquent (slim, hanya relasi + cast + scope)
│   ├── User.php
│   ├── Mahasiswa.php
│   ├── MahasiswaOrangtua.php
│   ├── MahasiswaSeleksi.php
│   ├── MahasiswaPendidikan.php
│   ├── MahasiswaPilihanProdi.php
│   ├── Menu.php
│   ├── MenuGroup.php
│   ├── ProgramStudi.php
│   ├── JenjangStudi.php
│   ├── Fakultas.php
│   ├── JalurPendaftaran.php
│   ├── Smta.php
│   ├── SmtaJurusan.php
│   ├── Wilayah.php
│   └── Master/                  # master kecil (Agama, Darah, dst)
│       ├── Agama.php
│       └── ...
├── Http/
│   ├── Controllers/Admin/
│   │   ├── DashboardController.php
│   │   ├── UserController.php
│   │   ├── RoleController.php
│   │   ├── MenuController.php
│   │   ├── MahasiswaController.php
│   │   └── Master/...
│   ├── Requests/Admin/
│   │   ├── StoreMahasiswaRequest.php
│   │   ├── UpdateMahasiswaRequest.php
│   │   └── ...
│   ├── Resources/
│   │   ├── MahasiswaResource.php
│   │   └── ...
│   └── Middleware/
├── Services/                    # business logic
│   ├── MahasiswaService.php
│   ├── MenuService.php
│   ├── RolePermissionService.php
│   └── Importer/
│       ├── LegacyDbImporter.php
│       ├── PesertaImporter.php
│       ├── UserImporter.php
│       └── MasterImporter.php
├── Console/Commands/
│   └── PmbImport.php            # php artisan pmb:import {table?}
└── Providers/
    ├── AppServiceProvider.php   # preventLazyLoading
    └── AuthServiceProvider.php  # Gate::before superadmin

database/
├── migrations/                  # urutan: spatie → master → mahasiswa → menu
└── seeders/
    ├── DatabaseSeeder.php
    ├── PermissionSeeder.php
    ├── RoleSeeder.php
    ├── MenuGroupSeeder.php
    ├── MenuSeeder.php
    └── MasterDataSeeder.php

resources/
├── views/
│   ├── layouts/
│   │   └── admin.blade.php      # wrap template deskapp2
│   ├── partials/
│   │   ├── sidebar.blade.php    # render dari Menu Manager
│   │   ├── topbar.blade.php
│   │   └── footer.blade.php
│   └── admin/
│       ├── dashboard/
│       ├── mahasiswa/
│       │   ├── index.blade.php
│       │   ├── form.blade.php
│       │   └── partials/action.blade.php
│       ├── menu/
│       ├── role/
│       ├── user/
│       └── master/
└── js/
    └── helpers/
        ├── swal.js
        └── datatable.js

public/
├── src/                         # asset deskapp2 (sudah ada)
└── build/                       # vite output

routes/
├── web.php                      # login + redirect
└── admin.php                    # group middleware('auth','role:...')
```

---

## 9. Rencana Eksekusi (urutan kerja)

### Phase 1 — Foundation (dikerjakan dulu, target: bisa login + dashboard kosong)
1. `composer require spatie/laravel-permission yajra/laravel-datatables-oracle`
2. Publish migrations Spatie & DataTables config.
3. Update migration `users` (tambah kolom legacy + `username` unique).
4. Migration `menu_groups`, `menus`.
5. Model `User`, `Menu`, `MenuGroup`, relasi.
6. `AppServiceProvider`: `Model::preventLazyLoading()` di non-prod.
7. `AuthServiceProvider`: `Gate::before` untuk `superadmin`.
8. Layout `admin.blade.php` (wrap deskapp2), partial `sidebar` render dari `MenuService::forCurrentUser()`.
9. Helper JS (`swal.js`, `datatable.js`) + register di `app.js`.
10. Login page (Blade) + `LoginController` dengan logic rehash MD5.

### Phase 2 — RBAC + Menu Manager
1. Seeder Permission (generate dari daftar resource × action).
2. Seeder Role (11 role dari sistem lama).
3. Seeder MenuGroup + Menu (dari `menu` lama, mapping `mod=foo` → `route_name`).
4. CRUD Role + assign permission (DataTable + AJAX modal).
5. CRUD User (DataTable + assign role).
6. CRUD Menu Manager (tree drag-and-drop, AJAX reorder).

### Phase 3 — Master Data
1. Migrations + model untuk semua master data (Agama, Darah, Prodi, Jenjang, Fakultas, Jalur, SMTA, Wilayah, dst).
2. Seeder import dari SQL lama (parsing `INSERT INTO ... VALUES`).
3. CRUD UI per master (DataTable + AJAX) — generate via stub/template controller.

### Phase 4 — Mahasiswa
1. Migrations: `mahasiswa`, `mahasiswa_alamat`, `mahasiswa_pendidikan`, `mahasiswa_orangtua`, `mahasiswa_pilihan_prodi`, `mahasiswa_seleksi`, `mahasiswa_keuangan`.
2. Models + relasi (BelongsTo, HasOne, HasMany).
3. `MahasiswaService` (createWithRelations, updateSeleksi, dll).
4. `MahasiswaController` + `StoreMahasiswaRequest` + `UpdateMahasiswaRequest`.
5. List page (DataTable server-side dengan eager load `programStudi`, `jalurPendaftaran`, `seleksi`).
6. Form multi-step (data diri → pendidikan → orangtua → pilihan prodi → berkas).
7. Detail page + tombol aksi (verifikasi berkas, input seleksi, dll) via AJAX+SweetAlert.

### Phase 5 — Import Data Lama
1. Command `php artisan pmb:import {file=towa8492_pmb.sql} {--only=table}`.
2. Parser SQL minimalis (split per `INSERT INTO`, regex tuple), atau load via `mysql` CLI ke DB sementara lalu copy via Eloquent — **lebih reliabel**.
3. Urutan import: master → users → mahasiswa (split ke beberapa tabel) → relasi (raport, wawancara).
4. Logging: tampilkan progress bar (`$this->withProgressBar`).

### Phase 6 — Hardening
- Index DB untuk kolom yang sering difilter.
- Pest test untuk: login (md5 + bcrypt), permission gate, menu rendering per role, CRUD mahasiswa happy path.
- Pint format pass.

---

## 10. Tabel yang akan diimport (final list)

**Wajib**
- `users`, `user_level` → `users` + roles
- `menu`, `menu_group` → `menus` + `menu_groups`
- `peserta` → `mahasiswa` + tabel pecahannya
- `program_studi`, `prodi_jurusan`, `jenjang_studi`, `fakultas`, `jalur_pendaftaran`
- `agama`, `darah`, `status_nikah`, `warga_negara`
- `pekerjaan`, `penghasilan`, `sumber_dana`, `jenis_tinggal`, `alat_transportasi`
- `jenjang_pendidikan`, `smta`, `smta_jurusan`
- `wilayah_data`, `wilayah_level` → `wilayahs`
- `setting_pmb`
- `raport`, `wawancara`, `jadwal`

**Opsional (bisa diskusi nanti)**
- `informasi`, `pengumuman`, `daftar_ulang_info`, `contact`
- `tpa_soal`, `tpa_mengerjakan` — kalau modul TPA dipakai

**Skip** (CMS lama dan tabel `*_mau_hapus`): `post*`, `pages*`, `widget*`, `slideshow`, `traffic`, `oauth`, `theme`, `language`, `tag`, `testimoni`, `video`, `comment`, `agenda*`, `category*`, `component`, `refferal`, `berkas_mau_hapus`, `biaya_pendaftaran_mau_hapus`, `setting_tahun_ajaran_mau_hapus`, `perguruan_tinggi`, `prestasiakademik`, `prestasiekskul`, `smta_status_akreditasi`, `smta_sttb`, `pekerjaan_mhs`, `hubungan_biaya`, `biaya_jenis`.

---

## 11. Open Questions (sebelum mulai)

1. **Database target**: bikin DB MySQL baru kosong (`pmb_new`) lalu import? Konfirmasi nama DB di `.env`.
2. **Username unique vs email unique**: di Laravel default email unique, sistem lama pakai username. Saya pakai dua-duanya unique, login pakai email **atau** username — OK?
3. **Tahun ajaran aktif**: disimpan di `setting_pmbs` (key `tahun_ajaran_aktif`)?
4. **Wilayah**: ribuan baris `wilayah_data` mau diimport semua, atau kita pakai package `laravolt/indonesia` saja? (lebih ringkas, tidak perlu maintain).
5. **Storage foto peserta**: file lama ada di mana? Atau cukup import path string saja, file fisik diabaikan?

---

## 12. Definition of Done (per phase)

Setiap phase dianggap selesai jika:
- Migration jalan tanpa error (`php artisan migrate:fresh --seed`).
- Pint pass (`vendor/bin/pint --format agent`).
- Pest test untuk happy path lulus.
- Halaman bisa diakses, DataTable load, CRUD AJAX + SweetAlert berfungsi end-to-end.
- Tidak ada `LazyLoadingViolationException` di local.
