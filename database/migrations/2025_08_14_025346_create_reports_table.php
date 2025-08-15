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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->string('teacher_name');
            $table->integer('semester');
            $table->foreign('school_id')->references('id')->on('school')->onDelete('cascade');
            $table->foreign('academic_year_id')->references('id')->on('academic_year')->onDelete('cascade');
            $table->decimal('average_score', 5, 2);
            $table->decimal('score_above_count', 5, 2);
            $table->string('link');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
