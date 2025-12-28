<?php



use function Calculate\calculateRectangleArea;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class CalculateAreaTest extends TestCase
{
    #[DataProvider('areaProvider')]
    public function testCalculateRectangleArea(int $length, int $width): void
    {
        $expected = $length * $width;
        $this->assertEquals($expected, calculateRectangleArea($length, $width));
    }

    public static function areaProvider(): array
    {
        return [
            [1, 1],
            [8, 2],
            [27, 3],
            [64, 4],
        ];
    }
}
