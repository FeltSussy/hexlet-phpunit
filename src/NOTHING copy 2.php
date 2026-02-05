<?php

require_once '../vendor/autoload.php';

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
                                    'name' => '',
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

function changeClass($tree, $oldClass, $newClass)
{
  if (array_key_exists('className', $tree)) {
    if ($tree['className'] === $oldClass) {
        $tree['className'] = $newClass;
    }
  }

  $children = array_map(function ($child) use ($oldClass, $newClass) {
    switch ($child['type']) {
      case 'tag-internal':
        return changeClass($child, $oldClass, $newClass);
      case 'tag-leaf':
        return $child;
      case 'text':
        return $child;
    }
  }, $tree['children']);

  return $tree;
}

print_r(changeClass($htmlTree, 'old-class', 'new-class'));