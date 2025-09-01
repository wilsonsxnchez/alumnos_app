<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('password');
            $table->string('professional_url')->nullable()->after('phone');
            $table->string('photo_path')->nullable()->after('professional_url');
            $table->boolean('is_admin')->default(false)->after('photo_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'professional_url', 'photo_path', 'is_admin']);
        });
    }
};