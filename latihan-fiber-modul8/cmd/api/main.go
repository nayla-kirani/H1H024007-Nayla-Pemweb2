package main

import (
	"errors"
	"log"

	"github.com/gofiber/fiber/v3"
	"github.com/gofiber/fiber/v3/middleware/logger"
	"github.com/gofiber/fiber/v3/middleware/recover"
	"github.com/gofiber/fiber/v3/middleware/requestid"

	"latihan-fiber/internal/config"
	"latihan-fiber/internal/router"
)

func penanganGalat(c fiber.Ctx, err error) error {
	kode := fiber.StatusInternalServerError
	pesan := "Terjadi kesalahan pada server"

	var galatFiber *fiber.Error

	if errors.As(err, &galatFiber) && galatFiber != nil {
		kode = galatFiber.Code

		if kode < 500 {
			pesan = galatFiber.Message
		}
	}

	if kode >= 500 {
		log.Printf("Galat internal: %v", err)
	}

	return c.Status(kode).JSON(fiber.Map{
		"sukses": false,
		"pesan":  pesan,
	})
}

func main() {
	konf := config.Muat()

	if len(konf.JwtSecret) < 32 {
		log.Fatal("JWT_SECRET harus memiliki minimal 32 karakter")
	}

	config.HubungkanBasisData(konf)
	config.Migrasi()
	config.DataAwal()

	app := fiber.New(fiber.Config{
		ErrorHandler: penanganGalat,
	})

	app.Use(recover.New())
	app.Use(requestid.New())
	app.Use(logger.New())

	router.SetupRoutes(app)

	app.Use(func(c fiber.Ctx) error {
		return fiber.NewError(
			fiber.StatusNotFound,
			"Endpoint tidak ditemukan",
		)
	})

	log.Fatal(app.Listen(":" + konf.Port))
}
