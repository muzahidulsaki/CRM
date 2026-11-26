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
        Schema::table('expenses', function (Blueprint $table) {
            // ENUM থেকে পরিবর্তন করে VARCHAR(50) করা হলো
            $table->string('payment_method', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->enum('payment_method', ['Cash', 'Bank', 'bKash', 'Nagad', 'Rocket', 'Others'])->change();
        });
    }
};
