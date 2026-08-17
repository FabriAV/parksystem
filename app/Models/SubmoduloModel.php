<?php

namespace App\Models;

use CodeIgniter\Model;

class SubmoduloModel extends Model
{
    protected $table            = 'submodulo';
    protected $primaryKey       = 'id_submodulo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_modulo',
        'nombre',
        'descripcion',
        'icono',
        'url',
        'orden',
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

    public function getSubmodulosActivos()
    {
        return $this
            ->select(['submodulo.*', 'modulo.nombre as modulo_nombre'])
            ->join('modulo', 'modulo.id_modulo = submodulo.id_modulo')
            ->where('submodulo.estado', 1)
            ->where('modulo.estado', 1)
            ->orderBy('modulo.orden', 'ASC')
            ->orderBy('submodulo.orden', 'ASC')
            ->findAll();
    }

    public function getAllSubmodulos()
    {
        return $this
            ->select(['submodulo.*', 'modulo.nombre as modulo_nombre'])
            ->join('modulo', 'modulo.id_modulo = submodulo.id_modulo', 'left')
            ->orderBy('modulo.orden', 'ASC')
            ->orderBy('submodulo.orden', 'ASC')
            ->findAll();
    }
}
