<?php

namespace App\DataProcessor;

use App\Singleton\Singleton;

class Logger extends Singleton
{
    const DIRECTORY = __DIR__ . '/../../Output';
    const FILE_NAME = 'Info.txt';

    public function writeLog(string $message, string $mode): void
    {
        $this->createDirectory();

        $path = self::DIRECTORY. '/' . self::FILE_NAME;
        $txtFile = fopen($path, $mode);

        fwrite($txtFile, $message);

        fclose($txtFile);
    }

    public static function logAboutRead(string $fileName, int $countRow): void
    {
        $logger = static::getInstance();

        $date = date('Y-m-d H:i:s');
        $message =
            $date . PHP_EOL
            . 'Файл: ' . $fileName . ' прочитан.'
            . ' Количество строк: ' . $countRow . PHP_EOL;

        $logger->writeLog($message, 'w');
    }

    public static function logAboutWrite(string $fileName, int $countRow): void
    {
        $logger = static::getInstance();

        $date = date('Y-m-d H:i:s');
        $message =
            PHP_EOL . $date . PHP_EOL
            . 'Данные записаны в файл: ' . $fileName
            . '. Количество строк: ' . $countRow . PHP_EOL;

        $logger->writeLog($message, 'a');
    }

    private function createDirectory(): void
    {
        if (!is_dir(self::DIRECTORY)){
            mkdir(self::DIRECTORY);
        }
    }
}