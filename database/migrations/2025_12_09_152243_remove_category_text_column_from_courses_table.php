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
        Schema::table('courses', function (Blueprint $table) {
            // Drop the old category and category_old text columns
            if (Schema::hasColumn('courses', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('courses', 'category_old')) {
                $table->dropColumn('category_old');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Restore category column if needed
            $table->string('category')->nullable();
        });
    }
};
