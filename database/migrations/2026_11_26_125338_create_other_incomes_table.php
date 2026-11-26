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
        Schema::create('other_incomes', function (Blueprint $table) {
            $table->id();
            $table->string('income_no')->unique(); // যেমন: OINC-2026-0001
            $table->string('category');            // আয়ের ক্যাটাগরি
            $table->string('title');               // বিবরণ বা টাইটেল
            $table->decimal('amount', 12, 2);      // টাকার পরিমাণ
            $table->date('income_date');           // তারিখ
            $table->string('payment_method');      // Cash, Bank, bKash ইত্যাদি
            $table->string('received_from')->nullable(); // কার কাছ থেকে পাওয়া গেল
            $table->foreignId('received_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_recurring')->default(false);
            $table->string('recurring_frequency')->nullable();
            $table->string('attachment_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('other_incomes');
    }
};
