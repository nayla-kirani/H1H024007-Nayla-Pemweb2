# Praktikum Pemrograman Web 2

Repository ini berisi hasil praktikum Pemrograman Web 2 mengenai instalasi dan penggunaan framework **Laravel** dan **Fiber**.

## Struktur Repository

Repository ini terdiri dari dua proyek utama:

```
H1H024007-NamaPanggilan-Pemweb2
│
├── latihan-laravel
│
└── latihan-fiber
```

---

# 1. Laravel

## Deskripsi

Laravel merupakan framework berbasis bahasa pemrograman PHP yang menggunakan konsep MVC (Model View Controller).

Laravel digunakan untuk membantu proses pengembangan aplikasi web dengan menyediakan fitur seperti routing, migration, controller, dan pengelolaan database.


## Instalasi Laravel

Tahapan instalasi Laravel yang dilakukan:

1. Memastikan PHP dan Composer telah terpasang.
2. Membuat project Laravel menggunakan Composer.

Perintah instalasi:

```bash
composer create-project laravel/laravel latihan-laravel
```

Setelah proses instalasi selesai, project Laravel dapat dijalankan menggunakan perintah:

```bash
php artisan serve
```


## Struktur Folder Laravel

Beberapa folder penting pada Laravel:

| Folder | Fungsi |
|---|---|
| app | Menyimpan logika aplikasi seperti Model dan Controller |
| routes | Menyimpan konfigurasi routing aplikasi |
| resources | Menyimpan tampilan aplikasi |
| database | Menyimpan file migration dan database |
| config | Menyimpan konfigurasi aplikasi |


---

# 2. Fiber

## Deskripsi

Fiber merupakan framework web pada bahasa pemrograman Go yang terinspirasi dari Express.js.

Fiber memiliki performa tinggi dan struktur yang sederhana sehingga cocok digunakan untuk membangun aplikasi web berbasis Go.


## Instalasi Fiber

Tahapan instalasi Fiber:

1. Memastikan bahasa pemrograman Go telah terpasang.
2. Membuat module Go.
3. Menginstall framework Fiber.


Perintah instalasi:

```bash
go mod init latihan-fiber
```

Kemudian install Fiber:

```bash
go get github.com/gofiber/fiber/v2
```


Program dapat dijalankan dengan:

```bash
go run main.go
```


## Struktur Folder Fiber

Beberapa file penting pada Fiber:

| File | Fungsi |
|---|---|
| main.go | File utama untuk menjalankan aplikasi |
| go.mod | Menyimpan informasi module dan dependency |
| go.sum | Menyimpan informasi checksum dependency |


---

# Perbandingan Laravel dan Fiber

| Aspek | Laravel | Fiber |
|---|---|---|
| Bahasa Pemrograman | PHP | Go |
| Framework | Laravel | Fiber |
| Proses Instalasi | Membutuhkan PHP dan Composer sebelum instalasi | Membutuhkan Go dan Go Module |
| Perintah Instalasi | composer create-project laravel/laravel | go mod init dan go get fiber |
| Struktur Project | Struktur lebih lengkap dengan konsep MVC | Struktur lebih sederhana dan fleksibel |
| Konfigurasi Awal | Membutuhkan pengaturan environment melalui file .env | Konfigurasi lebih sederhana melalui file Go |
| Dependency | Menggunakan Composer untuk mengelola package | Menggunakan Go Module |
| Kemudahan Instalasi | Membutuhkan beberapa konfigurasi awal | Proses instalasi relatif lebih ringan |
| Dokumentasi | Dokumentasi sangat lengkap dan banyak digunakan | Dokumentasi lebih sederhana tetapi mudah dipahami |


---

# Kesimpulan

Berdasarkan proses instalasi yang dilakukan, Laravel memiliki struktur project yang lebih lengkap dengan konsep MVC sehingga cocok digunakan untuk pengembangan aplikasi web yang besar dan terstruktur.

Sedangkan Fiber memiliki proses instalasi yang lebih sederhana dan ringan karena menggunakan bahasa Go. Fiber cocok digunakan untuk membuat aplikasi web dengan performa tinggi dan kebutuhan backend yang cepat.

Kedua framework memiliki kelebihan masing-masing sesuai dengan kebutuhan pengembangan aplikasi.
