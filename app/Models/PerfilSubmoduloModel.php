<?php

namespace App\Models;

use CodeIgniter\Model;

class PerfilSubmoduloModel extends Model
{
    protected $table            = 'perfil_submodulo';
    protected $primaryKey       = 'id_perfil_submodulo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_perfil',
        'id_submodulo',
        'puede_ver',
        'creado_el',
        'actualizado_el'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'creado_el';
    protected $updatedField  = 'actualizado_el';

    public function getSubmodulosByPerfil($idPerfil)
    {
        return $this
            ->select([
                'submodulo.*',
                'modulo.nombre as modulo_nombre',
                'perfil_submodulo.puede_ver'
            ])
            ->join(
                'submodulo',
                'submodulo.id_submodulo = perfil_submodulo.id_submodulo'
            )
            ->join('modulo', 'modulo.id_modulo = submodulo.id_modulo')
            ->join(
                'perfil_modulo',
                'perfil_modulo.id_perfil = perfil_submodulo.id_perfil
                AND perfil_modulo.id_modulo = modulo.id_modulo'
            )
            ->where('perfil_submodulo.id_perfil', $idPerfil)
            ->where('perfil_submodulo.puede_ver', 1)
            ->where('perfil_modulo.puede_ver', 1)
            ->where('submodulo.estado', 1)
            ->where('modulo.estado', 1)
            ->orderBy('modulo.orden', 'ASC')
            ->orderBy('submodulo.orden', 'ASC')
            ->findAll();
    }

    public function tienePermisoSubmodulo($idPerfil, $idSubmodulo): bool
    {
        return $this
            ->where('perfil_submodulo.id_perfil', $idPerfil)
            ->where('perfil_submodulo.id_submodulo', $idSubmodulo)
            ->where('perfil_submodulo.puede_ver', 1)
            ->first() !== null;
    }

    public function getAllSubmodulosByPerfil($idPerfil)
    {
        return $this
            ->select([
                'submodulo.*',
                'modulo.nombre as modulo_nombre',
                'perfil_submodulo.puede_ver'
            ])
            ->join(
                'submodulo',
                'submodulo.id_submodulo = perfil_submodulo.id_submodulo'
            )
            ->join('modulo', 'modulo.id_modulo = submodulo.id_modulo')
            ->join(
                'perfil_modulo',
                'perfil_modulo.id_perfil = perfil_submodulo.id_perfil
                AND perfil_modulo.id_modulo = modulo.id_modulo'
            )
            ->where('perfil_submodulo.id_perfil', $idPerfil)
            ->where('submodulo.estado', 1)
            ->where('modulo.estado', 1)
            ->orderBy('modulo.orden', 'ASC')
            ->orderBy('submodulo.orden', 'ASC')
            ->findAll();
    }

    public function getPermisoByPerfilSubmodulo($idPerfil, $idSubmodulo)
    {
        return $this
            ->where('id_perfil', $idPerfil)
            ->where('id_submodulo', $idSubmodulo)
            ->first();
    }

    public function existeSubmoduloVisibleEnModulo($idPerfil, $idModulo): bool
    {
        return $this
            ->join(
                'submodulo',
                'submodulo.id_submodulo = perfil_submodulo.id_submodulo'
            )
            ->where('perfil_submodulo.id_perfil', $idPerfil)
            ->where('submodulo.id_modulo', $idModulo)
            ->where('perfil_submodulo.puede_ver', 1)
            ->first() !== null;
    }
}
