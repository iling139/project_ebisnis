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
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('discount', 5, 2)->default(0)->after('margin'); // persentase diskon (0-100)
            $table->decimal('discount_amount', 15, 2)->default(0)->after('discount'); // jumlah diskon dalam rupiah
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['discount', 'discount_amount']);
        });
    }
};
