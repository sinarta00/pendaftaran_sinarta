<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('referral_codes', function (Blueprint $table) {
            $table->enum('owner_type', ['individual', 'company'])->default('individual')->after('code');
            $table->string('owner_name')->nullable()->after('owner_type');
            $table->string('owner_phone')->nullable()->after('owner_name');
            $table->string('owner_email')->nullable()->after('owner_phone');
            $table->decimal('commission_amount', 10, 2)->default(0)->after('discount_percentage');
            $table->integer('commission_percentage')->default(0)->after('commission_amount');
            $table->integer('usage_limit')->nullable()->after('commission_percentage');
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->foreignId('referral_code_id')->nullable()->after('referral_code')->constrained('referral_codes')->nullOnDelete();
            $table->decimal('discount_amount', 10, 2)->default(0)->after('referral_code_id');
            $table->decimal('commission_amount', 10, 2)->default(0)->after('discount_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropForeign(['referral_code_id']);
            $table->dropColumn(['referral_code_id', 'discount_amount', 'commission_amount']);
        });

        Schema::table('referral_codes', function (Blueprint $table) {
            $table->dropColumn([
                'owner_type',
                'owner_name',
                'owner_phone',
                'owner_email',
                'commission_amount',
                'commission_percentage',
                'usage_limit',
            ]);
        });
    }
};
