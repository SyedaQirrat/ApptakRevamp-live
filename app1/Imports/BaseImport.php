<?php

    namespace App\Imports;

    use Carbon\Carbon;
    use Illuminate\Support\Str;

    class BaseImport
    {
        protected function result($value):?string
        {
            if(!is_null($value) && strtolower($value) != 'null' && $value != '' && $value != 'X'){
                return trim($value);
            }
            return null;
        }

        protected function strToDate($date):?Carbon
        {
            if(!is_null($this->result($date))){
              return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(round((int)$date)));
            }
            return null;
        }

        protected function status($value){
            if(!is_null($value) && strtolower($value) != 'null' && $value != '' && $value != 'X'){
                return $value;
            }
            return 0;
        }

        protected function slug($value){
           return preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $value)).'-'.Str::random(5);
        }
    }
