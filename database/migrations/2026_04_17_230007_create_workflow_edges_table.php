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
        Schema::create('workflow_edges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('workflow_version_id')->constrained()->onDelete('cascade');
            $table->uuid('source_step_id');
            $table->uuid('target_step_id');
            $table->string('condition_value')->nullable();
            $table->timestamps();

            $table->foreign('source_step_id')->references('id')->on('workflow_steps');
            $table->foreign('target_step_id')->references('id')->on('workflow_steps');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_edges');
    }
};
