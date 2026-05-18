<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    protected bool $isSqlite;

    public function __construct()
    {
        $this->isSqlite = Schema::getConnection()->getDriverName() === 'sqlite';
    }

    public function up(): void
    {
        if ($this->isSqlite) {
            // Rebuild the table on SQLite since MODIFY COLUMN is not supported
            Schema::table('invoice_requests', function (Blueprint $table) {
                // Add new columns (works on all engines)
                if (!Schema::hasColumn('invoice_requests', 'type')) {
                    $table->string('type')->nullable()->after('invoice_number');
                }
                if (!Schema::hasColumn('invoice_requests', 'description')) {
                    $table->text('description')->nullable()->after('type');
                }
            });
        } else {
            // 1. Change 'status' enum to include 'approved' and 'paid'
            DB::statement("ALTER TABLE invoice_requests MODIFY COLUMN status ENUM('pending', 'approved', 'paid', 'processed', 'rejected') NOT NULL DEFAULT 'pending'");

            // 2. Make 'payment_type' nullable
            DB::statement("ALTER TABLE invoice_requests MODIFY COLUMN payment_type ENUM('first_installment', 'second_installment', 'full_payment', 'uniform', 'stationery', 'form_fee', 'admission_fee', 'other') NULL");

            // 3. Add missing columns for richer financial tracking
            Schema::table('invoice_requests', function (Blueprint $table) {
                if (!Schema::hasColumn('invoice_requests', 'type')) {
                    $table->string('type')->nullable()->after('invoice_number');
                }
                if (!Schema::hasColumn('invoice_requests', 'description')) {
                    $table->text('description')->nullable()->after('type');
                }
            });
        }
    }

    public function down(): void
    {
        if ($this->isSqlite) {
            Schema::table('invoice_requests', function (Blueprint $table) {
                $table->dropColumn(['type', 'description']);
            });
        } else {
            DB::statement("ALTER TABLE invoice_requests MODIFY COLUMN status ENUM('pending', 'processed', 'rejected') NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE invoice_requests MODIFY COLUMN payment_type ENUM('first_installment', 'second_installment', 'full_payment', 'uniform', 'stationery', 'form_fee', 'other') NOT NULL");

            Schema::table('invoice_requests', function (Blueprint $table) {
                $table->dropColumn(['type', 'description']);
            });
        }
    }
};
