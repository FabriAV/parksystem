<?php

namespace App\Models;

use CodeIgniter\Model;

class IncidenciaModel extends Model
{
    protected $table            = 'incidencia';
    protected $primaryKey       = 'id_incidencia';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_horario',
        'descripcion',
        'estado',
        'creado_el',
        'actualizado_el'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'creado_el';
    protected $updatedField  = 'actualizado_el';

    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getAllIncidencias()
    {
        return $this
            ->select([
                'incidencia.*',
                'horario.hora_inicio',
                'horario.hora_final',
                'periodo.mes',
                'periodo.año',
                'usuario.username',
                "CONCAT(persona.nombre, ' ', persona.apellidos) as nombre_completo"
            ])
            ->join('horario', 'horario.id_horario = incidencia.id_horario')
            ->join('periodo', 'periodo.id_periodo = horario.id_periodo')
            ->join(
                'tipo_horario',
                'tipo_horario.id_tipo_horario = horario.id_tipo_horario'
            )
            ->join('usuario', 'usuario.id_usuario = horario.id_usuario')
            ->join('persona', 'persona.id_persona = usuario.id_persona')
            ->orderBy('incidencia.creado_el', 'DESC')
            ->findAll();
    }
}
