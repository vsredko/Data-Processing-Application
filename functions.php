<?php


namespace functions;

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
