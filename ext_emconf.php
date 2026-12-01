<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Category Tree',
    'description' => 'Reusable category tree navigation component for TYPO3 backend modules, plus an optional category management module.',
    'category' => 'be',
    'author' => 'Maik Schneider',
    'author_email' => 'schneider.maik@me.com',
    'state' => 'stable',
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.99.99',
            'typo3' => '13.4.0-14.99.99',
            'backend' => '13.4.0-14.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
