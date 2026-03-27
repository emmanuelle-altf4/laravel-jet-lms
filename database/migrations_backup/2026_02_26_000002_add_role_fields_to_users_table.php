<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Only run if the users table exists
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                // Add columns only if they don't exist
                if (!Schema::hasColumn('users', 'role')) {
                    $table->string('role')->default('student')->after('email');
                }
                if (!Schema::hasColumn('users', 'is_active')) {
                    $table->boolean('is_active')->default(false)->after('role');
                }
                if (!Schema::hasColumn('users', 'approved_at')) {
                    $table->timestamp('approved_at')->nullable()->after('is_active');
                }
                if (!Schema::hasColumn('users', 'student_id')) {
                    $table->string('student_id')->nullable()->unique()->after('approved_at');
                }
                if (!Schema::hasColumn('users', 'phone')) {
                    $table->string('phone')->nullable()->after('student_id');
                }
                if (!Schema::hasColumn('users', 'address')) {
                    $table->text('address')->nullable()->after('phone');
                }
                if (!Schema::hasColumn('users', 'date_of_birth')) {
                    $table->date('date_of_birth')->nullable()->after('address');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $columns = ['role', 'is_active', 'approved_at', 'student_id', 'phone', 'address', 'date_of_birth'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('users', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};