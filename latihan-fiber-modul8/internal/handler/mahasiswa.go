package handler

import (
	"errors"
	"strconv"

	"github.com/gofiber/fiber/v3"
	"gorm.io/gorm"

	"latihan-fiber/internal/model"
	"latihan-fiber/internal/repository"
	"latihan-fiber/internal/validasi"
)

func DaftarMahasiswa(c fiber.Ctx) error {
	halaman, _ := strconv.Atoi(c.Query("halaman", "1"))
	perHalaman, _ := strconv.Atoi(c.Query("per_halaman", "10"))
	angkatan, _ := strconv.Atoi(c.Query("angkatan", "0"))

	if halaman < 1 {
		halaman = 1
	}

	if perHalaman < 1 || perHalaman > 100 {
		perHalaman = 10
	}

	filter := repository.FilterMahasiswa{
		Cari:       c.Query("cari", ""),
		Angkatan:   angkatan,
		Halaman:    halaman,
		PerHalaman: perHalaman,
	}

	daftar, total, err := repository.Ambil(filter)
	if err != nil {
		return fiber.NewError(500, "Gagal mengambil data")
	}

	totalHalaman := int(total) / perHalaman

	if int(total)%perHalaman != 0 {
		totalHalaman++
	}

	return c.JSON(fiber.Map{
		"sukses": true,
		"data":   daftar,
		"meta": fiber.Map{
			"halaman":       halaman,
			"per_halaman":   perHalaman,
			"total":         total,
			"total_halaman": totalHalaman,
		},
	})
}

func DetailMahasiswa(c fiber.Ctx) error {
	id, err := strconv.Atoi(c.Params("id"))
	if err != nil {
		return fiber.NewError(400, "ID harus berupa angka")
	}

	mahasiswa, err := repository.AmbilPerId(uint(id))
	if err != nil {
		if errors.Is(err, gorm.ErrRecordNotFound) {
			return fiber.NewError(404, "Mahasiswa tidak ditemukan")
		}
		return fiber.NewError(500, "Gagal mengambil data")
	}

	return c.JSON(fiber.Map{
		"sukses": true,
		"data":   mahasiswa,
	})
}

func BuatMahasiswa(c fiber.Ctx) error {
	var permintaan PermintaanMahasiswa

	err := c.Bind().Body(&permintaan)
	if err != nil {
		return fiber.NewError(400, "Format body tidak valid")
	}

	galat := validasi.Periksa(permintaan)
	if galat != nil {
		return c.Status(fiber.StatusUnprocessableEntity).JSON(fiber.Map{
			"sukses": false,
			"pesan":  "Data yang dikirim tidak valid",
			"galat":  galat,
		})
	}

	aktif := true
	if permintaan.Aktif != nil {
		aktif = *permintaan.Aktif
	}

	mahasiswa := model.Mahasiswa{
		ProgramStudiID: permintaan.ProgramStudiID,
		Nim:            permintaan.Nim,
		Nama:           permintaan.Nama,
		Email:          permintaan.Email,
		Angkatan:       permintaan.Angkatan,
		Ipk:            permintaan.Ipk,
		Aktif:          aktif,
	}

	err = repository.Simpan(&mahasiswa)
	if err != nil {
		return fiber.NewError(422, "Gagal menyimpan data, periksa keunikan NIM dan email")
	}

	return c.Status(201).JSON(fiber.Map{
		"sukses": true,
		"pesan":  "Data mahasiswa berhasil dibuat",
		"data":   mahasiswa,
	})
}

func PerbaruiMahasiswa(c fiber.Ctx) error {
	id, err := strconv.Atoi(c.Params("id"))
	if err != nil || id <= 0 {
		return fiber.NewError(400, "ID tidak valid")
	}

	var permintaan PermintaanPembaruanMahasiswa

	if err := c.Bind().Body(&permintaan); err != nil {
		return fiber.NewError(400, "Format body tidak valid")
	}

	galat := validasi.Periksa(permintaan)
	if galat != nil {
		return c.Status(422).JSON(fiber.Map{
			"sukses": false,
			"pesan":  "Data yang dikirim tidak valid",
			"galat":  galat,
		})
	}

	if permintaan.Nama == nil &&
		permintaan.Email == nil &&
		permintaan.Angkatan == nil &&
		permintaan.Ipk == nil &&
		permintaan.ProgramStudiID == nil &&
		permintaan.Aktif == nil {
		return fiber.NewError(422, "Tidak ada data untuk diperbarui")
	}

	mahasiswa, err := repository.AmbilPerId(uint(id))
	if err != nil {
		if errors.Is(err, gorm.ErrRecordNotFound) {
			return fiber.NewError(404, "Mahasiswa tidak ditemukan")
		}
		return fiber.NewError(500, "Gagal mengambil data")
	}

	if permintaan.Nama != nil {
		mahasiswa.Nama = *permintaan.Nama
	}
	if permintaan.Email != nil {
		mahasiswa.Email = *permintaan.Email
	}
	if permintaan.Angkatan != nil {
		mahasiswa.Angkatan = *permintaan.Angkatan
	}
	if permintaan.Ipk != nil {
		mahasiswa.Ipk = *permintaan.Ipk
	}
	if permintaan.ProgramStudiID != nil {
		mahasiswa.ProgramStudiID = *permintaan.ProgramStudiID
	}
	if permintaan.Aktif != nil {
		mahasiswa.Aktif = *permintaan.Aktif
	}

	if err := repository.Perbarui(&mahasiswa); err != nil {
		return fiber.NewError(422, "Gagal memperbarui data")
	}

	return c.JSON(fiber.Map{
		"sukses": true,
		"pesan":  "Data mahasiswa berhasil diperbarui",
		"data":   mahasiswa,
	})
}

func HapusMahasiswa(c fiber.Ctx) error {
	id, err := strconv.Atoi(c.Params("id"))
	if err != nil {
		return fiber.NewError(400, "ID harus berupa angka")
	}

	mahasiswa, err := repository.AmbilPerId(uint(id))
	if err != nil {
		return fiber.NewError(404, "Mahasiswa tidak ditemukan")
	}

	err = repository.Hapus(&mahasiswa)
	if err != nil {
		return fiber.NewError(500, "Gagal menghapus data")
	}

	return c.JSON(fiber.Map{
		"sukses": true,
		"pesan":  "Data mahasiswa berhasil dihapus",
	})
}

func PulihkanMahasiswa(c fiber.Ctx) error {
	id, err := strconv.Atoi(c.Params("id"))
	if err != nil || id <= 0 {
		return fiber.NewError(400, "ID tidak valid")
	}

	err = repository.Pulihkan(uint(id))
	if errors.Is(err, gorm.ErrRecordNotFound) {
		return fiber.NewError(404, "Mahasiswa tidak ditemukan")
	}
	if err != nil {
		return fiber.NewError(500, "Gagal memulihkan data")
	}

	return c.JSON(fiber.Map{
		"sukses": true,
		"pesan":  "Data mahasiswa berhasil dipulihkan",
	})
}
