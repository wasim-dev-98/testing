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
        Schema::create('plan_days', function (Blueprint $table) {
    $table->id();
    $table->foreignId('study_plan_id')->constrained()->cascadeOnDelete();
    $table->integer('day_number');
    $table->date('date');
    $table->string('hifz_task')->nullable();
    $table->string('new_revision_task')->nullable();
    $table->string('near_revision_task')->nullable();
    $table->string('far_revision_task')->nullable();
    $table->timestamps();
    $table->unique(['study_plan_id', 'day_number']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_days');
    }
};
