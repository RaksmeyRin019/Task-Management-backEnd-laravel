<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->nullable();

            $table->foreignId('created_by')
                ->nullable();

            $table->foreignId('assigned_to')
                ->nullable();

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('status', 30)->default('pending');
            $table->string('priority')->default('medium');

            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'status'], 'tasks_project_status_index');
            $table->index(['assigned_to', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
