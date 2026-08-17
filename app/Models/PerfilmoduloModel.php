<?php

namespace App\Models;

use CodeIgniter\Model;

class PerfilmoduloModel extends Model
{
    protected $table            = 'perfil_modulo';
    protected $primaryKey       = 'id_perfil_modulo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_perfil',
        'id_modulo',
        'puede_ver',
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

    public function getModulosByPerfil($idPerfil)
    {
        return $this
            ->select([
                'modulo.*',
                'perfil_modulo.puede_ver'
            ])
            ->join('modulo', 'modulo.id_modulo = perfil_modulo.id_modulo')
            ->where('perfil_modulo.id_perfil', $idPerfil)
            ->where('perfil_modulo.puede_ver', 1)
            ->where('modulo.estado', 1)
            ->orderBy('modulo.orden', 'ASC')
            ->findAll();
    }

    public function tienePermisoModulo($idPerfil, $idModulo): bool
    {
        return $this
            ->where('perfil_modulo.id_perfil', $idPerfil)
            ->where('perfil_modulo.id_modulo', $idModulo)
            ->where('perfil_modulo.puede_ver', 1)
            ->first() !== null;
    }

    public function getAllModulosByPerfil($idPerfil)
    {
        return $this
            ->select([
                'modulo.*',
                'perfil_modulo.puede_ver'
            ])
            ->join('modulo', 'modulo.id_modulo = perfil_modulo.id_modulo')
            ->where('perfil_modulo.id_perfil', $idPerfil)
            ->where('modulo.estado', 1)
            ->orderBy('modulo.orden', 'ASC')
            ->findAll();
    }

    public function getPermisoByPerfilModulo($idPerfil, $idModulo)
    {
        return $this
            ->where('id_perfil', $idPerfil)
            ->where('id_modulo', $idModulo)
            ->first();
    }
}
