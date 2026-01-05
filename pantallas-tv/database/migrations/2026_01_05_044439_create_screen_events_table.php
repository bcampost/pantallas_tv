<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('screen_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('video_id')->nullable()->constrained('videos')->nullOnDelete();

            // playing / ended / error / alive / boot / etc
            $table->string('event_type', 50);

            // Mensaje corto o error
            $table->text('message')->nullable();

            // Extra data si luego quieres (json)
            $table->json('meta')->nullable();

            $table->timestamps();

            $table->index(['branch_id', 'created_at']);
            $table->index(['event_type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screen_events');
    }
};
