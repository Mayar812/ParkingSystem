<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_spaces', function (Blueprint $table) {
            $table->id('space_id');
            $table->string('space_number', 10)->unique();
            $table->foreignId('lot_id')->constrained('parking_lots', 'lot_id')->restrictOnDelete();
            $table->boolean('is_unavailable')->default(false);
            $table->foreignId('managed_by')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_spaces');
    }
};