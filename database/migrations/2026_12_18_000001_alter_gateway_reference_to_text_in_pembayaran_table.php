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
            $indexes = DB::select("SHOW INDEX FROM pembayaran WHERE Key_name = 'pembayaran_gateway_reference_index'");
            if ($indexes !== []) {
                Schema::table('pembayaran', function (Blueprint $table) {
                    $table->dropIndex('pembayaran_gateway_reference_index');
                });
            }
        }

        Schema::table('pembayaran', function (Blueprint $table) {
            if (Schema::hasColumn('pembayaran', 'payment_url')) {
                $table->text('payment_url')->nullable()->change();
            }
            if (Schema::hasColumn('pembayaran', 'gateway_reference')) {
                $table->text('gateway_reference')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            if (Schema::hasColumn('pembayaran', 'payment_url')) {
                $table->string('payment_url', 500)->nullable()->change();
            }
            if (Schema::hasColumn('pembayaran', 'gateway_reference')) {
                $table->string('gateway_reference', 255)->nullable()->change();
            }
        });
    }
};
