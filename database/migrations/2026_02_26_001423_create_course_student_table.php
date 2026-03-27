<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('course_student')) {
            Schema::create('course_student', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained()->onDelete('cascade');
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->enum('status', ['enrolled', 'completed', 'dropped'])->default('enrolled');
                $table->timestamp('enrolled_at');
                $table->decimal('grade', 5, 2)->nullable();
                $table->timestamps();
                $table->unique(['course_id', 'student_id']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('course_student');
    }
};