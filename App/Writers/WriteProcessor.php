<?php


namespace App\Writers;

use App\Writers\WritingInterface;
use App\Writers\CsvWriter;

class WriteProcessor
{
    const SLICE_LENGTH = 1000;

    const DIRECTORY = __DIR__ . '/../../Output';

    const FILE_1 = [
        'FileName' => 'Output_data_1.csv',
        'ArrayName' => 'selectedById'
    ];
    const FILE_2 = [
        'FileName' => 'Output_data_2.csv',
        'ArrayName' => 'selectedByHeight'
    ];
    const FILE_3 = [
        'FileName' => 'Output_data_3.csv',
        'ArrayName' => 'correctedArray'
    ];
    const FILE_4 = [
        'FileName' => 'Output_data_4.csv',
        'ArrayName' => 'sortedByWeight'
    ];

    private WritingInterface $writer;

    public function __construct(WritingInterface $writer)
    {
        $this->writer = $writer;

        $this->createDirectory();
    }

    public function writeOutputData($data): void
    {
        $path1 = self::DIRECTORY . '/' .self::FILE_1['FileName'];
        $path2 = self::DIRECTORY . '/' .self::FILE_2['FileName'];
        $path3 = self::DIRECTORY . '/' .self::FILE_3['FileName'];
        $path4 = self::DIRECTORY . '/' .self::FILE_4['FileName'];

        $this->writer->write($path1, $data[self::FILE_1['ArrayName']]);
        $this->writer->write($path2, $data[self::FILE_2['ArrayName']]);
        $this->writer->write($path3, $data[self::FILE_3['ArrayName']]);

        $this->writeArraySlicesToFiles($path4, $data[self::FILE_3['ArrayName']]);
    }

    private function writeArraySlicesToFiles(string $path, array $array): void
    {
        $length = self::SLICE_LENGTH;
        $countFiles = ceil(count($array)/$length);
        $pos = strrpos($path,'.');

        for ($c = 1; $c <= $countFiles; $c++) {
            $filePath = substr_replace($path, ".$c", $pos, 0);

            $offset = ($c - 1) * $length;
            $chunk = array_slice($array, $offset, $length);

            $this->writer->write($filePath, $chunk);
        }
    }

    private function createDirectory(): void
    {
        if (!is_dir(self::DIRECTORY)){
            mkdir(self::DIRECTORY);
        }
    }
}
