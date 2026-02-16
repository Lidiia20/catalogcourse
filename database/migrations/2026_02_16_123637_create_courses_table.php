<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('topic_id');
            $table->unsignedBigInteger('language_id');
            $table->unsignedBigInteger('created_by_id');
            $table->string('title');
            $table->text('description');
            $table->string('short_description');
            $table->decimal('price', 18, 2);
            $table->decimal('discount_rate', 5, 2)->default(0);
            $table->string('thumbnail_url');
            $table->enum('level', ['ALL LEVEL', 'BEGINNER', 'INTERMEDIATE', 'ADVANCE']);
            $table->timestamps();

            $table->foreign('topic_id')->references('id')->on('topics')->onDelete('cascade');
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade');
            $table->foreign('created_by_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};