<?php

require_once '../vendor/autoload.php';

use function Php\Immutable\Fs\Trees\trees\isFile;
use function Php\Immutable\Fs\Trees\trees\getName;
use function Php\Immutable\Fs\Trees\trees\getChildren;
use function Php\Immutable\Fs\Trees\trees\mkdir;
use function Php\Immutable\Fs\Trees\trees\mkfile;

$tree = mkdir('/', [
  mkdir('Dir_1', [
    mkfile('File_1'),
    mkfile('File_2'),
  ]),
  mkfile('File_3'),
  mkdir('Dir_2', [
    mkfile('File_4'),
    mkfile('File_5'),
  ]),
]);

function rec($tree)
{
  echo getName($tree) . "\n";

  if (isFIle($tree)) {
    $tree['name'] = 'lol';
    return getName($tree);
  }

  $children = getChildren($tree);
  $newChildren = array_map(fn($child) => rec($child), $children);

  return $newChildren;
}

print_r(rec($tree));