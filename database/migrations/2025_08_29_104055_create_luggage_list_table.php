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
    Schema::create('luggage_list', function (Blueprint $table) {
        $table->id();
        $table->string('bag_type');
        $table->string('size');
        $table->decimal('price', 8, 2);
        $table->string('color');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('luggage_list');
    }
};
