<?php

require_once __DIR__ . '/../src/Entity/User.php';

$user = new User('Abdallah');

assert($user->getName() === 'Abdallah');

echo "Tests User validés !" . PHP_EOL;