<?php


namespace main;

require_once (__DIR__ . '/constants.php');
require_once (__DIR__ . '/functions.php');

use const constants\ID_FILTER;
use const constants\HEIGHT_FILTER;
use const constants\SLICE_LENGTH;

use function functions\getCorrectedRow;
use function functions\writeArrayToCsv;
use function functions\writeInfoToTxtFile;
use function functions\writeArraySliceToFiles;

$inputFileName = "input_data_1.csv";
if (!file_exists($inputFileName)) {
    throw new Error('Файл не найден');
}

if (!is_dir('output')){
    mkdir('output');
}

$outputFileName1 = 'output/output_data_1.csv';
$outputFileName2 = 'output/output_data_2.csv';
$outputFileName3 = 'output/output_data_3.csv';
$nameTxt ='output/output.txt';

$inputFile = fopen($inputFileName, 'r');
$outputFile1 = fopen($outputFileName1, 'w');
$outputFile2 = fopen($outputFileName2, 'w');
$outputFile3 = fopen($outputFileName3, 'w');
$outputTxtFile = fopen($nameTxt, 'w');


$arrayFromCsv = [];
$selectedById = [];
$selectedByHeight = [];
$correctedData = [];
$row = 0;
$headers = fgetcsv($inputFile, 1000);
rewind($inputFile);
while (($data = fgetcsv($inputFile, 1000)) !== false) {
    $arrayFromCsv[] = $data;
    if (is_numeric($data[0]) && $data[0] % ID_FILTER === 0) {
        $selectedById[] = $data;
    }

    if (is_numeric($data[5]) && $data[5] > HEIGHT_FILTER) {
        $selectedByHeight[] = $data;
    }

    $correctedData[] = getCorrectedRow($data);
    $row++;
}

unset($arrayFromCsv[0]);
$weight = array_column($arrayFromCsv, 4);
array_multisort($weight, SORT_DESC, $arrayFromCsv);

fputcsv($outputFile1, $headers);
fputcsv($outputFile2, $headers);
writeArrayToCsv($outputFile1, $selectedById);
writeArrayToCsv($outputFile2, $selectedByHeight);
writeArrayToCsv($outputFile3, $correctedData);
fwrite($outputTxtFile, "В исходном файле $row строк.\n" );
writeInfoToTxtFile($outputTxtFile, $outputFileName1, $selectedById);
writeInfoToTxtFile($outputTxtFile, $outputFileName2, $selectedByHeight);
writeInfoToTxtFile($outputTxtFile, $outputFileName3, $correctedData, 0);
writeArraySliceToFiles($arrayFromCsv, SLICE_LENGTH);

fclose($inputFile);
fclose($outputFile1);
fclose($outputFile2);
fclose($outputFile3);
fclose($outputTxtFile);
