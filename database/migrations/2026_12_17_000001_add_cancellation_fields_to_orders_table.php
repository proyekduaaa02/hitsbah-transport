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
            DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE pembayaran MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE services_booking MODIFY COLUMN status_pemasangan VARCHAR(50) NOT NULL DEFAULT 'menunggu'");
        }

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable()->after('rejection_reason');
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
    }
};
