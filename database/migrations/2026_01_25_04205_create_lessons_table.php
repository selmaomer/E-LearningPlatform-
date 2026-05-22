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
     $table->id();// bigint unsigned
    $table->foreignId('section_id')->constrained()->cascadeOnDelete();
     $table->foreignId('course_id')->nullable()->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->enum('type',['video','article','quiz']);
    $table->longText('content')->nullable();
    $table->string('video_url')->nullable();
    $table->integer('duration')->default(0);
    $table->boolean('is_preview')->default(false);
    $table->integer('order')->default(0);
    $table->timestamps();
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
