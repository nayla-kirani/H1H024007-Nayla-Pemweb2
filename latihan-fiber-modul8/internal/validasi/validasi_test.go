package validasi

import "testing"

func TestValidasiNIM(t *testing.T) {
	kasus := []struct {
		nama  string
		nim   string
		valid bool
	}{
		{"NIM benar", "H12345678", true},
		{"NIM tanpa H", "260001", false},
		{"NIM dengan H kedua", "H1H024007", false},
		{"NIM berisi huruf", "HABC123", false},
	}

	for _, k := range kasus {
		t.Run(k.nama, func(t *testing.T) {
			data := struct {
				NIM string `validate:"required,min=5,max=20,nim_h"`
			}{NIM: k.nim}

			hasil := Periksa(data)
			berhasil := len(hasil) == 0

			if berhasil != k.valid {
				t.Errorf("NIM %s: hasil validasi tidak sesuai", k.nim)
			}
		})
	}
}
