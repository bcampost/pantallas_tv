<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->unsignedInteger('playlist_version')->default(1);
            $table->timestamp('last_seen_at')->nullable();
            $table->string('last_seen_ip')->nullable();
            $table->text('last_user_agent')->nullable();
            $table->foreignId('last_video_id')->nullable()->constrained('videos')->nullOnDelete();
            $table->text('last_error')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropConstrainedForeignId('last_video_id');
            $table->dropColumn([
                'playlist_version',
                'last_seen_at',
                'last_seen_ip',
                'last_user_agent',
                'last_error',
            ]);
        });
    }
};
