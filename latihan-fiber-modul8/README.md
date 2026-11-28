# PRAKTIKUM PEMROGRAMAN WEB II
## MODUL 8 - VALIDASI, JWT, DAN PENANGANAN GALAT

Nama: Nayla Zazki Kirani
NIM: H1H024007
Program Studi: Teknik Komputer

## 1. Deskripsi Proyek

REST API pengelolaan data mahasiswa menggunakan Go,
Fiber v3, GORM, dan MySQL.

Modul 8 menambahkan:
- Validasi data menggunakan validator
- Validasi NIM khusus
- Registrasi pengguna
- Login menggunakan JWT
- Hash password menggunakan bcrypt
- Middleware autentikasi JWT
- Otorisasi berdasarkan peran
- Refresh JWT
- Logout dengan blacklist token
- Penanganan error JSON terstruktur

## 2. Teknologi

- Go
- Fiber v3
- MySQL
- GORM
- go-playground/validator
- golang-jwt/jwt/v5
- bcrypt
- godotenv

## 3. Konfigurasi

Salin .env.example menjadi .env.

Atur konfigurasi:
- APP_PORT
- DB_HOST
- DB_PORT
- DB_NAME
- DB_USER
- DB_PASS
- JWT_SECRET
- JWT_TTL_MENIT

Gunakan JWT_SECRET acak minimal 32 karakter.
Jangan membagikan .env asli.

## 4. Menjalankan Aplikasi

Pastikan MySQL aktif dan database tersedia.

Jalankan:

go mod download
go run ./cmd/api

Server menggunakan APP_PORT dari konfigurasi.
Pengujian praktikum dilakukan pada port 3004.

## 5. Endpoint Autentikasi

POST /api/auth/registrasi
POST /api/auth/login
GET  /api/auth/profil
POST /api/auth/segarkan
POST /api/auth/logout

Endpoint terlindungi menggunakan header:
Authorization: Bearer TOKEN_JWT

## 6. Endpoint Mahasiswa

GET    /api/mahasiswa/
GET    /api/mahasiswa/:id
POST   /api/mahasiswa/
PUT    /api/mahasiswa/:id
DELETE /api/mahasiswa/:id
POST   /api/mahasiswa/:id/restore

## 7. Hak Akses

Mahasiswa:
- Melihat daftar dan detail mahasiswa.

Dosen:
- Melihat, menambah, dan memperbarui data.

Admin:
- Melihat, menambah, memperbarui, menghapus,
  dan memulihkan data mahasiswa.

## 8. Validasi NIM

Format NIM: huruf H diikuti angka.

Contoh valid: H12345678
Contoh tidak valid: H1H024007

## 9. Keamanan JWT

- Password disimpan sebagai hash bcrypt.
- JWT ditandatangani dengan HS256.
- Token memiliki waktu kedaluwarsa.
- Refresh menerbitkan JWT baru.
- Token lama dicabut saat refresh.
- Logout memasukkan hash token ke blacklist.
- Token yang dicabut ditolak dengan HTTP 401.

## 10. Penanganan Error

HTTP 400: Permintaan tidak valid
HTTP 401: Autentikasi gagal
HTTP 403: Akses tidak diizinkan
HTTP 404: Data atau endpoint tidak ditemukan
HTTP 422: Validasi data gagal
HTTP 500: Kesalahan internal server

## 11. Pengujian

Perintah pemeriksaan:

go test ./...
go vet ./...
go build ./...

Pengujian manual dilakukan terhadap:
- Registrasi dan login
- Profil menggunakan JWT
- Token salah dan tanpa token
- Pembatasan hak akses
- Refresh JWT
- Logout JWT
- Blacklist token MySQL
- Validasi NIM valid dan tidak valid

## 12. Catatan

Proyek ini merupakan pengembangan Modul 7
untuk memenuhi Praktikum Modul 8.