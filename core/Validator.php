<?php
/**
 * Validator
 * Server-side input validation dengan pesan error dalam Bahasa Indonesia
 */
class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Field wajib diisi
     */
    public function required(string $field, string $label): static
    {
        if (empty($this->data[$field]) && $this->data[$field] !== '0') {
            $this->errors[$field] = "{$label} wajib diisi.";
        }
        return $this;
    }

    /**
     * Validasi format email
     */
    public function email(string $field, string $label): static
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label} harus berupa email yang valid.";
        }
        return $this;
    }

    /**
     * Validasi panjang minimum string
     */
    public function minLength(string $field, string $label, int $min): static
    {
        if (!empty($this->data[$field]) && mb_strlen($this->data[$field]) < $min) {
            $this->errors[$field] = "{$label} minimal {$min} karakter.";
        }
        return $this;
    }

    /**
     * Validasi panjang maksimum string
     */
    public function maxLength(string $field, string $label, int $max): static
    {
        if (!empty($this->data[$field]) && mb_strlen($this->data[$field]) > $max) {
            $this->errors[$field] = "{$label} maksimal {$max} karakter.";
        }
        return $this;
    }

    /**
     * Validasi nilai minimum angka
     */
    public function min(string $field, string $label, float $min): static
    {
        $value = $this->data[$field] ?? null;
        if ($value !== null && $value !== '' && (float)$value < $min) {
            $this->errors[$field] = "{$label} minimal {$min}.";
        }
        return $this;
    }

    /**
     * Validasi nilai maksimum angka
     */
    public function max(string $field, string $label, float $max): static
    {
        $value = $this->data[$field] ?? null;
        if ($value !== null && $value !== '' && (float)$value > $max) {
            $this->errors[$field] = "{$label} maksimal {$max}.";
        }
        return $this;
    }

    /**
     * Validasi tipe numerik
     */
    public function numeric(string $field, string $label): static
    {
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = "{$label} harus berupa angka.";
        }
        return $this;
    }

    /**
     * Validasi nilai dalam daftar yang diizinkan
     */
    public function in(string $field, string $label, array $allowed): static
    {
        if (!empty($this->data[$field]) && !in_array($this->data[$field], $allowed, true)) {
            $allowedStr = implode(', ', $allowed);
            $this->errors[$field] = "{$label} harus salah satu dari: {$allowedStr}.";
        }
        return $this;
    }

    /**
     * Validasi dua field harus sama (konfirmasi password)
     */
    public function matches(string $field, string $label, string $matchField, string $matchLabel): static
    {
        if (!empty($this->data[$field]) && $this->data[$field] !== ($this->data[$matchField] ?? '')) {
            $this->errors[$field] = "{$label} tidak cocok dengan {$matchLabel}.";
        }
        return $this;
    }

    /**
     * Validasi format URL
     */
    public function url(string $field, string $label): static
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_URL)) {
            $this->errors[$field] = "{$label} harus berupa URL yang valid.";
        }
        return $this;
    }

    /**
     * Validasi format tanggal (Y-m-d)
     */
    public function date(string $field, string $label): static
    {
        if (!empty($this->data[$field])) {
            $d = DateTime::createFromFormat('Y-m-d', $this->data[$field]);
            if (!$d || $d->format('Y-m-d') !== $this->data[$field]) {
                $this->errors[$field] = "{$label} harus berupa tanggal yang valid (YYYY-MM-DD).";
            }
        }
        return $this;
    }

    /**
     * Cek apakah validasi berhasil (tidak ada error)
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Cek apakah ada error
     */
    public function fails(): bool
    {
        return !$this->passes();
    }

    /**
     * Mendapatkan semua error
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Mendapatkan error untuk field tertentu
     */
    public function getError(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    /**
     * Mendapatkan pesan error pertama
     */
    public function getFirstError(): ?string
    {
        return !empty($this->errors) ? reset($this->errors) : null;
    }
}
