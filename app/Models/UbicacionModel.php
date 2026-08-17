<?php

namespace App\Models;

use CodeIgniter\Model;

class UbicacionModel extends Model
{
    protected $table            = 'ubicacion';
    protected $primaryKey       = 'id_ubicacion';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_zona',
        'id_categoria',
        'codigo',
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

    public function getAllUbicacion()
    {
        return $this
            ->select([
                'ubicacion.*',
                'zona.nombre as zona_nombre',
                'categoria.nombre as categoria_nombre'
            ])
            ->join('zona', 'zona.id_zona  = ubicacion.id_zona', 'left')
            ->join('categoria', 'categoria.id_categoria  = ubicacion.id_categoria', 'left')
            ->findAll();
    }

    public function getUbicacionesActivas()
    {
        return $this
            ->select([
                'ubicacion.*',
                'zona.nombre as zona_nombre',
                'categoria.nombre as categoria_nombre'
            ])
            ->join('zona', 'zona.id_zona  = ubicacion.id_zona', 'left')
            ->join('categoria', 'categoria.id_categoria  = ubicacion.id_categoria', 'left')
            ->where('ubicacion.estado', 1)
            ->findAll();
    }

    public function getUbicacionByZona($zonaId)
    {
        return $this
            ->select('ubicacion.*, categoria.nombre as categoria_nombre')
            ->join('categoria', 'categoria.id_categoria = ubicacion.id_categoria', 'left')
            ->where('id_zona', $zonaId)
            ->findAll();
    }
}
