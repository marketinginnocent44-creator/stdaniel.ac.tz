<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('registrations', 'national_id')) {
                $table->string('national_id')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('registrations', 'religion')) {
                $table->string('religion')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('registrations', 'year_of_study')) {
                $table->tinyInteger('year_of_study')->default(1)->after('program');
            }
            if (!Schema::hasColumn('registrations', 'enrollment_status')) {
                $table->enum('enrollment_status', ['active', 'deferred', 'graduated'])->default('active')->after('year_of_study');
            }
            if (!Schema::hasColumn('registrations', 'profile_photo')) {
                $table->string('profile_photo')->nullable()->after('enrollment_status');
            }
            if (!Schema::hasColumn('registrations', 'admission_date')) {
                $table->timestamp('admission_date')->nullable()->after('enrollment_status');
            }
        });
    }

    public function down(): void
    {
        // No rollback needed - preserve data
    }
};