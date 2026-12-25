<?php

class Car
{
    public $model;
    public $year;
    public $color = 'white';

    public function __construct($model,$year,$color='white') {
        $this->model = $model;
        $this->year = $year;
        $this->color = $color;
    }

    public function getCarInfo()
    {
        return "Описание автомобиля: <br> 
            Модель: {$this->model} <br>
            Цвет: {$this->color} <br>
            Год выпуска: {$this->year} <br>
        ";
    }

}