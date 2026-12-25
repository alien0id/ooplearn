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

require_once __DIR__ . '/../classes/Car.php';

$car1 = new Car();

$car1->model = 'BMW';
$car1->color = 'blue';
$car1->year = 2000;

echo $car1->getCarInfo();

$car2 = new Car();

$car2->model = 'VOLVO';
$car2->color = 'red';
$car2->year = 2010;

echo $car2->getCarInfo();