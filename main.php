<?php


require __DIR__ . '/vendor/autoload.php';

use App\Reader\Reader;
use App\DataProcessor\DataProcessor;
use App\Writer\Writer;

$inputFileName = "input_data_1.csv";
$reader = new Reader($inputFileName);
$data = $reader->readCsv();

$processor = new DataProcessor($data);
$selectedById = $processor->getSelectedById();
$selectedByHeight = $processor->getSelectedByHeight();
$correctArray = $processor->getCorrectedArray('ar', 'a');
$sortedArrayByWeight = $processor->getSortedArrayByColumn($processor::COLUMN_WITH_WEIGHT, SORT_DESC);

$nameDirectory = 'Output';
$outputCsvFileName1 = 'output_data_1.csv';
$outputCsvFileName2 = 'output_data_2.csv';
$outputCsvFileName3 = 'output_data_3.csv';
$outputCsvFileName4 = 'output_data_4.csv';
$outputTxtFileName1 = 'info.txt';

$writer = new Writer($nameDirectory);
$writer->writeInfoAboutSourceFile($outputTxtFileName1, $data);
$writer->writeArrayAndInfoToFiles($outputCsvFileName1, $outputTxtFileName1, $selectedById);
$writer->writeArrayAndInfoToFiles($outputCsvFileName2, $outputTxtFileName1, $selectedByHeight);
$writer->writeArrayAndInfoToFiles($outputCsvFileName3, $outputTxtFileName1, $correctArray);
$writer->writeArraySliceAndInfoToFiles($outputCsvFileName4, $outputTxtFileName1, $sortedArrayByWeight, $writer::SLICE_LENGTH);
