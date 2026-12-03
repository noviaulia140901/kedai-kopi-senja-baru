# UKK Kedai Kopi Senja

## 1. Ringkasan Sistem

**Kedai Kopi Senja** merupakan aplikasi berbasis website untuk membantu pengelolaan operasional kedai kopi.

Aplikasi digunakan oleh:
- **Kasir:** mengelola pesanan pelanggan dan memantau status pesanan.
- **Manajer:** mengelola menu, kategori, bahan baku, resep, stok, harga supplier, HPP, margin, dan laporan.

Sistem dibuat untuk membantu proses pengelolaan kedai agar data operasional lebih terorganisasi.

## 2. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi |
| MySQL | Database |
| Blade | Template tampilan |
| Tailwind CSS | Styling antarmuka |
| JavaScript | Interaksi antarmuka |
| Vite | Pengelolaan asset frontend |
| Composer | Dependency PHP |
| Node.js dan NPM | Dependency frontend |

**Platform:** Website.

**APK Android:** Tidak dikembangkan pada proyek ini.

## 3. Cara Menjalankan Server

### Persyaratan
- PHP yang kompatibel dengan Laravel 13.
- Composer.
- MySQL atau MariaDB.
- Node.js dan NPM.

### Instalasi

Clone repository:

```bash
git clone https://github.com/noviaulia140901/kedai-kopi-senja-baru.git
cd kedai-kopi-senja-baru
```

Install dependency:

```bash
composer install
npm install
```

Salin konfigurasi:

```powershell
Copy-Item .env.example .env
```

Buat database MySQL bernama `kedai_kopi_senja`.

Generate application key:

```bash
php artisan key:generate
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Impor data CSV:

```bash
php artisan app:import-kedai-csv
```

Build frontend:

```bash
npm run build
```

Jalankan server:

```bash
php artisan serve
```

Buka alamat berikut di browser:

`http://127.0.0.1:8000`

### Konfigurasi Supplier API

Atur konfigurasi berikut pada file `.env`:

```env
SUPPLIER_API_URL=https://ukksmkn1katapang.next-it.co.id/kafe
SUPPLIER_API_KEY=
```

Masukkan API key yang diberikan oleh penyedia layanan. API key bersifat rahasia dan tidak boleh dibagikan atau dimasukkan ke repository.

Integrasi Supplier API telah diuji dan berhasil memperbarui 20 harga bahan.

## 4. Cara Memasang APK

APK Android tidak dikembangkan dalam proyek ini. Oleh karena itu, tidak tersedia file APK maupun alamat server APK.

## 5. Akun Uji

Akun berikut dibuat otomatis melalui `DatabaseSeeder`.

| Role | Username | Email | Password |
|---|---|---|---|
| Kasir | kasir | kasir@kedaikopisenja.test | KasirSenja123 |
| Manajer | manajer | manajer@kedaikopisenja.test | ManajerSenja123 |

**Pelanggan:** Data pelanggan dapat dikelola melalui fitur yang tersedia untuk Kasir. APK pelanggan tidak dikembangkan.

Catatan: Akun dan password di atas digunakan untuk pengujian lokal, bukan untuk penggunaan produksi.

## 6. Letak Berkas Penting

| Berkas/Folder | Keterangan |
|---|---|
| `database/migrations/` | Struktur tabel database |
| `database/seeders/` | Data awal aplikasi |
| `app/Console/Commands/ImportKedaiCsv.php` | Perintah impor CSV |
| `database/data/` | Lima file CSV sumber data |
| `app/Services/SupplierPriceService.php` | Proses integrasi Supplier API |
| `config/services.php` | Konfigurasi layanan eksternal |
| `app/Services/OrderService.php` | Proses utama pengelolaan pesanan |
| `app/Http/Controllers/StockEntryController.php` | Pengelolaan stok masuk |
| `app/Http/Controllers/IngredientController.php` | Pengelolaan bahan |
| `app/Http/Controllers/ManajerDashboardController.php` | Data dashboard Manajer |
| `app/Http/Controllers/ManajerReportController.php` | Pengolahan laporan Manajer |

## 7. Keputusan dan Aturan Pengolahan Data

### Pencocokan Nama Bahan
- Nama bahan dibandingkan menggunakan huruf kecil.
- Terdapat pengecualian pencocokan `biji kopi arabika` dengan `kopi arabika`.
- Pencocokan kemiripan otomatis untuk semua nama bahan tidak diterapkan.

### Pengolahan Satuan
- Satuan resep harus sama dengan satuan dasar bahan.
- Satuan stok demo `liter` dikonversi menjadi `ml` apabila satuan dasar bahan adalah `ml`.
- Satuan lain yang tidak sesuai akan menyebabkan proses impor gagal.

### Stok Awal
- Stok minimum awal ditetapkan sebesar `0`.
- Stok akhir dihitung dari stok awal ditambah stok demo.
- Proses impor menggunakan transaksi database.

### Harga Bahan
- Harga bahan untuk perhitungan HPP menggunakan data harga pada `ingredient_prices`.
- Pemilihan harga bahan mengikuti data pembaruan supplier terbaru berdasarkan `fetched_at`.
- Pembaruan harga dari Supplier API hanya dilakukan jika kode bahan dan satuannya cocok.
- Jika pengambilan harga dari Supplier API gagal, sistem menggunakan harga terakhir yang tersimpan beserta tanggal pembaruannya.

## 8. Perubahan dan Perbaikan Terbaru

Perubahan berikut dilakukan untuk memperbaiki proses pengelolaan pesanan, perhitungan, harga bahan, dan stok.

### 1. Perbaikan Struk Pesanan
- Nilai harga menu dan perhitungan pesanan disimpan pada data transaksi saat pesanan dibuat.
- Struk membaca nilai yang tersimpan pada transaksi.
- Perubahan harga menu setelah pesanan dibuat tidak mengubah nilai struk lama.
- Contoh: jika harga menu saat transaksi adalah Rp20.000, kemudian harga menu diubah menjadi Rp21.000, struk transaksi sebelumnya tetap menggunakan harga Rp20.000.

### 2. Penyesuaian HPP dan Margin
- Perhitungan HPP menggunakan jumlah kebutuhan bahan berdasarkan resep dan harga bahan per satuan dasar.
- Pemilihan harga bahan diselaraskan dengan data harga supplier terbaru berdasarkan `fetched_at`.
- Perhitungan tetap menggunakan sumber harga pada `ingredient_prices`.

### 3. Perbaikan Waktu Pembaruan Supplier
- Waktu pembaruan harga supplier ditampilkan menggunakan zona waktu WIB.
- Penyesuaian dilakukan pada tampilan waktu.
- Data timestamp yang tersimpan dan proses pengambilan harga supplier tidak diubah.

### 4. Penyesuaian Status Bahan
Status bahan mengikuti jumlah stok:
- Stok lebih dari `0`: **Aktif**.
- Stok sama dengan `0`: **Tidak Aktif**.

Status disesuaikan berdasarkan kondisi stok agar informasi bahan lebih konsisten. Bahan tidak aktif tetap dapat dipilih pada proses Stok Masuk untuk mengaktifkannya kembali melalui penambahan stok.

### 5. Perbaikan Stok Masuk
- Ketelitian jumlah stok disesuaikan dengan satuan dasar bahan, maksimal tiga angka desimal.
- Total nilai stok masuk dihitung berdasarkan jumlah dikalikan harga satuan.
- Penambahan stok diproses satu kali untuk setiap transaksi stok masuk.
- Setiap entri mencatat satu pergerakan stok yang terkait.

## 9. Lembar Self-Check

Berdasarkan pengujian aplikasi, berikut klaim penerimaan UKK Kedai Kopi Senja.

| No | Butir Penerimaan | Klaim (Ya/Tidak) | Langkah Uji Singkat |
|---|---|---|---|
| 1 | Kelola bahan (satuan dasar, nama tidak ganda), menu (bisa dinonaktifkan), dan resep (multi bahan, takaran). | Ya | Login sebagai Manajer, kelola bahan, menu, dan resep. Periksa validasi nama, status menu, serta penyimpanan beberapa bahan dan takarannya. |
| 2 | Pencatatan stok masuk; batas minimum per bahan diatur Manajer dan daftar bahan menipis langsung mengikutinya. | Ya | Login sebagai Manajer, catat stok masuk, ubah batas minimum bahan, lalu periksa daftar bahan menipis. |
| 3 | Pesanan dengan beberapa item; stok bahan berkurang sesuai resep × jumlah porsi; menu tanpa resep atau nonaktif tidak dapat dipesan. | Ya | Buat pesanan dengan beberapa item dan jumlah porsi, periksa pengurangan stok, lalu coba pesan menu tanpa resep atau nonaktif. |
| 4 | Pesanan ditolak bila bahan tidak cukup, kebutuhan gabungan antar item dihitung benar (butir inti). | Ya | Buat pesanan beberapa menu yang menggunakan bahan sama hingga kebutuhan gabungan melebihi stok. Pastikan pesanan ditolak. |
| 5 | Menu otomatis berstatus Habis bila bahan tidak cukup untuk 1 porsi. | Ya | Kurangi stok bahan hingga tidak mencukupi satu porsi, kemudian periksa status menu. |
| 6 | Status pesanan berjenjang, loncat ditolak; batal hanya saat Baru, hanya oleh Kasir, dan stok kembali. | Ya | Uji perubahan status secara berurutan, coba loncat status, lalu batalkan pesanan Baru sebagai Kasir dan periksa pengembalian stok. |
| 7 | Struk: subtotal, service 5%, pajak 10% (urutan benar), total; struk lama tidak berubah bila harga jual menu diubah (butir inti). | Ya | Buat pesanan, periksa subtotal, service, pajak, dan total. Ubah harga menu, lalu buka kembali struk lama dan periksa nilainya. |
| 8 | HPP dan margin per menu dari resep. | Ya | Login sebagai Manajer, periksa perhitungan HPP dan margin menu berdasarkan resep serta harga bahan. |
| 9 | Laporan penjualan per menu, bahan menipis, margin per menu; hak akses: kelola menu, resep, bahan, stok masuk, dan laporan hanya Manajer. | Ya | Login sebagai Manajer untuk memeriksa laporan dan pengelolaan data. Login sebagai Kasir untuk memeriksa batas akses, termasuk mencoba membuka alamat halaman Manajer secara langsung. |
| 10 | Data awal CSV: satuan dinormalkan, nama bahan salah ketik di resep dicocokkan, bahan tidak dikenal tidak diimpor, batas minimum awal 0. | Ya | Jalankan perintah impor CSV, lalu periksa hasil pencocokan nama bahan, normalisasi satuan, bahan tidak dikenal, dan nilai stok minimum awal. |
| 11 | Integrasi Supplier (dengan API key), fallback harga terakhir + tanggal. | Ya | Isi API key, jalankan pembaruan harga Supplier API, periksa harga dan tanggal pembaruan. Periksa juga penggunaan harga terakhir ketika pengambilan harga gagal. |
| 12 | Akun pelanggan lengkap (APK): daftar sendiri dengan nomor HP unik + password minimal 8 karakter, login dengan nomor HP, ganti password, lupa password direset Kasir (wajib ganti saat login berikutnya), logout. | Tidak | APK Android tidak dikembangkan dalam proyek ini. |
| 13 | Pelanggan (APK) memesan dengan memilih nomor meja; aturan pesanan dan stok sama dengan pesanan dari Kasir; hanya boleh satu pesanan berstatus Baru pada satu waktu. | Tidak | APK Android tidak dikembangkan dalam proyek ini. |
| 14 | Pelanggan (APK) memantau status dan struk pesanannya sendiri; pesanan orang lain tidak bisa dibuka. | Tidak | APK Android tidak dikembangkan dalam proyek ini. |

**Keterangan:** Butir 4 dan 7 merupakan butir inti penerimaan UKK. Pengujian aplikasi dilakukan berdasarkan alur penggunaan dan hasil yang diperoleh selama pengembangan.

## 10. Hasil Validasi Perubahan Terbaru

Validasi yang dilaporkan setelah perbaikan kode:
- `php artisan test`: 45 pengujian berhasil dengan 230 assertions.
- `npm.cmd run build`: berhasil.
- Laravel Pint: pemeriksaan format kode berhasil.
- `php -l`: pemeriksaan sintaks PHP pada file yang diubah berhasil.
- Tidak dilakukan migration baru atau reset database untuk perubahan tersebut.

## 11. Fitur yang Belum Selesai dan Keterbatasan

- APK Android tidak dikembangkan dalam proyek ini sehingga persyaratan yang secara khusus ditujukan untuk APK pada butir 12–14 tidak terpenuhi.
- Fitur website untuk Kasir dan Manajer telah diuji dan berjalan.
- Import data CSV telah berhasil dilakukan.
- Integrasi Supplier API telah berhasil diuji dengan pembaruan 20 harga bahan.

## 12. Referensi dan Bantuan

### Referensi Teknologi
- PHP: https://www.php.net/docs.php
- Laravel 13: https://laravel.com/docs/13.x
- MySQL: https://dev.mysql.com/doc/
- Tailwind CSS: https://tailwindcss.com/docs
- Vite: https://vite.dev/guide/
- Composer: https://getcomposer.org/doc/
- Node.js: https://nodejs.org/docs/

### Bantuan Pengembangan
- **ChatGPT (OpenAI):** Digunakan sebagai alat bantu dalam memahami kode program, menyelesaikan kendala, memeriksa kesalahan, menyusun dokumentasi, serta memberikan arahan selama proses pengembangan dan pengujian.
- Dokumentasi resmi teknologi digunakan sebagai referensi dalam memahami framework, bahasa pemrograman, dan perangkat pengembangan.

---

**UKK Kedai Kopi Senja — 2026**
