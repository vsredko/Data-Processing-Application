<?php


function getCorrectedValue(string $value): string
{
    if (strpos($value, "ar") === 0) {
        return ucfirst(str_replace("ar", "a", $value));
    }

    return str_replace("ar", "a", $value);
}

function getCorrectedRow(array $row): array
{
    $correctedRow = [];
    $num = count($row);
    for ($i=0; $i < $num; $i++) {
        if (is_string($row[$i])) {
            $correctedRow[] = getCorrectedValue($row[$i]);
        }
    }

    return $correctedRow;
}

function writeArrayToCsv($csvFile, array $array): void
{
    foreach ($array as $line) {
        fputcsv($csvFile, $line);
    }
}

function writeInfoToTxtFile($txtFile, string $name, array $array, int $headlines = 1): void
{
    $text = "\n" . "Имя файла: " . basename($name) . "\n" . "Количество строк: " . (count($array) + $headlines). "\n";
    fwrite($txtFile, $text);
}

function writeArraySliceToFiles(array $array, int $length): void
{
    global $headers, $outputTxtFile;

    $countFiles = ceil(count($array)/$length);
    for ($c = 1; $c <= $countFiles; $c++) {
        $outputFileName = "output/output_data_4.$c.csv";
        $outputFile = fopen($outputFileName, 'w');

        $offset = ($c - 1) * $length;
        $chunk = array_slice($array, $offset, $length);

        fputcsv($outputFile, $headers);
        writeArrayToCsv($outputFile, $chunk);
        writeInfoToTxtFile($outputTxtFile, $outputFileName, $chunk);

        fclose($outputFile);
    }
}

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

const ID_FILTER = 7;
const HEIGHT_FILTER = 190;
const SLICE_LENGTH = 1000;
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

