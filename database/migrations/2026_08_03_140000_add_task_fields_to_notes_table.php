<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->string('status')->default('pending')->after('content')->index();
            $table->unsignedTinyInteger('progress')->default(0)->after('status');
            $table->string('priority')->default('medium')->after('progress')->index();
            $table->date('due_date')->nullable()->after('priority')->index();
            $table->timestamp('completed_at')->nullable()->after('due_date');
        });
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['assigned_to']);
            $table->dropColumn([
                'created_by', 'assigned_to', 'status', 'progress',
                'priority', 'due_date', 'completed_at',
            ]);
        });
    }
};
