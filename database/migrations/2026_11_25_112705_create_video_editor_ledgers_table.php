<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_editor_ledgers', function (Blueprint $table) {
            $table->id();
            $table->string('ledger_code', 30)->unique(); // e.g., VEL-2026-00001
            $table->foreignId('video_editor_id')->constrained('video_editors')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();

            // Month & Date Filtering (Current Month + Customize Date)
            $table->string('month_year', 7)->nullable()->index(); // e.g., '2026-11'
            $table->date('ledger_date')->nullable();

            // Rate & Status
            $table->decimal('per_second_rate', 10, 2)->default(0.00);
            $table->string('order_status')->nullable(); // Pending, Working, Complete, Delivery, Delay, Close etc.

            // Seconds Calculation
            $table->integer('pending_second')->default(0);     // Pending, Working, Reworking, Pused, Complete
            $table->integer('receivable_second')->default(0);  // Delivery, Delay, Close

            // Amounts Calculation (Excel Formulas: F*G, F*H etc.)
            $table->decimal('pending_amount', 14, 2)->default(0.00);    // pending_second * per_second_rate
            $table->decimal('receivable_amount', 14, 2)->default(0.00); // receivable_second * per_second_rate

            // Balance & Payouts
            $table->decimal('prev_balance', 14, 2)->default(0.00);
            $table->decimal('total_balance', 14, 2)->default(0.00);     // prev_balance + receivable_amount
            $table->decimal('pay_amount', 14, 2)->default(0.00);        // Payment given to editor
            $table->decimal('net_balance', 14, 2)->default(0.00);       // total_balance - pay_amount

            // Transaction History Details (Date, Method, Note)
            $table->date('transaction_date')->nullable();
            $table->string('payment_method')->nullable(); // Cash, Bank, bKash, Nagad, Rocket
            $table->text('notes')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_editor_ledgers');
    }
};
