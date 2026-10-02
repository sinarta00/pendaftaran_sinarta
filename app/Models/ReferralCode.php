<?php
// app/Models/ReferralCode.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'owner_type',
        'owner_name',
        'owner_phone',
        'owner_email',
        'description',
        'discount_amount',
        'discount_percentage',
        'commission_amount',
        'commission_percentage',
        'usage_limit',
        'is_active'
    ];

    protected $casts = [
        'discount_amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    /**
     * Hitung nominal potongan harga (diskon) untuk peserta
     */
    public function calculateDiscount(float $originalPrice): float
    {
        if ($this->discount_amount > 0) {
            return min($originalPrice, (float) $this->discount_amount);
        }

        if ($this->discount_percentage > 0) {
            return round(($originalPrice * $this->discount_percentage) / 100, 2);
        }

        return 0;
    }

    /**
     * Hitung nominal komisi/benefit untuk pemilik kode
     */
    public function calculateCommission(float $originalPrice): float
    {
        if ($this->commission_amount > 0) {
            return (float) $this->commission_amount;
        }

        if ($this->commission_percentage > 0) {
            return round(($originalPrice * $this->commission_percentage) / 100, 2);
        }

        return 0;
    }
}