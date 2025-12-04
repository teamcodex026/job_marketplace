<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up(): void
{
    Schema::table('jobs', function (Blueprint $table) {
        $table->boolean('isFeatured')->default(0);
    });
}

public function down(): void
{
    Schema::table('jobs', function (Blueprint $table) {
        $table->dropColumn('isFeatured');
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */

};
