# Sistem Informasi Perpustakaan

Aplikasi web sederhana berbasis PHP Native dengan arsitektur MVVM untuk mengelola data perpustakaan: kategori buku, buku, anggota, dan peminjaman.

## Tema

Tema yang dipilih adalah **Perpustakaan**. Aplikasi mencatat koleksi buku beserta kategorinya, data anggota, dan transaksi peminjaman buku oleh anggota.

## Struktur Folder

```
perpustakaan/
├── config/
│   └── database.php            Koneksi database (PDO, singleton)
├── Models/
│   ├── BaseModel.php           Kelas induk: find(), delete(), count()
│   ├── KategoriModel.php
│   ├── BukuModel.php
│   ├── AnggotaModel.php
│   └── PeminjamanModel.php
├── ViewModels/
│   ├── BaseViewModel.php       Data binding, sanitasi, layout, flash message
│   ├── HomeViewModel.php
│   ├── KategoriViewModel.php
│   ├── BukuViewModel.php
│   ├── AnggotaViewModel.php
│   └── PeminjamanViewModel.php
├── Views/                      Template HTML murni (tanpa tag PHP)
│   ├── layout.html
│   ├── flash.html
│   ├── option.html
│   ├── home.html
│   ├── kategori_list.html / kategori_row.html / kategori_form.html
│   ├── buku_list.html / buku_row.html / buku_form.html
│   ├── anggota_list.html / anggota_row.html / anggota_form.html
│   └── peminjaman_list.html / peminjaman_row.html / peminjaman_form.html
├── database.sql                Skema database dan data contoh
├── index.php                   Router (entry point)
└── README.md
```

## Struktur Database

Database: `db_perpustakaan`

### Tabel `kategori`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary Key |
| nama_kategori | VARCHAR(100) | Wajib diisi |
| deskripsi | VARCHAR(255) | Opsional |

### Tabel `anggota`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary Key |
| nama | VARCHAR(100) | Wajib diisi |
| email | VARCHAR(100) | Wajib diisi, divalidasi format email |
| telepon | VARCHAR(20) | Opsional |
| alamat | VARCHAR(255) | Opsional |

### Tabel `buku`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary Key |
| kategori_id | INT | Foreign Key ke `kategori.id` |
| judul | VARCHAR(150) | Wajib diisi |
| penulis | VARCHAR(100) | Wajib diisi |
| tahun_terbit | YEAR | Opsional |
| stok | INT | Default 1 |

### Tabel `peminjaman`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary Key |
| anggota_id | INT | Foreign Key ke `anggota.id` |
| buku_id | INT | Foreign Key ke `buku.id` |
| tanggal_pinjam | DATE | Wajib diisi |
| tanggal_kembali | DATE | Opsional (NULL jika belum kembali) |
| status | ENUM('Dipinjam','Dikembalikan') | Default 'Dipinjam' |

### Relasi (Primary Key - Foreign Key)

| Tabel Anak | Foreign Key | Tabel Induk | Aturan Hapus |
|---|---|---|---|
| buku | kategori_id | kategori (id) | RESTRICT |
| peminjaman | anggota_id | anggota (id) | RESTRICT |
| peminjaman | buku_id | buku (id) | RESTRICT |

Relasi bertipe one-to-many: satu kategori memiliki banyak buku, satu anggota dapat melakukan banyak peminjaman, dan satu buku dapat dipinjam berkali-kali. Aturan RESTRICT mencegah data induk dihapus selama masih dipakai oleh data anak.

## Pemenuhan Ketentuan Tugas

| Ketentuan | Pemenuhan |
|---|---|
| Minimal 4 tabel | 4 tabel: kategori, anggota, buku, peminjaman |
| Setiap tabel minimal 2 kolom | Setiap tabel memiliki 4 sampai 6 kolom |
| Minimal 2 relasi PK-FK | 3 relasi (lihat tabel relasi di atas) |
| CRUD untuk semua tabel | Create, Read, Update, Delete tersedia untuk keempat tabel |
| Struktur MVVM | Folder `config/`, `Models/`, `ViewModels/`, `Views/`, dan `index.php` |
| Data binding dengan template HTML murni | Lihat bagian Data Binding di bawah |

## Penjelasan Arsitektur MVVM

**Model** (`Models/`)
Bertanggung jawab atas akses data. Seluruh query memakai PDO prepared statement. `BaseModel` menyediakan operasi umum (`find`, `delete`, `count`), sedangkan model turunan menyediakan `create`, `update`, dan query khusus. `BukuModel::allWithKategori()` dan `PeminjamanModel::allWithRelasi()` menggunakan JOIN untuk menampilkan data dari tabel yang berelasi.

**ViewModel** (`ViewModels/`)
Perantara antara Model dan View. ViewModel mengambil data dari Model, melakukan validasi input, menyiapkan data untuk ditampilkan, dan mengatur pesan sukses atau error. ViewModel tidak berisi query SQL dan tidak berisi markup HTML.

**View** (`Views/`)
Berisi template `.html` murni tanpa satu pun tag `<?php ... ?>`. View hanya memuat markup dan placeholder `{{nama_placeholder}}`.

**Router** (`index.php`)
Entry point aplikasi. Membaca parameter `page` dan `action` pada URL, lalu memanggil ViewModel yang sesuai.

### Alur Request

```
Browser -> index.php (router) -> ViewModel -> Model -> Database
                                     |
                                     v
                         Views/*.html (data binding)
                                     |
                                     v
                                  Browser
```

### Tabel Routing

| URL | Method | Fungsi |
|---|---|---|
| `index.php?page=<halaman>` | GET | Menampilkan daftar data |
| `index.php?page=<halaman>&action=create` | GET | Menampilkan form tambah |
| `index.php?page=<halaman>&action=edit&id=<id>` | GET | Menampilkan form edit |
| `index.php?page=<halaman>&action=save` | POST | Menyimpan data (tambah atau ubah) |
| `index.php?page=<halaman>&action=delete` | POST | Menghapus data |

Nilai `<halaman>` yang tersedia: `home`, `kategori`, `buku`, `anggota`, `peminjaman`.

## Data Binding

Data binding dilakukan oleh method `template()` pada `BaseViewModel`:

```php
protected function template(string $name, array $data = [], array $raw = []): string
{
    $html = file_get_contents(__DIR__ . '/../Views/' . $name . '.html');
    foreach ($data as $key => $value) {
        $val = in_array($key, $raw, true) ? (string) $value : $this->e($value);
        $html = str_replace('{{' . $key . '}}', $val, $html);
    }
    return $html;
}
```

Langkah kerjanya:
1. File template dibaca menggunakan `file_get_contents()`.
2. Setiap placeholder `{{key}}` diganti dengan nilai dari array data menggunakan `str_replace()`.
3. Setiap nilai disanitasi dengan `htmlspecialchars()` melalui method `e()` sebelum dimasukkan ke template.
4. Parameter `$raw` hanya dipakai untuk placeholder yang berisi HTML hasil rakitan dari template lain (misalnya `{{rows}}`, `{{content}}`, dan `{{options_kategori}}`). HTML tersebut dibangun dari template yang nilainya sudah disanitasi, sehingga tidak di-escape ulang.

Contoh template baris (`Views/buku_row.html`):

```html
<tr>
  <td>{{id}}</td><td>{{judul}}</td><td>{{penulis}}</td>
  <td>{{nama_kategori}}</td><td>{{tahun_terbit}}</td><td>{{stok}}</td>
  ...
</tr>
```

Tabel daftar dirakit dengan mengulang `buku_row.html` untuk setiap data, menggabungkan hasilnya menjadi `{{rows}}` pada `buku_list.html`, lalu membungkusnya dengan `layout.html` melalui placeholder `{{content}}`.

## Fitur per Modul

| Modul | Fitur |
|---|---|
| Beranda | Ringkasan jumlah data pada setiap tabel |
| Kategori | CRUD kategori. Hapus ditolak bila kategori masih dipakai buku. |
| Buku | CRUD buku. Kategori dipilih dari dropdown dan ditampilkan lewat JOIN. |
| Anggota | CRUD anggota dengan validasi format email. Hapus ditolak bila anggota memiliki riwayat peminjaman. |
| Peminjaman | CRUD peminjaman. Anggota dan buku dipilih dari dropdown, ditampilkan lewat JOIN. |

## Keamanan dan Validasi

- **SQL Injection**: seluruh query memakai PDO prepared statement.
- **XSS**: seluruh data yang ditampilkan disanitasi dengan `htmlspecialchars()` (`ENT_QUOTES`, UTF-8).
- **Penghapusan data**: hanya dapat dilakukan lewat method POST, sehingga tidak terpicu oleh akses URL biasa.
- **Validasi server-side**: field wajib diperiksa di ViewModel, status peminjaman dibatasi pada nilai yang diizinkan, dan angka dikonversi ke tipe integer.
- **Integritas data**: foreign key dengan aturan RESTRICT, dan kegagalan penghapusan ditangani dengan `try/catch` pada `PDOException` lalu ditampilkan sebagai pesan yang mudah dipahami.
