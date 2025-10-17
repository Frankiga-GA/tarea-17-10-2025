<?php
header('Content-Type: text/plain');

$logFile = __DIR__ . '/../notify.txt';

if (file_exists($logFile)) {
    echo file_get_contents($logFile);
} else {
    echo "No hay notificaciones.";
}