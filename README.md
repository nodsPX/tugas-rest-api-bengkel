# REST API Sistem Bengkel Motor

## 1. Deskripsi
REST API Sistem Bengkel Motor merupakan API untuk mengelola data pelanggan, kendaraan, dan riwayat servis menggunakan Laravel.

## 2. Teknologi
- Laravel
- PHP
- MySQL
- Eloquent ORM
- Laravel API Resource
- Postman

## 3. Database
Nama database: `bengkel_motor`

Tabel:
1. `pelanggans`
2. `kendaraans`
3. `servis`

## 4. Daftar Endpoint

### Pelanggan
| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/pelanggan` | Menampilkan semua pelanggan |
| POST | `/api/pelanggan` | Menambahkan pelanggan |
| GET | `/api/pelanggan/{id}` | Detail pelanggan |
| PUT/PATCH | `/api/pelanggan/{id}` | Mengubah pelanggan |
| DELETE | `/api/pelanggan/{id}` | Menghapus pelanggan |

### Kendaraan
| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/kendaraan` | Menampilkan semua kendaraan |
| POST | `/api/kendaraan` | Menambahkan kendaraan |
| GET | `/api/kendaraan/{id}` | Detail kendaraan |
| PUT/PATCH | `/api/kendaraan/{id}` | Mengubah kendaraan |
| DELETE | `/api/kendaraan/{id}` | Menghapus kendaraan |

### Servis
| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/servis` | Menampilkan riwayat servis |
| POST | `/api/servis` | Menambahkan servis |
| GET | `/api/servis/{id}` | Detail servis |
| PUT/PATCH | `/api/servis/{id}` | Mengubah servis |
| DELETE | `/api/servis/{id}` | Menghapus servis |

## 5. Relasi Database
- Pelanggan memiliki banyak kendaraan.
- Kendaraan dimiliki oleh satu pelanggan.
- Kendaraan memiliki banyak riwayat servis.
- Servis dimiliki oleh satu kendaraan.

## 6. Validasi dan Status HTTP
- `200 OK`: Request berhasil.
- `201 Created`: Data berhasil dibuat.
- `204 No Content`: Data berhasil dihapus.
- `422 Unprocessable Content`: Validasi gagal.
- `404 Not Found`: Data tidak ditemukan.

## 7. Pagination
Endpoint GET menggunakan pagination dengan batas 10 data per halaman.

Contoh:
`GET /api/pelanggan?page=1`

## 8. Cara Menjalankan
1. Jalankan MySQL melalui XAMPP.
2. Buka terminal pada folder project.
3. Jalankan `php artisan serve`.
4. Gunakan Postman untuk menguji endpoint API.