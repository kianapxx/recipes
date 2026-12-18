<?php
session_start();

$localhost = 'localhost';
$username = 'root';
$password = '';
$dbname  = 'database';

$conn = new mysqli($localhost, $username, $password, $dbname);

if ($conn->connect_error) {
    echo 'Не удалось подключиться к базе данных. Проверьте настройки в config.php и импортируйте database.sql.';
    exit;
}

$conn->set_charset('utf8');

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function require_login()
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}