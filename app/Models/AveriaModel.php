<?php

namespace App\Models;

use CodeIgniter\Model;

class AveriaModel extends Model
{
    protected $table = 'averias';
    protected $primaryKey = 'id';
    protected $allowedFields = ['cliente', 'problema', 'fechahora', 'status'];
    protected $useTimestamps = false;

    public function getPendientes()
    {
        return $this->where('status', 'pendiente')->findAll();
    }

    public function insertar($data)
    {
        return $this->insert($data);
    }
}