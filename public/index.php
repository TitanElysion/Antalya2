<?php
require_once '../config/config.php';
require_once '../src/Controllers/Router.php';

$router = new Router();
$router->dispatch(); 