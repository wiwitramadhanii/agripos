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
        Schema::create('app_users', function (Blueprint $table) {
            $table->id();

            // Identitas karyawan
            $table->string('employee_id', 30)
                  ->nullable()
                  ->unique();

            $table->string('name', 150)->nullable();

            // Username khusus owner
            $table->string('username', 50)
                  ->nullable()
                  ->unique();

            $table->string('password');

            // Hak akses
            $table->enum('role', [
                'owner',
                'admin',
                'kasir'
            ]);

            // Relasi cabang
            $table->foreignId('branch_id')
                  ->nullable()
                  ->constrained('branches')
                  ->nullOnDelete();

            $table->boolean('is_active')->default(true);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_users');
    }
};
