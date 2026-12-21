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
        Schema::create('welcome_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('title')->nullable();
            $table->string('image')->nullable();
            $table->string('name2')->nullable();
            $table->string('title2')->nullable();
            $table->string('image2')->nullable();
            $table->string('name3')->nullable();
            $table->string('title3')->nullable();
            $table->string('image3')->nullable();
            $table->text('description')->nullable();
            $table->text('remark')->nullable();
            $table->integer('is_active')->nullable();
            $table->integer('no_urut')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('welcome_messages');
    }
};
