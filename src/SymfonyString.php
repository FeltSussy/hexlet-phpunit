<?php

namespace Php\Package;

require_once "../vendor/autoload.php";

use function Symfony\Component\String\s;

$text = <<<HEREDOC
lala\r\nr
ehu?\t
vie?eii
\n \t
i see you
/r \n
one two?\r\n\n
turum-purum
HEREDOC;

$result = "";

$test = s($text);

$exploded = explode("\n", $test);

foreach ($exploded as $value) {
    $value = trim($value);
    if (str_ends_with($value, '?')) {
        if (empty($result)) {
            $result = "{$value}";
        } else $result .= "\n{$value}";
    }
}

echo $result;