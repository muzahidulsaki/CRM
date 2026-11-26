<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // ENUM কলামে Quarterly এর জায়গায় Initial করা হলো
            $table->enum('recurring_frequency', ['Monthly', 'Initial', 'Yearly'])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->enum('recurring_frequency', ['Monthly', 'Quarterly', 'Yearly'])->nullable()->change();
        });
    }
};
