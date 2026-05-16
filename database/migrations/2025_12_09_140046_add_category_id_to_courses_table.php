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
        // Only add category_id if it doesn't exist
        if (!Schema::hasColumn('courses', 'category_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->foreignId('category_id')->nullable()->after('id')->constrained('categories')->onDelete('set null');
            });
        }
        
        // Rename old category to category_old for reference
        if (Schema::hasColumn('courses', 'category') && !Schema::hasColumn('courses', 'category_old')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->renameColumn('category', 'category_old');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->renameColumn('category_old', 'category');
        });
        
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'category_old']);
        });
    }
};
