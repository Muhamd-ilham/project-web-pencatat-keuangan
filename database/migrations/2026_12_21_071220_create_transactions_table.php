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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('wallet_id')->constrained('wallets')->onDelete('cascade');
        $table->foreignId('to_wallet_id')->nullable()->constrained('wallets')->onDelete('cascade'); // Khusus jika type = transfer
        $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
        $table->enum('type', ['income', 'expense', 'transfer']);
        $table->decimal('amount', 15, 2);
        $table->date('transaction_date');
        $table->text('description')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
