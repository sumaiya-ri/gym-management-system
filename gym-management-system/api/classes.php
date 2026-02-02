<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');

require_once __DIR__ . '/../app/controllers/ClassController.php';

$controller = new ClassController();
$controller->handleRequest();
