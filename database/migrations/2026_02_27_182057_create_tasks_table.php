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
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['to_do', 'in_progress', 'completed'])->default('to_do');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->integer('project_id')->constraint('projects')->onDelete('cascade');
            $table->integer('assigned_to')->constraint('users')->nullable();
            $table->integer('created_by')->constraint('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
