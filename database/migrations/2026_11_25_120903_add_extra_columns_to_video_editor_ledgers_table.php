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
        Schema::table('video_editor_ledgers', function (Blueprint $table) {
           
            $table->date('start_date')->nullable()->after('order_status');
            $table->date('complete_date')->nullable()->after('start_date');
            $table->string('project_name')->nullable()->after('complete_date');
            $table->string('client_whatsapp')->nullable()->after('project_name');
        });
    }

    public function down(): void
    {
        Schema::table('video_editor_ledgers', function (Blueprint $table) {
            $table->dropColumn([
                'order_status',
                'start_date',
                'complete_date',
                'project_name',
                'client_whatsapp'
            ]);
        });
    }
};
