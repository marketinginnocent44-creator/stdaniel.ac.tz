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
            $table->string('place_of_birth')->nullable()->after('date_of_birth');
            $table->string('religion')->nullable()->after('place_of_birth');
            $table->string('residential_area')->nullable()->after('religion');
            $table->string('sponsor')->nullable()->after('residential_area');
            $table->date('joining_date')->nullable()->after('sponsor');
            
            // Parent/Guardian details
            $table->string('parent_name')->nullable()->after('joining_date');
            $table->string('parent_residential_area')->nullable()->after('parent_name');
            $table->string('parent_phone')->nullable()->after('parent_residential_area');
            
            // Health details
            $table->boolean('health_persistence_matter')->default(false)->after('parent_phone');
            $table->text('health_explanation')->nullable()->after('health_persistence_matter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'place_of_birth', 'religion', 'residential_area', 'sponsor', 'joining_date',
                'parent_name', 'parent_residential_area', 'parent_phone',
                'health_persistence_matter', 'health_explanation'
            ]);
        });
    }
};
