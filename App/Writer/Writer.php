<?php

namespace Untitled\App\Writer;

class Writer
{
    private $directory;

    public function __construct(string $directory)
    {
        $this->directory = trim($directory);
        self::createDirectory();
    }

    protected function createDirectory()
    {
        if (!is_dir($this->directory)){
            mkdir($this->directory);
        }
    }

    public function writeArrayToCsv(string $csvFileName, array $array, array $headersRow = null): void
    {
        $path = $this->directory . '/' . trim($csvFileName);
        $csvFile = fopen($path, 'w');

        if(!is_null($headersRow)){
            fputcsv($csvFile, $headersRow);
        }

        foreach ($array as $line) {
            fputcsv($csvFile, $line);
        }

        fclose($csvFile);
    }

    public function writeInfoToTxtFile(string $txtFileName, string $dataFile, array $dataArray, int $offsetHeaders = 0): void
    {
        $path = $this->directory . '/' . trim($txtFileName);
        $txtFile = fopen($path, 'a');

        $text = "\n" . "Имя файла: " . basename($dataFile) . "\n" . "Количество строк: " . (count($dataArray) + $offsetHeaders). "\n";
        fwrite($txtFile, $text);

        fclose($txtFile);
    }

    public function writeInfoAboutSourceFile(string $txtFileName, array $dataArray): void
    {
        $path = $this->directory . '/' . trim($txtFileName);
        $txtFile = fopen($path, 'w');

        $row = count($dataArray);
        fwrite($txtFile, "Количество строк в исходном файле: $row.\n");
        fclose($txtFile);
    }

    public function writeArrayAndInfoToFiles(string $csvFileName, string $txtFileName, array $array,  array $headersRow = null): void
    {
        self::writeArrayToCsv($csvFileName, $array, $headersRow);
        self::writeInfoToTxtFile($txtFileName, $csvFileName, $array);
    }

    public function writeArraySliceAndInfoToFiles(string $csvFileName, string $txtFileName, array $array, int $length): void
    {
        $headers =  $array[0];
        unset($array[0]);

        $pos = strrpos($csvFileName,'.');
        $countFiles = ceil(count($array)/$length);
        for ($c = 1; $c <= $countFiles; $c++) {
            $name = substr_replace($csvFileName, ".$c", $pos, 0);

            $offset = ($c - 1) * $length;
            $chunk = array_slice($array, $offset, $length);

            self::writeArrayToCsv($name, $chunk, $headers);
            self::writeInfoToTxtFile($txtFileName, $name, $chunk, 1);
        }
    }
}
