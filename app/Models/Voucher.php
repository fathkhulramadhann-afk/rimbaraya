<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_purchase', 'quota', 'used', 'expires_at', 'is_active'];
    protected $casts = ['expires_at' => 'date', 'is_active' => 'boolean'];

    /** Mengembalikan pesan error, atau null jika voucher valid. */
    public function check(int $subtotal): ?string
    {
        if (!$this->is_active) return 'Voucher tidak aktif.';
        if ($this->expires_at && $this->expires_at->endOfDay()->isPast()) return 'Voucher sudah kedaluwarsa.';
        if ($this->used >= $this->quota) return 'Kuota voucher sudah habis.';
        if ($subtotal < $this->min_purchase) {
            return 'Minimal belanja Rp ' . number_format($this->min_purchase, 0, ',', '.') . ' untuk voucher ini.';
        }
        return null;
    }
    /**
     * Menghitung potongan: persen dari subtotal atau nominal tetap.
     * Potongan tidak boleh melebihi subtotal.
     */
    public function discountFor(int $subtotal): int
    {
        $d = $this->type === 'percent' ? intdiv($subtotal * $this->value, 100) : $this->value;
        return min($d, $subtotal);
    }
    /** Teks nilai voucher untuk ditampilkan, misalnya 10% atau Rp 10.000. */
    public function getLabelAttribute(): string
    {
        return $this->type === 'percent' ? "{$this->value}%" : 'Rp ' . number_format($this->value, 0, ',', '.');
    }
}
