<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rbi_document_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rbi_participant_id')->constrained('rbi_participants')->onDelete('cascade');
            $table->string('ktp_number');
            $table->string('diploma_number');
            $table->string('scan_ktp');
            $table->string('cv_file');
            $table->string('photo_file');
            $table->string('scan_diploma');
            $table->string('integrity_pact');
            $table->string('health_certificate');
            $table->string('work_experience_letter');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rbi_document_uploads');
    }
};
