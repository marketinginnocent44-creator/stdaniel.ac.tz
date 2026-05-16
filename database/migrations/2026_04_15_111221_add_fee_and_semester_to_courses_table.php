<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'fee')) {
                $table->decimal('fee', 12, 0)->nullable()->after('duration');
            }
            if (!Schema::hasColumn('courses', 'semesters')) {
                $table->tinyInteger('semesters')->default(1)->after('fee');
            }
            if (!Schema::hasColumn('courses', 'installment_1')) {
                $table->decimal('installment_1', 12, 0)->nullable()->after('semesters');
            }
            if (!Schema::hasColumn('courses', 'installment_2')) {
                $table->decimal('installment_2', 12, 0)->nullable()->after('installment_1');
            }
            if (!Schema::hasColumn('courses', 'uniform_fee')) {
                $table->decimal('uniform_fee', 12, 0)->default(30000)->after('installment_2');
            }
            if (!Schema::hasColumn('courses', 'stationery_fee')) {
                $table->decimal('stationery_fee', 12, 0)->default(20000)->after('uniform_fee');
            }
            if (!Schema::hasColumn('courses', 'form_fee')) {
                $table->decimal('form_fee', 12, 0)->default(10000)->after('stationery_fee');
            }
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['fee', 'semesters', 'installment_1', 'installment_2', 'uniform_fee', 'stationery_fee', 'form_fee']);
        });
    }
};