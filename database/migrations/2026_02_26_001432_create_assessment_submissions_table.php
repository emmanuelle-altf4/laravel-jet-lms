<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('assessment_submissions')) {
            Schema::create('assessment_submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('assessment_id')->constrained()->onDelete('cascade');
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->text('submission_text')->nullable();
                $table->string('file_path')->nullable();
                $table->integer('marks_obtained')->nullable();
                $table->text('feedback')->nullable();
                $table->enum('status', ['draft', 'submitted', 'late', 'graded'])->default('draft');
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('graded_at')->nullable();
                $table->timestamps();
                $table->unique(['assessment_id', 'student_id']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('assessment_submissions');
    }
};