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
        Schema::table('login_tokens', function (Blueprint $table) {
            $table->string('type', 20)->default('magic_link')->after('token');
            $table->index(['user_id', 'type', 'used_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('login_type', function (Blueprint $table) {
            //
        });
    }
};
