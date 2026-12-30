<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_completions', function (Blueprint $table): void {
            if (! Schema::hasColumn('activity_completions', 'hasil_aktual')) {
                $table->text('hasil_aktual')->nullable()->after('summary');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('activity_completions', 'hasil_aktual')) {
            Schema::table('activity_completions', fn (Blueprint $table) => $table->dropColumn('hasil_aktual'));
        }
    }
};