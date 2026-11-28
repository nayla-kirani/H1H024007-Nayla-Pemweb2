package handler_test

import (
	"net/http/httptest"
	"strings"
	"testing"

	"github.com/gofiber/fiber/v3"
	"latihan-fiber/internal/handler"
)

func TestValidasiPembaruanMahasiswa(t *testing.T) {
	app := fiber.New()

	app.Put("/api/mahasiswa/:id", handler.PerbaruiMahasiswa)

	kasus := []struct {
		nama   string
		id     string
		body   string
		status int
	}{
		{"IPK_melebihi_4", "1", `{"ipk":4.5}`, 422},
		{"IPK_negatif", "1", `{"ipk":-1}`, 422},
		{"Email_tidak_valid", "1", `{"email":"salah"}`, 422},
		{"Nama_terlalu_pendek", "1", `{"nama":"A"}`, 422},
		{"Angkatan_tidak_valid", "1", `{"angkatan":1900}`, 422},
		{"Program_studi_tidak_valid", "1", `{"program_studi_id":0}`, 422},
		{"Body_kosong", "1", `{}`, 422},
		{"JSON_tidak_valid", "1", `{"ipk":`, 400},
		{"ID_tidak_valid", "abc", `{}`, 400},
		{"ID_nol", "0", `{}`, 400},
	}

	for _, k := range kasus {
		t.Run(k.nama, func(t *testing.T) {
			req := httptest.NewRequest(
				"PUT",
				"/api/mahasiswa/"+k.id,
				strings.NewReader(k.body),
			)

			req.Header.Set("Content-Type", "application/json")

			resp, err := app.Test(req)
			if err != nil {
				t.Fatal(err)
			}
			defer resp.Body.Close()

			if resp.StatusCode != k.status {
				t.Errorf(
					"Status diharapkan %d, diperoleh %d",
					k.status, resp.StatusCode,
				)
			}
		})
	}
}
