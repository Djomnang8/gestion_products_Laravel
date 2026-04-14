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
    Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('product_id')->constrained()->onDelete('cascade'); // AJOUT
    $table->integer('quantity');                                         // AJOUT
    $table->decimal('total_amount', 10, 2);
    $table->enum('status', ['en_attente', 'accepte', 'payé'])->default('en_attente');
    $table->foreignId('vendor_id')->nullable()->constrained('users')->onDelete('set null');
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
