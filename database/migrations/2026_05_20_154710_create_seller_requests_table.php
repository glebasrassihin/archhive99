<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('full_name'); 
            $table->string('phone');
            $table->string('passport_number')->nullable();
            $table->string('instagram')->nullable(); 
            $table->string('telegram')->nullable(); 
            $table->text('experience')->nullable(); 
            $table->text('reason')->nullable(); 
            $table->string('status')->default('pending'); 
            $table->text('admin_comment')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_requests');
    }
};