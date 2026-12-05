<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::table('poruchy', function (Blueprint $table) {
        $table->foreignId('IDLokace')->nullable()->after('Lokace')
              ->constrained('lokace', 'IDLokace')->nullOnDelete();
    });
}

public function down(): void {
   Schema::table('poruchy', function (Blueprint $table) {
    $table->string('Lokace_text', 255)->nullable()->after('IDLokace');
});
}
};
