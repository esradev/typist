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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_module_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('instructions')->nullable();
            $table->longText('content');
            $table->unsignedSmallInteger('duration_seconds')->default(120);
            $table->decimal('passing_accuracy', 5, 2)->default(90);
            $table->decimal('passing_wpm', 7, 2)->default(0);
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('is_free')->default(false)->index();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();

            $table->unique(['course_module_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
