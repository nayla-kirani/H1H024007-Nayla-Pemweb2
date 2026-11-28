package middleware

import (
	"os"

	"github.com/gofiber/fiber/v3"
)

func KunciApi(c fiber.Ctx) error {
	apiKey := os.Getenv("API_KEY")
	requestKey := c.Get("X-Api-Key")

	if apiKey == "" || requestKey != apiKey {
		return c.Status(fiber.StatusUnauthorized).JSON(fiber.Map{
			"message": "API Key tidak valid atau tidak tersedia",
		})
	}

	return c.Next()
}
