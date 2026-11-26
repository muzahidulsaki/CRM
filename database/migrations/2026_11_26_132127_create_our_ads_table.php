<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('our_ads', function (Blueprint $table) {
            $table->id();
            $table->string('ad_no')->unique(); // যেমন: OADS-2026-0001
            $table->date('ad_date');           // Date
            $table->string('category');        // Category (Dropdown)
            $table->string('country');         // Country Name / Dropdown
            $table->decimal('previous_dollar', 12, 2)->default(0); // Previous Dollar
            $table->decimal('running_dollar', 12, 2)->default(0);  // Running Dollar
            $table->decimal('total_dollar_cost', 12, 2)->default(0); // Total $ Cost (Auto: Running - Previous)
            $table->integer('previous_engage_q')->default(0); // Previous Engage Q
            $table->integer('running_engage_q')->default(0);  // Running Engage Q
            $table->integer('engage_qty')->default(0);        // engage_qty (Auto: Running - Previous)
            $table->decimal('cost_amount', 12, 2)->default(0); // cost_amount (Auto: total_dollar_cost * 135)
            $table->decimal('cost_per_engage', 12, 4)->default(0); // cost_per_engage (Auto: cost_amount / engage_qty)
            $table->foreignId('created_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('our_ads');
    }
};
