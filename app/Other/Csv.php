<?php


namespace App\Other;


trait Csv
{
    function getcsv($filename = '', $delimiter = ',', $in_title = false) {
        $arr = array();

        if (!file_exists($filename) || !is_readable($filename))
            return $arr;

        $file = file($filename);
        if (!$in_title) array_shift($file);

        foreach($file as $line) {
            $data = array_map('trim', explode($delimiter, $line));
            array_push($arr, $data);
        }

        return $arr;
    }
}
