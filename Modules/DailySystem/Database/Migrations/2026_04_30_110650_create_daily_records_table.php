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
        Schema::create('daily_records', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->date('date');
    $table->integer('day_number');
    $table->enum('mode', ['hifz', 'revision']);
    $table->boolean('task_1_done')->default(false);
    $table->boolean('task_2_done')->default(false);
    $table->boolean('task_3_done')->default(false);
    $table->boolean('task_4_done')->default(false);
    $table->foreignId('status_id')->constrained('statuses');
    $table->text('notes')->nullable();
    $table->timestamps();
    $table->unique(['student_id', 'date']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_records');
    }
};
