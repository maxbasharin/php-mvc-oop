<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

$task = new \App\Models\Task();
echo $task->hello();
echo '<br>PHP версия: ' . PHP_VERSION;