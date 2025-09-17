<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Carbon\Carbon;

class LocationSeeder extends Seeder
{
    public function run()
    {
        $filePath = base_path('rotas.xls'); // raiz do projeto

        if (!file_exists($filePath)) {
            echo "Arquivo Excel não encontrado em $filePath\n";
            return;
        }

        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        foreach ($rows as $index => $row) {
            if ($index < 3) continue; // pula as 3 primeiras linhas

            try {
                Location::create([
                    'position_time' => Carbon::parse($row[1]),
                    'latitude'      => floatval(str_replace(',', '.', $row[2])),
                    'longitude'     => floatval(str_replace(',', '.', $row[3])),
                    'speed'         => floatval($row[4]),
                    'direction'     => intval($row[5]),
                    'battery'       => $row[6],
                    'track_way'     => $row[7],
                ]);
            } catch (\Throwable $e) {
                echo "Erro ao importar linha {$index}: " . $e->getMessage() . "\n";
            }
        }
    }
}
