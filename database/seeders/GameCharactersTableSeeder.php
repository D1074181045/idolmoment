<?php


namespace Database\Seeders;

use App\Other\Csv;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameCharactersTableSeeder extends Seeder
{
    use Csv;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $file = base_path().'/database/seeders/csvs/Game_Characters.csv';

        $data = $this->getcsv($file);

        foreach ($data as $row) {
            DB::table('game_characters')->insert([
                'en_name' => $row[0],
                'tc_name' => $row[1],
                'img_file_name' => $row[2],
                'vitality' => $row[3],
                'energy' => $row[4],
                'resistance' => $row[5],
                'charm' => $row[6],
                'introduction' => $row[7],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
