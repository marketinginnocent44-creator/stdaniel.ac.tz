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
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['regular', 'supplementary', 'special', 'internal'])->default('regular');
            $table->string('academic_year');
            $table->tinyInteger('semester');
            $table->enum('status', ['draft', 'published', 'ongoing', 'completed', 'cancelled'])->default('draft');
            $table->timestamps();
        });

        Schema::create('exam_venues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('capacity');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('exam_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('course_subjects')->onDelete('cascade');
            $table->date('exam_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->foreignId('venue_id')->constrained('exam_venues')->onDelete('cascade');
            $table->foreignId('invigilator_id')->constrained('staff')->onDelete('cascade');
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'postponed', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });

        Schema::create('exam_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_schedule_id')->constrained()->onDelete('cascade');
            $table->foreignId('registration_id')->constrained('registrations')->onDelete('cascade');
            $table->decimal('marks', 5, 2)->nullable();
            $table->string('grade', 2)->nullable();
            $table->decimal('points', 3, 2)->nullable();
            $table->enum('status', ['pending', 'submitted', 'approved', 'rejected', 'locked'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('staff')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('exam_misconducts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_schedule_id')->constrained()->onDelete('cascade');
            $table->foreignId('registration_id')->constrained('registrations')->onDelete('cascade');
            $table->string('incident_type');
            $table->text('description');
            $table->string('supporting_documents')->nullable();
            $table->text('decision')->nullable();
            $table->enum('status', ['reported', 'under_investigation', 'resolved', 'dismissed'])->default('reported');
            $table->foreignId('reported_by')->constrained('staff')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_misconducts');
        Schema::dropIfExists('exam_marks');
        Schema::dropIfExists('exam_schedules');
        Schema::dropIfExists('exam_venues');
        Schema::dropIfExists('exams');
    }
};
