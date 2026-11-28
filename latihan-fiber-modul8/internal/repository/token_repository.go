package repository

import (
	"crypto/sha256"
	"encoding/hex"
	"time"

	"gorm.io/gorm/clause"

	"latihan-fiber/internal/config"
	"latihan-fiber/internal/model"
)

func hashToken(token string) string {
	hash := sha256.Sum256([]byte(token))
	return hex.EncodeToString(hash[:])
}

func CatatTokenDicabut(token string, kedaluwarsa time.Time) error {
	data := model.TokenDicabut{
		HashToken:   hashToken(token),
		Kedaluwarsa: kedaluwarsa,
	}

	return config.DB.
		Clauses(clause.OnConflict{DoNothing: true}).
		Create(&data).Error
}

func ApakahTokenDicabut(token string) (bool, error) {
	var jumlah int64

	err := config.DB.
		Model(&model.TokenDicabut{}).
		Where("hash_token = ?", hashToken(token)).
		Count(&jumlah).Error

	if err != nil {
		return false, err
	}

	return jumlah > 0, nil
}
