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
    Schema::create('job_types', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->boolean('status')->default(1);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('job_types');
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */

};
