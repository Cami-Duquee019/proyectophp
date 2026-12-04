<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table): void {
            $table->timestamp('reminder_sent_at')->nullable();
            $table->index(['estado', 'reminder_sent_at', 'inicio'], 'citas_reminder_scan_index');
        });
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table): void {
            $table->dropIndex('citas_reminder_scan_index');
            $table->dropColumn('reminder_sent_at');
        });
    }
};
