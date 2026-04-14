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
    Schema::table('journals', function (Blueprint $table) {
        if (!Schema::hasColumn('journals', 'model_type')) {
            $table->string('model_type')->nullable()->after('action');
        }
        if (!Schema::hasColumn('journals', 'details')) {
            $table->json('details')->nullable()->after('model_type');
        }
    });
}

public function down()
{
    Schema::table('journals', function (Blueprint $table) {
        $table->dropColumn(['model_type', 'details']);
    });
}

   
};
