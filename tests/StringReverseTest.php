<?php

namespace Php\Package\Tests;

use function Php\Package\reverseString;
use PHPUnit\Framework\TestCase;

class StringReverseTest extends TestCase
{
    public function testStringReverse(): void  
    {
        $html = file_get_contents(__DIR__ . "/fixtures/read.txt");
        $pathToCorrect = __DIR__ . "/fixtures/correct.txt";
        $this->assertStringEqualsFile($pathToCorrect, reverseString($html));
    }
}