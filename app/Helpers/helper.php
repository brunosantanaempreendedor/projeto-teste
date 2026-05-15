<?php

use Carbon\Carbon;
use Illuminate\Support\Str;

function slug($value)
{
    return Str::slug($value);
}

function formatDateTimeToView($data)
{
    return Carbon::parse($data)->format('d/m/Y H:m');
}

function formatDateToView($data)
{
    return Carbon::parse($data)->format('d/m/Y');
}

function formatHourMinuteToView($data)
{
    return Carbon::parse($data)->format('H:i');
}

function tel($value)
{
    return preg_replace("/[^0-9]/", "", $value);
}

function firstLetter($value)
{
    return mb_substr(trim($value), 0, 1);
}

function getYearFromDateTime($data)
{
    return Carbon::parse($data)->format('Y');
}

function formatCurrencyToView($value, $symbol = 'R$')
{
    return $symbol . ' ' . number_format($value, 2, ',', '.');
}
