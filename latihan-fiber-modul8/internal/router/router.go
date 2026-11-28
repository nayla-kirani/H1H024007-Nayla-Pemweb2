package router

import (
	"github.com/gofiber/fiber/v3"
	"github.com/gofiber/fiber/v3/middleware/limiter"
	"time"

	"latihan-fiber/internal/handler"
	"latihan-fiber/internal/middleware"
)

func SetupRoutes(app *fiber.App) {
	api := app.Group("/api")

	// Endpoint publik
	api.Get("/status", func(c fiber.Ctx) error {
		return c.JSON(fiber.Map{
			"sukses": true,
			"pesan":  "API Fiber aktif",
		})
	})

	// Registrasi dan login
	api.Post("/auth/registrasi", handler.Registrasi)
	api.Post("/auth/login", limiter.New(limiter.Config{
		Max:        5,
		Expiration: time.Minute,
		LimitReached: func(c fiber.Ctx) error {
			return c.Status(429).JSON(fiber.Map{
				"sukses": false,
				"pesan":  "Terlalu banyak percobaan login",
			})
		},
	}), handler.Login)

	// Endpoint yang membutuhkan JWT
	terlindungi := api.Group(
		"",
		middleware.Autentikasi(),
	)

	// Profil pengguna
	terlindungi.Get("/auth/profil", handler.Profil)
	terlindungi.Post("/auth/segarkan", handler.Segarkan)
	terlindungi.Post("/auth/logout", handler.Logout)

	// CRUD mahasiswa
	mahasiswa := terlindungi.Group("/mahasiswa")

	// Semua pengguna yang login boleh membaca
	mahasiswa.Get("/", handler.DaftarMahasiswa)
	mahasiswa.Get("/:id", handler.DetailMahasiswa)

	// Hanya admin dan dosen boleh menambah data
	mahasiswa.Post(
		"/",
		middleware.HanyaPeran("admin", "dosen"),
		handler.BuatMahasiswa,
	)

	// Hanya admin dan dosen boleh mengubah data
	mahasiswa.Put(
		"/:id",
		middleware.HanyaPeran("admin", "dosen"),
		handler.PerbaruiMahasiswa,
	)

	// Hanya admin boleh menghapus data
	mahasiswa.Delete(
		"/:id",
		middleware.HanyaPeran("admin"),
		handler.HapusMahasiswa,
	)

	// Hanya admin boleh memulihkan data
	mahasiswa.Post(
		"/:id/restore",
		middleware.HanyaPeran("admin"),
		handler.PulihkanMahasiswa,
	)
}
