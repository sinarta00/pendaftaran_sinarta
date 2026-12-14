<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rbi_participants', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('birth_place');
            $table->date('birth_date');
            $table->enum('gender', ['L', 'P']);
            $table->string('domisili_kota');
            $table->enum('education', ['SMA/SMK', 'D3', 'S1', 'S2', 'S3']);
            $table->foreignId('training_schedule_id')->nullable()->constrained('training_schedules');
            $table->unsignedInteger('work_experience_years');
            $table->string('company_name')->nullable();
            $table->string('information_source');
            $table->boolean('agreement_checkbox')->default(false);
            $table->enum('status', ['pending', 'dp_paid', 'full_paid'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rbi_participants');
    }
};
