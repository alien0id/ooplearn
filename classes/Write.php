<?php

class Write
{
    public $fileName;
    public $someContent;
    public function __construct($fileName,$someContent) {
        $this->fileName=$fileName;
        $this->someContent=$someContent;
    }
    public function writeFile() {
        if (is_writable($this->fileName)) {
           if (!$fp = fopen($this->fileName, 'a')) {
               echo "Не могу открыть файл {$this->fileName}";
               return false;
           }
            if (fwrite($fp, $this->someContent) === false) {
                echo "Не могу произвести запись в файл {$this->fileName}";
                return false;
            }

            echo "Ура ! Записали {$this->someContent} в файл {$this->fileName}";

            fclose($fp);
        } else {
            echo "Файл {$this->fileName} недоступен для записи";
            return false;
        }

    }
}