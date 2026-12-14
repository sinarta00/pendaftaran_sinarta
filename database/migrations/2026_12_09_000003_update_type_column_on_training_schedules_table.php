<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE training_schedules MODIFY COLUMN type VARCHAR(50) NOT NULL");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::create('training_schedules_temp', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->date('start_date');
                $table->date('end_date');
                $table->string('location');
                $table->string('type', 50);
                $table->decimal('price', 10, 2);
                $table->integer('max_participants')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            DB::statement('INSERT INTO training_schedules_temp SELECT id, name, start_date, end_date, location, type, price, max_participants, is_active, created_at, updated_at FROM training_schedules');
            Schema::drop('training_schedules');
            Schema::rename('training_schedules_temp', 'training_schedules');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE training_schedules MODIFY COLUMN type ENUM('kemnaker', 'bnsp', 'pop') NOT NULL");
        }
    }
};
