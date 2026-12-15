<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            if (! Schema::hasColumn('pembayaran', 'external_id')) {
                $table->string('external_id', 100)->nullable()->index()->after('metode');
            }
            if (! Schema::hasColumn('pembayaran', 'payment_url')) {
                $table->string('payment_url', 500)->nullable()->after('external_id');
            }
            if (! Schema::hasColumn('pembayaran', 'gateway_reference')) {
                $table->string('gateway_reference', 120)->nullable()->index()->after('payment_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn(['external_id', 'payment_url', 'gateway_reference']);
        });
    }
};
