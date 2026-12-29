<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            // Menambahkan branch_id
            $table->foreignId('branch_id')
                ->nullable()
                ->after('id')
                ->constrained('branches')
                ->cascadeOnDelete();

            // Mengubah SKU menjadi unik per cabang
            $table->dropUnique(['sku']);

            $table->unique(
                ['branch_id', 'sku'],
                'products_branch_sku_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropUnique('products_branch_sku_unique');

            $table->dropForeign(['branch_id']);

            $table->dropColumn('branch_id');

            $table->unique('sku');
        });
    }
};
