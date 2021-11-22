<?php


namespace Database\Seeders;

use App\Other\Csv;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CharactersUpMagTableSeeder extends Seeder
{
    use Csv;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $file = base_path().'/database/seeders/csvs/Characters_Up_Mag.csv';

        $data = $this->getcsv($file);

        foreach ($data as $row) {
            DB::table('characters_up_mag')->insert([
                'character_name' => $row[0],
                'vitality' => $row[1],
                'energy' => $row[2],
                'resistance' => $row[3],
                'charm' => $row[4],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
