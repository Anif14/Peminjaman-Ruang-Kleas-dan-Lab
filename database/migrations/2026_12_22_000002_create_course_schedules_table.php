<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('course_code')->nullable();
            $table->string('course_name');
            $table->string('lecturer_name');
            $table->string('class_group');
            $table->unsignedTinyInteger('day_of_week')->index(); // 1=Senin .. 5=Jumat
            $table->time('start_time');
            $table->time('end_time');
            $table->string('semester_label')->nullable()->default('Ganjil 2026/2027');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_schedules');
    }
};
