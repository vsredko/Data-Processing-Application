<?php


require __DIR__ . '/vendor/autoload.php';

use App\Readers\CsvReader;
use App\Person\Person;
use App\DataProcessor\Replacer;
use App\DataProcessor\Sorter;
use App\DataProcessor\DataCompositor;
use App\Writers\CsvWriter;
use App\Writers\WriteProcessor;


$inputFileName = $argv[1];

$reader = new CsvReader($inputFileName);
$data = $reader->read();

$persons = [];
foreach ($data as $row) {
    $persons[] = new Person($row);
}

$replacer = Replacer::getInstance();
$sorter = Sorter::getInstance();
$composite = new DataCompositor($replacer, $sorter);

$processedData = $composite->processing($persons);

$writer = new WriteProcessor(new CsvWriter()) ;
$writer->writeOutputData($processedData);
