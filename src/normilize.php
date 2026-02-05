<?php

namespace Php\Package;

require_once '../vendor/autoload.php';

$raw = [
    [
        'name' => 'istambul',
        'country' => 'turkey'
    ],
    [
        'name' => 'Moscow ',
        'country' => ' Russia'
    ],
    [
        'name' => 'iStambul',
        'country' => 'tUrkey'
    ],
    [
        'name' => 'antalia',
        'country' => 'turkeY '
    ],
    [
        'name' => 'samarA',
        'country' => 'ruSsiA'
    ],
];




$coll = collect($raw);
$lowercase = $coll->map(fn($array) => array_map(fn ($value) => strtolower($value), $array));
$trim = $lowercase->map(fn ($array) => array_map(fn ($value) => trim($value), $array));
$groups = $trim->mapToGroups(fn ($array, $key) => [$array['country'] => $array['name']]);
$sorted = $groups->sortKeys();
$noDupes = $sorted->map(fn($object) => $object->unique()->sort()->values());
$array = $noDupes->map(fn($object) => $object->toArray());
$result = $array->all();



$coll_1 = collect($raw)
->map(fn($array) => array_map(fn ($value) => strtolower($value), $array))
->map(fn ($array) => array_map(fn ($value) => trim($value), $array))
->mapToGroups(fn ($array, $key) => [$array['country'] => $array['name']])
->sortKeys()
->map(fn($object) => $object->unique()->sort()->values())
->map(fn($object) => $object->toArray())
->all();

print_r($coll_1);