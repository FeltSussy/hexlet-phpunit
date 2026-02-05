<?php

namespace Php\Package;

require_once "../vendor/autoload.php";

use Carbon\Carbon;

class Booking
{
    public array $dates = [];
    
    public function book(string $from, string $to)
    {
        $start = Carbon::createFromFormat('d-m-Y', $from)->startOfDay();
        $end = Carbon::createFromFormat('d-m-Y', $to)->startOfDay();

        if (!$start->lt($end)) {
            return false;
        }

        foreach ($this->dates as $range) {
            $existingStart = $range['start'];
            $existingEnd = $range['end'];
            if ($start->lt($existingEnd) && $end->gt($existingStart)) {
                return false;
            }
        }

        $this->dates[] = [
            'start' => $start,
            'end' => $end
        ];

        return true;
    }
}



$test = new Booking();
$test->book('10-11-2008', '13-11-2008');
$test->book('11-11-2008', '15-11-2008');
$test->book('17-11-2008', '18-11-2008');
$test->book('13-11-2008', '16-11-2008');

print_r($test->dates);