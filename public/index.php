<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
set_error_handler(function (int $no, string $str, string $file, int $line) {
    throw new ErrorException($str, 0, $no, $file, $line);
});

function debug($data) {
    echo '<pre>' . print_r($data, true) . '</pre>';
}

$testFile = __DIR__ . '/test.txt';
$content = "Hello World!";

//require_once __DIR__ . '/../classes/Car.php';
require_once __DIR__ . '/../classes/Write.php';

//$car1 = new Car('YAZ', 2021, 'blue');
//echo $car1->getCarInfo();
//
//$car2 = new Car('Kurka', 1986, 'green');
//echo $car2->getCarInfo();

$write = new Write($testFile, $content);
var_dump($write);
$write->writeFile();