package handler

import (
	"strings"

	"github.com/gofiber/fiber/v3"

	"latihan-fiber/internal/auth"
	"latihan-fiber/internal/config"
	"latihan-fiber/internal/repository"
)

func Logout(c fiber.Ctx) error {
	header := c.Get("Authorization")
	bagian := strings.Fields(header)

	if len(bagian) != 2 || !strings.EqualFold(bagian[0], "Bearer") {
		return fiber.NewError(
			fiber.StatusUnauthorized,
			"Bearer token tidak ditemukan",
		)
	}

	token := bagian[1]
	konf := config.Muat()

	klaim, err := auth.PeriksaToken(token, konf.JwtSecret)
	if err != nil || klaim.ExpiresAt == nil {
		return fiber.NewError(
			fiber.StatusUnauthorized,
			"Token tidak valid atau sudah kedaluwarsa",
		)
	}

	err = repository.CatatTokenDicabut(
		token,
		klaim.ExpiresAt.Time,
	)

	if err != nil {
		return fiber.NewError(
			fiber.StatusInternalServerError,
			"Gagal melakukan logout",
		)
	}

	return c.JSON(fiber.Map{
		"sukses": true,
		"pesan":  "Logout berhasil",
	})
}

func Segarkan(c fiber.Ctx) error {
	bagian := strings.Fields(c.Get("Authorization"))

	if len(bagian) != 2 || !strings.EqualFold(bagian[0], "Bearer") {
		return fiber.NewError(
			fiber.StatusUnauthorized,
			"Bearer token tidak ditemukan",
		)
	}

	tokenLama := bagian[1]
	konf := config.Muat()

	klaim, err := auth.PeriksaToken(tokenLama, konf.JwtSecret)
	if err != nil || klaim.ExpiresAt == nil {
		return fiber.NewError(
			fiber.StatusUnauthorized,
			"Token tidak valid atau sudah kedaluwarsa",
		)
	}

	dicabut, err := repository.ApakahTokenDicabut(tokenLama)
	if err != nil {
		return fiber.NewError(
			fiber.StatusInternalServerError,
			"Gagal memeriksa status token",
		)
	}
	if dicabut {
		return fiber.NewError(
			fiber.StatusUnauthorized,
			"Token sudah dicabut",
		)
	}

	idPengguna, cocok := c.Locals("id_pengguna").(uint)
	if !cocok || idPengguna == 0 {
		return fiber.NewError(
			fiber.StatusUnauthorized,
			"Identitas pengguna tidak valid",
		)
	}

	peran, cocok := c.Locals("peran").(string)
	if !cocok || peran == "" {
		return fiber.NewError(
			fiber.StatusForbidden,
			"Peran pengguna tidak diketahui",
		)
	}

	tokenBaru, err := auth.TerbitkanToken(
		idPengguna,
		peran,
		konf.JwtSecret,
		konf.JwtTtlMenit,
	)
	if err != nil {
		return fiber.NewError(
			fiber.StatusInternalServerError,
			"Gagal menerbitkan token baru",
		)
	}

	if tokenBaru == tokenLama {
		return fiber.NewError(
			fiber.StatusConflict,
			"Token baru belum berbeda dari token lama",
		)
	}

	err = repository.CatatTokenDicabut(
		tokenLama,
		klaim.ExpiresAt.Time,
	)
	if err != nil {
		return fiber.NewError(
			fiber.StatusInternalServerError,
			"Gagal mencabut token lama",
		)
	}

	return c.JSON(fiber.Map{
		"sukses": true,
		"pesan":  "Token berhasil disegarkan",
		"data": fiber.Map{
			"token": tokenBaru,
			"tipe":  "Bearer",
		},
	})
}
