<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->string('user_id', 16)->primary();
            $table->string('user_nama', 50);
            $table->string('user_alamat', 50);
            $table->string('user_username', 50)->unique();
            $table->string('user_email', 50)->unique();
            $table->char('user_notlp', 13);
            $table->string('user_password', 255);
            $table->enum('user_level', ['admin', 'siswa'])->default('siswa');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
