<?php

namespace App;

class Helper
{
    public static function formatCode($code)
    {
        return str_replace('>', 'HTMLCloseTag', str_replace('<', 'HTMLOpenTag', $code));
    }

    public static function onlyformatDate($date)
    {
        return \Carbon\Carbon::parse($date)->format('d-M-Y');
    }
}
