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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
    
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->foreignId('user_id')
                ->constrained('app_users');
    
            $table->string('customer_name')->nullable();
    
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
    
            $table->string('payment_method', 30);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('change_amount', 15, 2)->default(0);
            $table->decimal('remaining_amount', 15, 2)->default(0);
    
            $table->date('due_date')->nullable();
    
            $table->enum('payment_status', [
                'paid',
                'partial',
                'unpaid'
            ])->default('unpaid');
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
