<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('poruchy', function (Blueprint $table) {
            $table->string('Fotografie')->nullable()->after('Popis');
        });
    }

    public function down(): void {
        Schema::table('poruchy', function (Blueprint $table) {
            $table->dropColumn('Fotografie');
        });
    }
};
