<?php

namespace Database\Seeders;

use App\Models\ProductionType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;

class ProductionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $laboratories = [
            [
                'name' => 'Artigos em Revistas',
                'slug' => Str::slug('Artigos em Revistas')
            ],
            [
                'name' => 'Artigos em Conferências',
                'slug' => Str::slug('Artigos em Conferências')
            ],
            [
                'name' => 'Teses de Doutorado',
                'slug' => Str::slug('Teses de Doutorado')
            ],
            [
                'name' => 'Dissertações de Mestrado',
                'slug' => Str::slug('Dissertações de Mestrado')
            ],
            [
                'name' => 'Trabalhos de Conclusão',
                'slug' => Str::slug('Trabalhos de Conclusão')
            ],
            [
                'name' => 'Registros de Softwares',
                'slug' => Str::slug('Registros de Softwares')
            ],
            [
                'name' => 'Patentes',
                'slug' => Str::slug('Patentes')
            ]

        ];

        foreach ($laboratories as $content) {
            ProductionType::updateOrCreate(
                ['slug' => $content['slug']],
                [
                    'name' => $content['name'],
                ]
            );
        }
    }
}
