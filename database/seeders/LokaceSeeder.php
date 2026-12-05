<?php

namespace Database\Seeders;

use App\Models\Lokace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LokaceSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('poruchy')->update(['IDLokace' => null]);
        DB::table('lokace')->truncate();
        Schema::enableForeignKeyConstraints();

        $strom = [
            [
                'Nazev' => 'OA', 'Typ' => 'budova',
                'deti' => [
                    [
                        'Nazev' => 'Školka', 'Typ' => 'cast',
                        'deti' => [
                            [
                                'Nazev' => '1. patro', 'Typ' => 'patro',
                                'mistnosti' => ['P129', 'P149', 'INFO'],
                            ],
                            [
                                'Nazev' => '2. patro', 'Typ' => 'patro',
                                'mistnosti' => ['P208', 'P209', 'P217', 'FF-P'],
                            ],
                        ],
                    ],
                    [
                        'Nazev' => 'Hlavní budova', 'Typ' => 'cast',
                        'deti' => [
                            [
                                'Nazev' => '1. patro', 'Typ' => 'patro',
                                'mistnosti' => ['Sborovna', 'Ředitelna', 'Sekretariát', 'Vestibul', 'Školní bufet', '113', '114'],
                            ],
                            [
                                'Nazev' => '2. patro', 'Typ' => 'patro',
                                'mistnosti' => ['243', '248', '254'],
                            ],
                            [
                                'Nazev' => '3. patro', 'Typ' => 'patro',
                                'mistnosti' => ['364', '367'],
                            ],
                        ],
                    ],
                    [
                        'Nazev' => 'Pavilon', 'Typ' => 'cast',
                        'deti' => [
                            [
                                'Nazev' => '1. patro', 'Typ' => 'patro',
                                'mistnosti' => ['125', '126', 'P128', 'Tělocvična'],
                            ],
                            [
                                'Nazev' => '2. patro', 'Typ' => 'patro',
                                'mistnosti' => ['3A-P', '3B-P', '3C-P', '3D-P', '3E-P', '231'],
                            ],
                            [
                                'Nazev' => '3. patro', 'Typ' => 'patro',
                                'mistnosti' => ['4A-P', '4B-P', '4C-P', '4D-P', 'P344', '339'],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'Nazev' => 'VOŠ', 'Typ' => 'budova',
                'deti' => [
                    [
                        'Nazev' => '1. patro', 'Typ' => 'patro',
                        'mistnosti' => ['Jídelna', 'Šatna'],
                    ],
                    [
                        'Nazev' => '2. patro', 'Typ' => 'patro',
                        'mistnosti' => ['204V', '205V', '207V', '208V', '209V', 'Aula', '211'],
                    ],
                    [
                        'Nazev' => '3. patro', 'Typ' => 'patro',
                        'mistnosti' => ['304V', '305V', '306V', '309V', '310V', '308', 'Ateliér'],
                    ],
                ],
            ],
        ];

        $this->vytvor($strom, null);
    }

    private function vytvor(array $polozky, ?int $idRodic): void
    {
        foreach ($polozky as $poradi => $polozka) {
            $lokace = Lokace::firstOrCreate(
                ['IDRodic' => $idRodic, 'Nazev' => $polozka['Nazev']],
                ['Typ' => $polozka['Typ'], 'Poradi' => $poradi, 'Aktivni' => true]
            );

            if (!empty($polozka['deti'])) {
                $this->vytvor($polozka['deti'], $lokace->IDLokace);
            }

            foreach ($polozka['mistnosti'] ?? [] as $i => $nazev) {
                Lokace::firstOrCreate(
                    ['IDRodic' => $lokace->IDLokace, 'Nazev' => $nazev],
                    ['Typ' => 'mistnost', 'Poradi' => $i, 'Aktivni' => true]
                );
            }
        }
    }
}