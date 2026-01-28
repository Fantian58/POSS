<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action'); // soft_delete, restore, force_delete
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->foreignId('performed_by')->constrained('users')->cascadeOnDelete();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['model_type', 'model_id']);
            $table->index(['action', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};

