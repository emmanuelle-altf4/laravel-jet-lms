<?php
// database/migrations/[timestamp]_rename_student_id_in_course_student.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_student', function (Blueprint $table) {
            // Drop the existing foreign key constraint first
            $table->dropForeign(['student_id']);
            
            // Rename the column
            $table->renameColumn('student_id', 'user_id');
            
            // Re-add the foreign key constraint with the new column name
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('course_student', function (Blueprint $table) {
            // Drop the new foreign key constraint
            $table->dropForeign(['user_id']);
            
            // Rename back to student_id
            $table->renameColumn('user_id', 'student_id');
            
            // Re-add the original foreign key constraint
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};