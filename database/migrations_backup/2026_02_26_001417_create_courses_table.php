<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('courses')) {
            Schema::create('courses', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('name');
                $table->text('description')->nullable();
                $table->integer('credits');
                $table->foreignId('teacher_id')->constrained('users');
                $table->string('semester')->nullable();
                $table->string('academic_year')->nullable();
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->integer('max_students')->default(30);
                $table->json('schedule')->nullable();
                $table->string('room')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('courses');
    }
};