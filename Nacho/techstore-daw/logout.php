<?php
error_reporting(E_ALL);
session_start();

$_SESSION = [];

setcookie(session_name(), '', time() - 1000, '/');

session_destroy();

header('Location: index.php');
exit;
