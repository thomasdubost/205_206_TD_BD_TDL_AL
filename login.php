<?php
require 'vendor/autoload.php';
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$logger = new Logger('uaflmv');
$logger->pushHandler(new StreamHandler('logs/uaflmv.log', Logger::INFO));
$logger->info(sprintf("%s %s", $_POST['username'], $_POST['password']));

session_start();
