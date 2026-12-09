<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_lots', function (Blueprint $table) {
            $table->id('lot_id');
            $table->string('lot_name', 30)->unique();
            $table->string('campus', 30);                       // North / South / Main Campus filter
            $table->string('description', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_lots');
    }
};