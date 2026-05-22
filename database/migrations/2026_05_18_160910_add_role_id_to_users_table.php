<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            DB::table('roles')->insert([
                ['name' => 'user', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'seller', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'admin', 'created_at' => now(), 'updated_at' => now()],
            ]);
            $table->foreignId('role_id')->default(1)->constrained()->onDelete('cascade');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id', 'phone', 'address']);
        });
    }
};