<?php

namespace App\Controllers;

use App\Models\AveriaModel;
use CodeIgniter\Controller;

class Averias extends Controller
{
    protected $averiaModel;

    public function __construct()
    {
        $this->averiaModel = new AveriaModel();
    }

    public function index()
    {
        $data['averias'] = $this->averiaModel->orderBy('id', 'DESC')->findAll();
        return view('averias/listar', $data);
    }

    public function registro()
    {
        return view('averias/registro');
    }

    public function guardar()
{
    $data = [
        'cliente'   => $this->request->getPost('cliente'),
        'problema'  => $this->request->getPost('problema'),
        'fechahora' => date('Y-m-d H:i:s'),
        'status'    => 'pendiente'
    ];

    if ($this->averiaModel->insert($data)) {

          // Notificar al servidor WebSocket sobre la nueva avería
        try {
            require_once ROOTPATH . 'vendor/autoload.php';
            $client = new \WebSocket\Client("ws://localhost:8081");
            $client->send(json_encode([
                'type' => 'nueva_averia',
                'data' => $data
            ]));
            $client->close();
        } catch (\Exception $e) {
            log_message('error', 'Error WebSocket: ' . $e->getMessage());
        }

        return $this->response->setJSON(['status' => 'ok']);
    }

    return $this->response->setJSON(['status' => 'error']);
}

}
