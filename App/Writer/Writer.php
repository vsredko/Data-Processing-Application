<?php

namespace App\Writer;

class Writer
{
    const SLICE_LENGTH = 1000;

    private string $directory;

    public function __construct(string $directory)
    {
        $this->directory = trim($directory);
        $this->createDirectory();
    }

    public function writeArrayToCsv(string $csvFileName, array $array, array $headersRow = null): void
    {
        $path = $this->directory . '/' . trim($csvFileName);
        $csvFile = fopen($path, 'w');

        if (!is_null($headersRow)){
            fputcsv($csvFile, $headersRow);
        }

        foreach ($array as $line) {
            fputcsv($csvFile, $line);
        }

        fclose($csvFile);
    }

    public function writeInfoToTxtFile(
        string $txtFileName,
        string $dataFile,
        array $dataArray,
        int $offsetHeaders = 0
    ): void {
        $path = $this->directory . '/' . trim($txtFileName);
        $txtFile = fopen($path, 'a');

        $text =
            PHP_EOL . 'Имя файла: ' . basename($dataFile) .
            PHP_EOL . 'Количество строк: ' . (count($dataArray) + $offsetHeaders) . PHP_EOL;

        fwrite($txtFile, $text);

        fclose($txtFile);
    }

    public function writeInfoAboutSourceFile(string $txtFileName, array $dataArray): void
    {
        $path = $this->directory . '/' . trim($txtFileName);
        $txtFile = fopen($path, 'w');

        $row = count($dataArray);
        fwrite($txtFile, 'Количество строк в исходном файле: ' . $row . PHP_EOL);
        fclose($txtFile);
    }

    public function writeArrayAndInfoToFiles(
        string $csvFileName,
        string $txtFileName,
        array $array,
        array $headersRow = null
    ): void {
        $this->writeArrayToCsv($csvFileName, $array, $headersRow);
        $this->writeInfoToTxtFile($txtFileName, $csvFileName, $array);
    }

    public function writeArraySliceAndInfoToFiles(
        string $csvFileName,
        string $txtFileName,
        array $array,
        int $length
    ): void {
        $headers =  $array[0];
        unset($array[0]);

        $pos = strrpos($csvFileName,'.');
        $countFiles = ceil(count($array)/$length);
        for ($c = 1; $c <= $countFiles; $c++) {
            $name = substr_replace($csvFileName, ".$c", $pos, 0);

            $offset = ($c - 1) * $length;
            $chunk = array_slice($array, $offset, $length);

            $this->writeArrayToCsv($name, $chunk, $headers);
            $this->writeInfoToTxtFile($txtFileName, $name, $chunk, 1);
        }
    }

    protected function createDirectory(): void
    {
        if (!is_dir($this->directory)){
            mkdir($this->directory);
        }
    }
}
