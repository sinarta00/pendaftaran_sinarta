<?php
// database/seeders/ReferralCodeSeeder.php

namespace Database\Seeders;

use App\Models\ReferralCode;
use Illuminate\Database\Seeder;

class ReferralCodeSeeder extends Seeder
{
    public function run()
    {
        ReferralCode::updateOrCreate(
            ['code' => 'EARLY2025'],
            [
                'owner_type' => 'individual',
                'owner_name' => 'Tim Marketing',
                'description' => 'Diskon Early Bird 2025',
                'discount_amount' => 500000,
                'discount_percentage' => 0,
                'commission_amount' => 100000,
                'commission_percentage' => 0,
                'is_active' => true
            ]
        );

        ReferralCode::updateOrCreate(
            ['code' => 'CORP10'],
            [
                'owner_type' => 'company',
                'owner_name' => 'PT Mitra Utama',
                'description' => 'Diskon Corporate 10%',
                'discount_amount' => 0,
                'discount_percentage' => 10,
                'commission_amount' => 150000,
                'commission_percentage' => 0,
                'is_active' => true
            ]
        );
    }
}