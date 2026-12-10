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
                                'mistnosti' => ['1C', '101', '129','149','150','151','Info','Šatna'],
                            ],
                            [
                                'Nazev' => '2. patro', 'Typ' => 'patro',
                                'mistnosti' => ['201', '202', '203', '204','205','207','208','209','216','217'],
                            ],
                        ],
                    ],
                    [
                        'Nazev' => 'Hlavní budova', 'Typ' => 'cast',
                        'deti' => [
                            [
                                'Nazev' => '1. patro', 'Typ' => 'patro',
                                'mistnosti' => ['113','114','Vestibul','Šatna','Ředitelna','Sekretariát','Sborovna'],
                            ],
                            [
                                'Nazev' => '2. patro', 'Typ' => 'patro',
                                'mistnosti' => ['1E','2A','2B','243','248','254','255','Spisovna'],
                            ],
                            [
                                'Nazev' => '3. patro', 'Typ' => 'patro',
<<<<<<< HEAD
                                'mistnosti' => ['2C','2D','2E','358','362','365','367','Spisovna'],
=======
                                'mistnosti' => ['2C','2D','2E','358','362','364','367','Spisovna'],
>>>>>>> ef5174c8880afb6de5b5df73c835e8753c4f18c7
                            ],
                        ],
                    ],
                    [
                        'Nazev' => 'Pavilon', 'Typ' => 'cast',
                        'deti' => [
                            [
                                'Nazev' => '1. patro', 'Typ' => 'patro',
                                'mistnosti' => ['1A','1B','1C','1D','125', '126', '128', 'Tělocvična'],
                            ],
                            [
                                'Nazev' => '2. patro', 'Typ' => 'patro',
                                'mistnosti' => ['3A', '3B', '3C', '3D', '3E', '231','234'],
                            ],
                            [
                                'Nazev' => '3. patro', 'Typ' => 'patro',
                                'mistnosti' => ['4A', '4B', '4C', '4D', '344', '339'],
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
                        'mistnosti' => ['204', '205', '207', '208', '209','211','212','Tělocvična','Aula'],
                    ],
                    [
                        'Nazev' => '3. patro', 'Typ' => 'patro',
                        'mistnosti' => ['304', '305', '306','308', '309', '310'],
                    ],
                    [
                        'Nazev' => '4. patro', 'Typ' => 'patro',
                        'mistnosti' => ['404', '405', '406','408', '409', '410','411'],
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