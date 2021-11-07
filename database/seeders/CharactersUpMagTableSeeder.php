<?php


namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CharactersUpMagTableSeeder extends Seeder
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

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $file = base_path().'/database/seeders/csvs/Characters_Up_Mag.csv';

        $this->CsvInsert($file);
    }
}
