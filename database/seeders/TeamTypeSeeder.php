<?php

namespace Database\Seeders;

use App\Models\TeamType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;

class TeamTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teamTypes = [
            [
                'name' => 'Professores',
                'slug' => Str::slug('Professores')
            ],
            [
                'name' => 'Técnicos Administrativos',
                'slug' => Str::slug('Técnicos Administrativos')
            ],
            [
                'name' => 'Pesquisadores de Pós-doutorado',
                'slug' => Str::slug('Pesquisadores de Pós-doutorado')
            ],
            [
                'name' => 'Pesquisadores de Doutorado',
                'slug' => Str::slug('Pesquisadores de Doutorado')
            ],
            [
                'name' => 'Pesquisadores de Mestrado',
                'slug' => Str::slug('Pesquisadores de Mestrado')
            ],
            [
                'name' => 'Pesquisadores de Graduação',
                'slug' => Str::slug('Pesquisadores de Graduação')
            ],
            [
                'name' => 'Egressos',
                'slug' => Str::slug('Egressos')
            ],
        ];

        foreach ($teamTypes as $type) {
            TeamType::updateOrCreate(
                ['slug' => $type['slug']],
                [
                    'name' => $type['name'],
                ]
            );
        }
    }

}
