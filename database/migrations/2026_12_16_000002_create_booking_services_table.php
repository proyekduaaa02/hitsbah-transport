<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('booking_services')) {
            Schema::create('booking_services', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_booking')->constrained('services_booking', 'id_services_booking')->cascadeOnDelete();
                $table->foreignId('id_service')->constrained('installation_services', 'id_services')->cascadeOnDelete();
                $table->decimal('price', 12, 2);
                $table->timestamps();
            });
        }

        Schema::table('services_booking', function (Blueprint $table) {
            $table->unsignedBigInteger('id_services')->nullable()->change();
        });

        $existing = DB::table('services_booking')->whereNotNull('id_services')->get();
        foreach ($existing as $row) {
            $exists = DB::table('booking_services')
                ->where('id_booking', $row->id_services_booking)
                ->where('id_service', $row->id_services)
                ->exists();
            if (! $exists) {
                DB::table('booking_services')->insert([
                    'id_booking' => $row->id_services_booking,
                    'id_service' => $row->id_services,
                    'price' => $row->harga,
                    'created_at' => $row->created_at ?? now(),
                    'updated_at' => $row->updated_at ?? now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_services');
    }
};
