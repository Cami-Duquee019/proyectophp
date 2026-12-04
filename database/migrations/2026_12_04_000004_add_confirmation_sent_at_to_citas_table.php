<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table): void {
            $table->timestamp('confirmation_sent_at')->nullable();
        });

        DB::table('citas')
            ->where('estado', 'confirmada')
            ->update(['confirmation_sent_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table): void {
            $table->dropColumn('confirmation_sent_at');
        });
    }
};
