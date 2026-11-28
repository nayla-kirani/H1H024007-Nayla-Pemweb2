package handler_test

import (
	"net/http/httptest"
	"testing"

	"github.com/gofiber/fiber/v3"

	"latihan-fiber/internal/handler"
	"latihan-fiber/internal/middleware"
)

func TestStatusEndpoint(t *testing.T) {
	app := fiber.New()

	app.Get("/api/status", func(c fiber.Ctx) error {
		return c.JSON(fiber.Map{"sukses": true})
	})

	permintaan := httptest.NewRequest("GET", "/api/status", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}
	defer respons.Body.Close()

	if respons.StatusCode != 200 {
		t.Errorf("Status diharapkan 200, diperoleh %d",
			respons.StatusCode)
	}
}

func TestDetailMahasiswaIdBukanAngka(t *testing.T) {
	app := fiber.New()

	app.Get("/api/mahasiswa/:id", handler.DetailMahasiswa)

	permintaan := httptest.NewRequest(
		"GET", "/api/mahasiswa/abc", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}
	defer respons.Body.Close()

	if respons.StatusCode != 400 {
		t.Errorf("Status diharapkan 400, diperoleh %d",
			respons.StatusCode)
	}
}

func TestHapusMahasiswaIdBukanAngka(t *testing.T) {
	app := fiber.New()

	app.Delete("/api/mahasiswa/:id", handler.HapusMahasiswa)

	permintaan := httptest.NewRequest(
		"DELETE", "/api/mahasiswa/abc", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}
	defer respons.Body.Close()

	if respons.StatusCode != 400 {
		t.Errorf("Status diharapkan 400, diperoleh %d",
			respons.StatusCode)
	}
}

func TestPulihkanMahasiswaIdTidakValid(t *testing.T) {
	app := fiber.New()

	app.Post("/api/mahasiswa/:id/restore",
		handler.PulihkanMahasiswa)

	permintaan := httptest.NewRequest(
		"POST", "/api/mahasiswa/0/restore", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}
	defer respons.Body.Close()

	if respons.StatusCode != 400 {
		t.Errorf("Status diharapkan 400, diperoleh %d",
			respons.StatusCode)
	}
}

func TestAksesTanpaToken(t *testing.T) {
	app := fiber.New()

	app.Get("/api/mahasiswa",
		middleware.Autentikasi(),
		handler.DaftarMahasiswa)

	permintaan := httptest.NewRequest(
		"GET", "/api/mahasiswa", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}
	defer respons.Body.Close()

	if respons.StatusCode != 401 {
		t.Errorf("Status diharapkan 401, diperoleh %d",
			respons.StatusCode)
	}
}
