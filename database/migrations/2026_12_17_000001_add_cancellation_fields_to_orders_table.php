<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'diproses', 'diterima', 'ditolak', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE pembayaran MODIFY COLUMN status ENUM('pending', 'diverifikasi', 'ditolak', 'berhasil', 'dibatalkan') NOT NULL DEFAULT 'pending'");
        }

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'cancellation_reason')) {
                $table->string('cancellation_reason', 255)->nullable()->after('rejection_reason');
            }
            if (! Schema::hasColumn('orders', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('cancellation_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('orders', 'cancellation_reason')) {
                $columns[] = 'cancellation_reason';
            }
            if (Schema::hasColumn('orders', 'cancelled_at')) {
                $columns[] = 'cancelled_at';
            }
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'diproses', 'diterima', 'ditolak', 'selesai') NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE pembayaran MODIFY COLUMN status ENUM('pending', 'diverifikasi', 'ditolak', 'berhasil') NOT NULL DEFAULT 'pending'");
        }
    }
};
