package model

import "time"

type TokenDicabut struct {
	ID          uint      `gorm:"primaryKey"`
	HashToken   string    `gorm:"size:64;uniqueIndex;not null"`
	Kedaluwarsa time.Time `gorm:"not null;index"`
	CreatedAt   time.Time
}

func (TokenDicabut) TableName() string {
	return "daftar_hitam_token"
}
