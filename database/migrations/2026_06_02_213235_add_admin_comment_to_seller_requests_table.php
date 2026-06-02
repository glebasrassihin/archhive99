<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('seller_requests', 'admin_comment')) {
            Schema::table('seller_requests', function (Blueprint $table) {
                $table->text('admin_comment')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('seller_requests', 'admin_comment')) {
            Schema::table('seller_requests', function (Blueprint $table) {
                $table->dropColumn('admin_comment');
            });
        }
    }
};