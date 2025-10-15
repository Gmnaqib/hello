<?php
// blocks/helloworld/db/services.php

defined('MOODLE_INTERNAL') || die();

$functions = [
    'block_helloworld_mobile_view' => [
        'classname' => 'block_helloworld\output\mobile',
        'methodname' => 'mobile_view',
        'description' => 'Returns the content of the helloworld block for mobile.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'moodle/block:view',
    ],
];
