<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->foreignId('category_id')->constrained();
            $table->string('name');
            $table->string('brand')->nullable(); 
            $table->string('model')->nullable();
            $table->integer('year')->nullable(); 
            $table->string('size')->nullable(); 
            $table->text('description');
            $table->string('condition'); 
            $table->decimal('price', 10, 2);
            $table->string('status')->default('pending'); 
            $table->integer('views')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};