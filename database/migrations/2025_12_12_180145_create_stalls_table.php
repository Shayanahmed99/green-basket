<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stalls', function (Blueprint $table) {
            $table->id('stall_id');
            $table->foreignId('seller_id')
                  ->constrained('users', 'user_id')
                  ->onDelete('cascade');
            $table->string('stall_name', 100);
            $table->string('owner_name', 100);
            $table->text('image_path')->nullable();
            $table->text('description');
            $table->string('location', 100);
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stalls');
    }
};
