<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rbi_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rbi_participant_id')->constrained('rbi_participants')->onDelete('cascade');
            $table->string('invoice_number')->nullable();
            $table->enum('payment_type', ['dp', 'full']);
            $table->decimal('amount', 12, 2);
            $table->decimal('remaining_amount', 12, 2)->default(0);
            $table->date('payment_date')->nullable();
            $table->enum('status', ['pending', 'confirmed'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rbi_payments');
    }
};
