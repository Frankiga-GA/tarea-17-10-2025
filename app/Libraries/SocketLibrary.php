<?php

namespace App\Libraries;

use WebSocket\Client;

class SocketLibrary
{
    /**
     * Envía una notificación en tiempo real a través del servidor WebSocket
     * @param string $type Tipo de evento (por ejemplo: 'nueva_averia', 'estado_actualizado', etc.)
     * @param array $data Datos a enviar
     */
    public function notify(string $type, array $data)
    {
        require_once ROOTPATH . 'vendor/autoload.php';

        try {
            $client = new Client("ws://localhost:8081", ['timeout' => 0.2]);

            $payload = [
                'type' => $type,
                'data' => $data,
            ];

            $client->send(json_encode($payload));
            $client->close();

            return true;
        } catch (\Exception $e) {
            log_message('error', 'Error en SocketLibrary->notify: ' . $e->getMessage());
            return false;
        }
    }
}
