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
        Schema::create('projects', function (Blueprint $table) {

            $table->id();

            // Project Owner
            $table->foreignId('owner_id')
                ->nullable()
                ->constrained('users');

            // Project Information
            $table->string('name');
            $table->text('description')->nullable();

            // Project Dates
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            // Project Status
            $table->string('status', 30)->default('active');

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('status', 'projects_status_index');
            $table->index('owner_id', 'projects_owner_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
