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
        Schema::table('client_payments', function (Blueprint $table) {
            $table->string('payment_method', 100)->default('Bank Transfer')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_payments', function (Blueprint $table) {
            $table->enum('payment_method', [
                'Cash',
                'Bank Transfer',
                'bKash',
                'Nagad',
                'Rocket',
                'Card',
                'Cheque',
                'Other'
            ])->default('Bank Transfer')->change();
        });
    }
};
