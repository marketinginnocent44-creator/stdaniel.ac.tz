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
        // Add control numbers to invoice_requests (for student payment reference)
        Schema::table('invoice_requests', function (Blueprint $table) {
            $table->string('control_number_fee')->nullable()->after('invoice_number');
            $table->string('control_number_other')->nullable()->after('control_number_fee');
        });
        
        // Add academic year tracking to control_numbers
        Schema::table('control_numbers', function (Blueprint $table) {
            $table->string('academic_year')->nullable()->after('status');
            $table->unsignedBigInteger('student_id')->nullable()->after('academic_year');
            $table->index(['academic_year', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_requests', function (Blueprint $table) {
            $table->dropColumn(['control_number_fee', 'control_number_other']);
        });
        
        Schema::table('control_numbers', function (Blueprint $table) {
            $table->dropColumn(['academic_year', 'student_id']);
        });
    }
};