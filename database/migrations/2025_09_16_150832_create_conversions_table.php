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
        Schema::create('conversions', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('source_format', 10);
            $table->string('target_format', 10);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->string('job_id')->nullable()->index();
            $table->string('download_url')->nullable();
            $table->string('converted_filename')->nullable();
            $table->integer('file_size')->nullable();
            $table->integer('converted_file_size')->nullable();
            $table->text('error_message')->nullable();
            $table->string('error_code')->nullable();
            $table->json('metadata')->nullable();
            $table->json('options')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            // Indexes for better query performance
            $table->index('status');
            $table->index('source_format');
            $table->index('target_format');
            $table->index(['source_format', 'target_format']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversions');
    }
};
