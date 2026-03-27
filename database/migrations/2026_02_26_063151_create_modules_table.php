<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('course_id');
            $table->integer('order')->default(0); // For ordering modules within a course
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();
            
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            
            // Ensure unique order per course
            $table->unique(['course_id', 'order']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('modules');
    }
};