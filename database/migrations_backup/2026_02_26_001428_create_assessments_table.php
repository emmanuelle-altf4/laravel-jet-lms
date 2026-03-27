<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('assessments')) {
            Schema::create('assessments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained()->onDelete('cascade');
                $table->string('title');
                $table->text('description')->nullable();
                $table->enum('type', ['quiz', 'assignment', 'midterm', 'final', 'project']);
                $table->integer('total_marks');
                $table->integer('passing_marks');
                $table->integer('weight')->default(0);
                $table->dateTime('start_date');
                $table->dateTime('end_date');
                $table->integer('duration_minutes')->nullable();
                $table->text('instructions')->nullable();
                $table->enum('status', ['draft', 'published', 'ongoing', 'completed', 'graded'])->default('draft');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('assessments');
    }
};