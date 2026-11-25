<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_editors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('whatsapp')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('editable_language')->nullable();
            $table->string('response_rating')->nullable();
            $table->string('quality_rating')->nullable();
            $table->string('experience')->nullable();
            $table->string('education')->nullable();
            $table->text('usable_software')->nullable();
            $table->text('computer_configuration')->nullable();
            $table->string('ip_facility')->nullable();
            $table->string('district')->nullable();
            $table->string('upazila')->nullable();
            $table->text('address')->nullable();

            // সিঙ্গেল রেট ফিল্ড (অ্যাডমিন যখন খুশি পরিবর্তন করতে পারবে)
            $table->decimal('rate', 10, 2)->default(0)->comment('Current active rate for video editor (per second or fixed)');

            $table->text('clients_comment')->nullable();
            $table->text('official_comment')->nullable();
            $table->string('nid_number')->nullable();
            $table->string('fathers_nid')->nullable();
            $table->string('mothers_nid')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('nid_path')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_editors');
    }
};
