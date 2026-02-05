<?php

require_once '../vendor/autoload.php';

use function Php\Immutable\Fs\Trees\trees\isFile;
use function Php\Immutable\Fs\Trees\trees\getName;
use function Php\Immutable\Fs\Trees\trees\getChildren;
use function Php\Immutable\Fs\Trees\trees\mkdir;
use function Php\Immutable\Fs\Trees\trees\mkfile;

$htmlTree = [
  'name' => 'html',
  'type' => 'tag-internal',
  'children' => [
    [
      'name' => 'body',
      'type' => 'tag-internal',
      'children' => [
        [
          'name' => 'h1',
          'type' => 'tag-internal',
          'children' => [
            [
              'type' => 'text',
              'content' => 'Сообщество',
            ],
          ],
        ],
        [
          'name' => 'p',
          'type' => 'tag-internal',
          'children' => [
            [
              'type' => 'text',
              'content' => 'Общение между пользователями Хекслета',
            ],
          ],
        ],
        [
          'name' => 'hr',
          'type' => 'tag-leaf',
        ],
        [
          'name' => 'input',
          'type' => 'tag-leaf',
        ],
        [
          'name' => 'div',
          'type' => 'tag-internal',
          'className' => 'hexlet-community',
          'children' => [
            [
              'name' => 'div',
              'type' => 'tag-internal',
              'className' => 'text-xs-center',
              'children' => [],
            ],
            [
              'name' => 'div',
              'type' => 'tag-internal',
              'className' => 'fa fa-spinner',
              'children' => [],
            ],
          ],
        ],
      ],
    ],
  ],
];

function filterEmpty($tree) {
  // Перед фильтрацией отфильтровываем всех потомков
  $internalFiltered = array_map(function($node) {
    if ($node['type'] === 'tag-internal') {
      // Тут самый важный момент. Рекурсивно вызываем функцию фильтрации.
      // Дальнейшая работа не завершится, пока функция фильтрации не отфильтрует вложенные узлы.
      return filterEmpty($node);
    }
    return $node;
  }, $tree['children']);

  $tree['children'] = $internalFiltered;
  return $tree;

}

print_r(filterEmpty($htmlTree));





















// Реализуйте функцию changeClass, которая принимает на вход 
// html-дерево и заменяет во всех узлах переданное имя класса на новое. 
// Имена классов передаются через параметры.

// <?php

// use function App\changeClass\changeClass;

// $tree = [
//     'name' => 'div',
//     'type' => 'tag-internal',
//     'className' => 'hexlet-community',
//     'children' => [
//         [
//             'name' => 'div',
//             'type' => 'tag-internal',
//             'className' => 'old-class',
//             'children' => [],
//         ],
//         [
//             'name' => 'div',
//             'type' => 'tag-internal',
//             'className' => 'old-class',
//             'children' => [],
//         ],
//     ],
// ];

// $result = changeClass($tree, 'old-class', 'new-class');
// Результат:
// [
//     'name' => 'div',
//     'type' => 'tag-internal',
//     'className' => 'hexlet-community',
//     'children' => [
//         [
//             'name' => 'div',
//             'type' => 'tag-internal',
//             'className' => 'new-class',
//             'children' => [],
//         ],
//         [
//             'name' => 'div',
//             'type' => 'tag-internal',
//             'className' => 'new-class',
//             'children' => [],
//         ],
//     ],
// ]