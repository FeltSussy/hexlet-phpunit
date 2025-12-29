<?php

namespace Php\Package;

function reverseString(string $string): string
{
    return implode(array_reverse(mb_str_split($string)));
}
