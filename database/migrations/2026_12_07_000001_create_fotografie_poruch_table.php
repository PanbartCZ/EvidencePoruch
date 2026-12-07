<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('fotografie_poruch', function (Blueprint $table) {
            $table->id('IDFotografie');
            $table->foreignId('IDPorucha')->constrained('poruchy', 'IDPorucha')->onDelete('cascade');
            $table->string('Cesta');
            $table->timestamps();
        });

        // Přenos dosavadních fotografií (jedna fotka v poruchy.Fotografie) do nové tabulky
        DB::table('poruchy')
            ->whereNotNull('Fotografie')
            ->orderBy('IDPorucha')
            ->get(['IDPorucha', 'Fotografie'])
            ->each(function ($porucha) {
                DB::table('fotografie_poruch')->insert([
                    'IDPorucha'  => $porucha->IDPorucha,
                    'Cesta'      => $porucha->Fotografie,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        Schema::table('poruchy', function (Blueprint $table) {
            $table->dropColumn('Fotografie');
        });
    }

    public function down(): void {
        Schema::table('poruchy', function (Blueprint $table) {
            $table->string('Fotografie')->nullable()->after('Popis');
        });

        // Zpět se vrací jen první fotografie každé poruchy
        DB::table('fotografie_poruch')
            ->orderBy('IDFotografie')
            ->get()
            ->unique('IDPorucha')
            ->each(function ($foto) {
                DB::table('poruchy')
                    ->where('IDPorucha', $foto->IDPorucha)
                    ->update(['Fotografie' => $foto->Cesta]);
            });

        Schema::dropIfExists('fotografie_poruch');
    }
};
