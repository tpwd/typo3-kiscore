<?php

$EM_CONF['kiscore'] = [
    'title' => 'KIscore',
    'description' => 'Track AI crawlers and visits from AI assistants with KIscore for TYPO3 12, 13 and 14.',
    'category' => 'services',
    'author' => 'TPWD AG',
    'author_email' => 'hello@tpwd.de',
    'state' => 'stable',
    'version' => '2.1.2',
    'constraints' => [
        'depends' => [
            'typo3' => '12.0.0-14.99.99',
            'php' => '8.1.0-0.0.0',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
