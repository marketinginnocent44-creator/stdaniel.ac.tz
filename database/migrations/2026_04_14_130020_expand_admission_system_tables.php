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
        Schema::table('registrations', function (Blueprint $table) {
            $table->integer('qualification_score')->nullable()->after('status');
            $table->string('student_id')->unique()->nullable()->after('qualification_score');
            $table->string('enrollment_status')->default('none')->after('student_id'); // none, enrolled, completed
            $table->timestamp('enrolled_at')->nullable()->after('enrollment_status');
            $table->text('internal_notes')->nullable()->after('enrolled_at');
        });

        Schema::create('registration_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            $table->string('document_type'); // birth_certificate, academic_transcript, etc.
            $table->string('file_path');
            $table->string('status')->default('pending'); // pending, verified, rejected
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('admission_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            $table->string('sender_type'); // staff, student
            $table->unsignedBigInteger('sender_id');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_messages');
        Schema::dropIfExists('registration_documents');
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'qualification_score', 
                'student_id', 
                'enrollment_status', 
                'enrolled_at', 
                'internal_notes'
            ]);
        });
    }
};
