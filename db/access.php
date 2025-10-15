<?php
// blocks/helloworld/db/access.php

$capabilities = array(
    'block/helloworld:addinstance' => array(
        'captype' => 'write',
        'contextlevel' => CONTEXT_BLOCK,
        'archetypes' => array('editingteacher' => CAP_ALLOW, 'manager' => CAP_ALLOW),
    ),
    'block/helloworld:myaddinstance' => array(
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => array('user' => CAP_ALLOW),
        'clonepermissionsfrom' => 'moodle/my:manageblocks'
    ),
);
