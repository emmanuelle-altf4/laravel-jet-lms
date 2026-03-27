<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('announcements')) {
            Schema::create('announcements', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('content');
                $table->foreignId('author_id')->constrained('users');
                $table->enum('target_audience', ['all', 'students', 'teachers', 'specific_course'])->default('all');
                $table->foreignId('course_id')->nullable()->constrained()->onDelete('cascade');
                $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
                $table->json('attachments')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('announcements');
    }
};