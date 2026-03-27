<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('module_contents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('module_id');
            $table->string('title');
            $table->enum('type', ['video', 'pdf', 'text', 'quiz', 'assignment', 'link']);
            $table->text('content')->nullable(); // For text content
            $table->string('file_path')->nullable(); // For file uploads
            $table->string('url')->nullable(); // For external links
            $table->integer('order')->default(0);
            $table->integer('duration_minutes')->nullable(); // For videos/quizzes
            $table->boolean('is_free')->default(false); // For preview
            $table->timestamps();
            
            $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');
            
            // Index for ordering
            $table->index(['module_id', 'order']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('module_contents');
    }
};