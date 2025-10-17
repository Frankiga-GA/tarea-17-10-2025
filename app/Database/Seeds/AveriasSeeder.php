<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AveriasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'cliente' => 'Juan Pérez',
                'problema' => 'No carga la página principal',
                'fechahora' => date('Y-m-d H:i:s'),
                'status' => 'pendiente'
            ],
            [
                'cliente' => 'María López',
                'problema' => 'Error 404 en checkout',
                'fechahora' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                'status' => 'solucionado'
            ],
            [
                'cliente' => 'Carlos Ruiz',
                'problema' => 'No recibo correos de confirmación',
                'fechahora' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'status' => 'pendiente'
            ]
        ];

        $this->db->table('averias')->insertBatch($data);
    }
}