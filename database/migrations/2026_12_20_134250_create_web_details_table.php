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
        Schema::create('web_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('web_setting_id')->constrained('web_settings')->onDelete('cascade');
            $table->string('event_title')->nullable();
            $table->string('event_theme')->nullable();
            $table->string('event_date')->nullable();
            $table->string('event_date_description')->nullable();
            $table->string('event_location')->nullable();
            $table->string('event_location_description')->nullable();
            $table->string('event_secretariat')->nullable();
            $table->string('event_email')->nullable();
            $table->string('event_phone')->nullable();
            $table->string('event_whatsapp')->nullable();
            $table->string('event_instagram')->nullable();
            $table->string('event_mobile')->nullable();
            $table->dateTime('date_countdown')->nullable();
            $table->string('whatsapp_icon')->nullable();
            $table->string('instagram_icon')->nullable();
            $table->string('mobile_icon')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('web_details');
    }
};
