<?php


namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameCharactersTableSeeder extends Seeder
{
    function getcsv($filename, $delimiter, $in_title = false) {
        $arr = array();

        $file = file($filename);
        if (!$in_title) array_shift($file);

        foreach($file as $line) {
            $data = array_map('trim', explode($delimiter, $line));
            array_push($arr, $data);
        }

        return $arr;
    }

    function CsvInsert($filename = '', $delimiter = ',')
    {
        if (!file_exists($filename) || !is_readable($filename))
            return;

        // utf-8
        setlocale(LC_ALL, 'en_US.UTF-8');
        // big5
        setlocale(LC_ALL, 'zh_TW.BIG5');

        $data = $this->getcsv($filename, $delimiter);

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

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $file = base_path().'/database/seeders/csvs/Game_Characters.csv';

        $this->CsvInsert($file);
    }
}
