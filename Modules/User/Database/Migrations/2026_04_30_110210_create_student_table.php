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
       Schema::create('students', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->enum('gender', ['male', 'female']);
    $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('circle_id')->constrained()->cascadeOnDelete();
    $table->date('start_date')->nullable();
    $table->date('expected_graduation_date')->nullable();
    $table->date('current_graduation_date')->nullable();
    $table->enum('status', ['active', 'completed'])->default('active');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student');
    }
};
