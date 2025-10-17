<?php
require 'vendor/autoload.php';
use WebSocket\Client;

try {
    $client = new Client("ws://localhost:8081");
    $client->send(json_encode(["test" => "funciona"]));
    echo "✅ Conectado y mensaje enviado correctamente.\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
