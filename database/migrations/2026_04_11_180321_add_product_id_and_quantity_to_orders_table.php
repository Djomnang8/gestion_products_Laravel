<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('orders', function (Blueprint $table) {
        if (!Schema::hasColumn('orders', 'user_id')) {
            $table->foreignId('user_id')->after('id')->constrained()->onDelete('cascade');
        }
        if (!Schema::hasColumn('orders', 'product_id')) {
            $table->foreignId('product_id')->after('user_id')->constrained()->onDelete('cascade');
        }
        if (!Schema::hasColumn('orders', 'quantity')) {
            $table->integer('quantity')->after('product_id');
        }
        if (!Schema::hasColumn('orders', 'vendor_id')) {
            $table->foreignId('vendor_id')->nullable()->after('status')->constrained('users')->onDelete('set null');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
