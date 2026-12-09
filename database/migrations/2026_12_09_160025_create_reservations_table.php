<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id('reservation_id');
            $table->foreignId('student_id')->constrained('users', 'user_id')->restrictOnDelete();
            $table->foreignId('space_id')->constrained('parking_spaces', 'space_id')->restrictOnDelete();
            $table->date('reservation_date');
            $table->dateTime('reserved_at');
            $table->dateTime('check_in_deadline')->storedAs('reserved_at + INTERVAL 15 MINUTE');
            $table->dateTime('checked_in_at')->nullable();
            $table->dateTime('checked_out_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->enum('status', ['Confirmed', 'Checked In', 'Completed', 'Cancelled', 'Expired'])
                  ->default('Confirmed');

            // One active reservation per space (FR-06) and per student (FR-18)
            $table->unsignedBigInteger('active_space')->nullable()
                  ->storedAs("IF(status IN ('Confirmed','Checked In'), space_id, NULL)")->unique();
            $table->unsignedBigInteger('active_student')->nullable()
                  ->storedAs("IF(status IN ('Confirmed','Checked In'), student_id, NULL)")->unique();

            $table->index(['reservation_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};