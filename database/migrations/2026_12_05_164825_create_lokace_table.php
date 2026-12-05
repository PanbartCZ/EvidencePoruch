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
    Schema::create('lokace', function (Blueprint $table) {
        $table->id('IDLokace');
        $table->foreignId('IDRodic')->nullable()
              ->constrained('lokace', 'IDLokace')->restrictOnDelete();
        $table->string('Nazev');
        $table->string('Typ'); // budova, cast, patro, mistnost
        $table->unsignedSmallInteger('Poradi')->default(0);
        $table->boolean('Aktivni')->default(true);
        $table->timestamps();
    });
}

public function down(): void {
    Schema::dropIfExists('lokace');
}
};
