<?php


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
$idFilter = 7;
$heightFilter = 190;
$row = 0;
$headers = fgetcsv($inputFile, 1000);
rewind($inputFile);
while (($data = fgetcsv($inputFile, 1000)) !== false) {
    $arrayFromCsv[] = $data;
    if (is_numeric($data[0]) && $data[0] % $idFilter === 0) {
         $selectedById[] = $data;
    }

    if (is_numeric($data[5]) && $data[5] > $heightFilter) {
        $selectedByHeight[] = $data;
    }

    $num = count($data);
    $correctedRow = [];
    for ($i=0; $i < $num; $i++) {
        if (is_string($data[$i])) {
            if ((strpos($data[$i], "ar")) === 0) {
                $correctedRow[] = ucfirst(str_replace("ar", "a", $data[$i]));
            } else {
                $correctedRow[] = str_replace("ar", "a", $data[$i]);
            }
        }
    }

    $correctedData[] = $correctedRow;
    $row++;
}

unset($arrayFromCsv[0]);
$weight = array_column($arrayFromCsv, 4);
array_multisort($weight, SORT_DESC, $arrayFromCsv);

function writeInfoToTxtFile($txtFile, $name, $array, $headlines = 1)
{
    $text = "\n" . "Имя файла: " . basename($name) . "\n" . "Количество строк: " . (count($array) + $headlines). "\n";
    fwrite($txtFile, $text);
}

function writeArrayToCsv($file, $array)
{
    foreach ($array as $line) {
        fputcsv($file, $line);
    }
}

fputcsv($outputFile1, $headers);
fputcsv($outputFile2, $headers);
writeArrayToCsv($outputFile1, $selectedById);
writeArrayToCsv($outputFile2, $selectedByHeight);
writeArrayToCsv($outputFile3, $correctedData);
fwrite($outputTxtFile, "В исходном файле $row строк.\n" );
writeInfoToTxtFile($outputTxtFile, $outputFileName1, $selectedById);
writeInfoToTxtFile($outputTxtFile, $outputFileName2, $selectedByHeight);
writeInfoToTxtFile($outputTxtFile, $outputFileName3, $correctedData, 0);

$length = 1000;
$countFiles = ceil(count($arrayFromCsv)/$length);
for ($c = 1; $c <= $countFiles; $c++) {
    $outputFileName4 = "output/output_data_4.$c.csv";
    $outputFile4 = fopen($outputFileName4, 'w');

    $offset = ($c - 1) * $length;
    $chunk = array_slice($arrayFromCsv, $offset, $length);

    fputcsv($outputFile4, $headers);
    writeArrayToCsv($outputFile4, $chunk);
    writeInfoToTxtFile($outputTxtFile, $outputFileName4, $chunk);

    fclose($outputFile4);
}

fclose($inputFile);
fclose($outputFile1);
fclose($outputFile2);
fclose($outputFile3);
fclose($outputTxtFile);
