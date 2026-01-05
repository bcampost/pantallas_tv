<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            if (!Schema::hasColumn('branches', 'first_seen_at')) {
                $table->timestamp('first_seen_at')->nullable();
            }

            if (!Schema::hasColumn('branches', 'last_online_started_at')) {
                $table->timestamp('last_online_started_at')->nullable();
            }

            if (!Schema::hasColumn('branches', 'last_offline_at')) {
                $table->timestamp('last_offline_at')->nullable();
            }

            if (!Schema::hasColumn('branches', 'total_online_seconds')) {
                $table->unsignedBigInteger('total_online_seconds')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            foreach (['first_seen_at','last_online_started_at','last_offline_at','total_online_seconds'] as $col) {
                if (Schema::hasColumn('branches', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
