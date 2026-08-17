<?php

namespace App\Models;

use CodeIgniter\Model;

class UnidadModel extends Model
{
    protected $table            = 'unidad';
    protected $primaryKey       = 'id_unidad';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_categoria',
        'placa_vehiculo',
        'estado',
        'creado_el',
        'actualizado_el'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'creado_el';
    protected $updatedField  = 'actualizado_el';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getAllUnidad()
    {
        return $this
            ->select([
                'unidad.*',
                'categoria.nombre as categoria_nombre'
            ])
            ->join('categoria', 'categoria.id_categoria = unidad.id_categoria', 'left')
            ->findAll();
    }

    public function getUnidadesActivas()
    {
        return $this
            ->select([
                'unidad.*',
                'categoria.nombre as categoria_nombre'
            ])
            ->join('categoria', 'categoria.id_categoria = unidad.id_categoria', 'left')
            ->where('unidad.estado', 1)
            ->findAll();
    }

}
