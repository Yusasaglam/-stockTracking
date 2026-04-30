<?php

spl_autoload_register(function ($className) {
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $className);
    $file = __DIR__ . DIRECTORY_SEPARATOR . $className . '.php';
    if (is_readable($file)) require_once $file;
});

session_start();
ob_start();

$db = new \Classes\code();
$db->connect2db();
