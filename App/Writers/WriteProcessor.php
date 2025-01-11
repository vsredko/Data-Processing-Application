<?php


namespace App\Writers;

use App\Writers\WritingInterface;
use App\Writers\CsvWriter;
use App\DataProcessor\Sorter;
use App\DataProcessor\Replacer;

class WriteProcessor
{
    const SLICE_LENGTH = 1000;

    const DIRECTORY = __DIR__ . '/../../Output';

    const FILES = [
        [
            'file_name' => 'Output_data_1.csv',
            'array_name' => Sorter::KEY_SORTER_1,
            'is_sliced' => false
        ],
        [
            'file_name' => 'Output_data_2.csv',
            'array_name' => Sorter::KEY_SORTER_2,
            'is_sliced' => false
        ],
        [
            'file_name' => 'Output_data_3.csv',
            'array_name' => Replacer::KEY_REPLACER_1,
            'is_sliced' => false
        ],
        [
            'file_name' => 'Output_data_4.csv',
            'array_name' => Sorter::KEY_SORTER_3,
            'is_sliced' => true
        ]
    ];

    private WritingInterface $writer;

    public function __construct(WritingInterface $writer)
    {
        $this->writer = $writer;

        $this->createDirectory();
    }

    public function writeOutputData(array $data): void
    {
        foreach (self::FILES as $file) {
            $path = self::DIRECTORY . '/' . $file['file_name'];

            if (!$file['is_sliced']) {
                $this->writer->write($path, $data[$file['array_name']]);
            }

            if ($file['is_sliced']) {
                $this->writeArraySlicesToFiles($path, $data[$file['array_name']]);
            }
        }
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
