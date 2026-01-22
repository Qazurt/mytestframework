<?php

error_reporting(E_ALL);  // Устанавливает уровень отчётов на все ошибки
ini_set('display_errors', 1);  // Включает вывод ошибок в браузер
ini_set('display_startup_errors', 1);  // Отображает ошибки запуска PHP

if (preg_match('/\.(?:png|jpg|jpeg|gif|css|js|ico)$/', $_SERVER["REQUEST_URI"])) {
    return false;    // serve the requested resource as-is.
} else {
    require_once('public/index.php');
}
