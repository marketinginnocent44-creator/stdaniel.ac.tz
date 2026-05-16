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
        Schema::table('invoice_requests', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->after('id');
            $table->timestamp('paid_at')->nullable()->after('processed_at');
            $table->string('payment_method')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('invoice_requests', function (Blueprint $table) {
            $table->dropColumn(['invoice_number', 'paid_at', 'payment_method']);
        });
    }
};
