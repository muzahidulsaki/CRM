<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_editors', function (Blueprint $table) {
            $table->string('bank_name')->nullable();        // Bank Name (e.g. EBL, City Bank)
            $table->string('bank_branch')->nullable();      // Branch Name
            $table->string('account_holder')->nullable();   // Account Name
            $table->string('account_number')->nullable();   // Bank Account Number
            $table->string('routing_number')->nullable();   // Routing Number (Optional)
            $table->string('bkash_no')->nullable();         // bKash Number
            $table->string('nagad_no')->nullable();         // Nagad Number
            $table->string('rocket_no')->nullable();        // Rocket Number
        });
    }

    public function down(): void
    {
        Schema::table('video_editors', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name', 'bank_branch', 'account_holder',
                'account_number', 'routing_number', 'bkash_no',
                'nagad_no', 'rocket_no'
            ]);
        });
    }
};
