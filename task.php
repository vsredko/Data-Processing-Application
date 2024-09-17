<?php
// Вариант 4.
//Первый этап - прочитать данные из input_data_1.csv, обработать их и вывести в несколько csv-файлов с выборками:
//1. id кратно 7
//2. height выше 190
//3. как можно заметить, в файле есть ошибка - колонках вместо “a” во всех местах написано “ar”. “Darve” -> “Dave”, “South arfrica” -> “South africa”.
//      Единственное слово без ошибки - “England.” Нужно взять все строки и исправить эту ошибку (заменить “ar” на “a”)
//4. брать все строки и отсортировать по weight от большего к меньшему, поделить их на несколько файлов по тысяче строк в каждом

// Второй этап. У скрипта должен быть параметр - название исходного csv-файла.
// Если вводим название несуществующего файла, то выдать ошибку с соответствующим сообщением.

//Третий этап. Дополнительно для каждого варианта вывести txt-файл со строками:
//1. количество строк в исходном csv-файле
//2. для каждого выходного файла его название и количество строк в нем

//Выходные файлы должны лежать в директории output, которую нужно создать скриптом.

$fileName = "input_data_1.csv";
// Проверка на существование файла:
if (!file_exists($fileName)) {
    throw new Error('Файл не найден');
}
// Проверка и создание директории output:
if (!is_dir('output')){
    mkdir('output');
}

$file = fopen($fileName, 'r');
$outputFile_1 = fopen($name_1 = 'output/output_data_1.csv', 'w'); // Результат первого задания.
$outputFile_2 = fopen($name_2 ='output/output_data_2.csv', 'w'); // Результат второго задания.
$outputFile_3 = fopen($name_3 ='output/output_data_3.csv', 'w'); // Результат третьего задания.
$outputTxtFile = fopen($nameTxt ='output/output.txt', 'w'); // Результат в txt-файле.

$headers = fgetcsv($file, 1000); // Получение первой строки (заголовков).
// Перенос заголовков в файл:
fputcsv($outputFile_1, $headers);
fputcsv($outputFile_2, $headers);
rewind ($file); // Возврат файлового указателя в начало.

$csvArray = []; // будущий массив из CSV-файла (для 4 задания).
// Счетчики строк:
$a = 1;
$b = 1;
$row = 0;
while (($data = fgetcsv($file, 1000)) !== false) {
    if (is_numeric($data[0]) && $data[0] % 7 === 0) {
        fputcsv($outputFile_1, $data); // Заполнение файла результатами первого задания (id кратно 7).
        $a++;
        }
    if (is_numeric($data[5]) && $data[5] > 190) {
        fputcsv($outputFile_2, $data); // Заполнение файла результатами второго задания (height выше 190).
        $b++;
        }

    $num = count($data); // Кол-во полей в строке.
    $correctedData = [];
    for ($i=0; $i < $num; $i++) {
        $csvArray[$row][] = $data[$i]; // создание массива для 4 задания.

        // Проверка на строку и, если "ar" в начале слова, тогда "A" будет заглавная. (Например Argentina, Australia)
        // Если сразу использовать "ucfirst", тогда заголовки тоже изменит на заглавные, а это вроде и не нужно.
        if (is_string($data[$i])) {
            if ((strpos($data[$i], "ar")) === 0) {
                $correctedData[] = ucfirst(str_replace("ar", "a", $data[$i]));
            } else {
                $correctedData[] = str_replace("ar", "a", $data[$i]);
            }
        }
    }
    fputcsv($outputFile_3, $correctedData); //Заполнение файла результатами третьего задания (заменить “ar” на “a”).
    $row++;
}
function writeToTxtFile($name, $countRows, $fileTxt)
{
    $text = "\n" . "Имя файла: " . basename($name) . "\n" . "Количество строк: " . $countRows. "\n";
    fwrite($fileTxt, $text);
}

writeToTxtFile($fileName, $row, $outputTxtFile);
writeToTxtFile($name_1, $a, $outputTxtFile);
writeToTxtFile($name_2, $b, $outputTxtFile);
writeToTxtFile($name_3, $row, $outputTxtFile);

function writeArrayToCsv($array, $file)
{
    foreach ($array as $line) {
        fputcsv($file, $line);
    }
}

// сортировка по "weight" в порядке убывания:
unset($csvArray[0]); //Удаление заголовков.
$weight = array_column($csvArray, 4);
array_multisort($weight, SORT_DESC, $csvArray);

$length = 1000; // Необходиоме количество строк в файле. (1000 строк + 1 (заголовки). Я хз нужно 1000 включая заголовки или 1000 полезных значений)
$countFiles = ceil(count($csvArray)/$length);
// Создание файлов и их заполнение сортированными результами 4 задания:
for ($c = 1; $c <= $countFiles; $c++) {
    $outputFile_4 = fopen($name_4 = "output/output_data_4.$c.csv", 'w'); // Создание необходимых выходных файлов для 4 задания.
    fputcsv($outputFile_4, $headers); // Перенос заголовков в файл.

    $offset = ($c - 1) * $length;
    $chunk = array_slice($csvArray, $offset, $length); // Нужная часть массива заданной длинны.
    writeArrayToCsv($chunk, $outputFile_4 ); // запись этой части в  CSV-файл.
    writeToTxtFile($name_4, count($chunk) + 1, $outputTxtFile); // запись информации об этой части в txt-файл.
    fclose($outputFile_4);
}

fclose($file);
fclose($outputFile_1);
fclose($outputFile_2);
fclose($outputFile_3);
fclose($outputTxtFile);

