<?php

class Car
{
    public $model;
    public $year;
    public $color = 'white';

    public function getCarInfo()
    {
        return "Описание автомобиля: <br> 
            Модель: {$this->model} <br>
            Цвет: {$this->color} <br>
            Год выпуска: {$this->year} <br>
        ";
    }

}