<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../app/controllers/BookingController.php';

$controller = new BookingController();
$controller->handleRequest();
