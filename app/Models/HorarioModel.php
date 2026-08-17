<?php

namespace App\Models;

use CodeIgniter\Model;

class HorarioModel extends Model
{
    protected $table            = 'horario';
    protected $primaryKey       = 'id_horario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_periodo',
        'id_tipo_horario',
        'id_usuario',
        'hora_inicio',
        'hora_final',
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

    public function getHorarioByPeriodo($idPeriodo)
    {
        return $this
            ->select([
                'horario.*',
                'tipo_horario.nombre as tipo_horario_nombre',
                'usuario.username',
                "CONCAT(persona.nombre, ' ', persona.apellidos) as nombre_completo"
            ])
            ->join(
                'tipo_horario',
                'tipo_horario.id_tipo_horario = horario.id_tipo_horario'
            )
            ->join('usuario', 'usuario.id_usuario = horario.id_usuario')
            ->join('persona', 'persona.id_persona = usuario.id_persona')
            ->where('horario.id_periodo', $idPeriodo)
            ->orderBy('horario.hora_inicio', 'ASC')
            ->findAll();
    }

    public function existeHorarioUsuarioPeriodo(
        $idUsuario,
        $idPeriodo,
        $idExcluir = null
    ): bool {
        $consulta = $this
            ->where('horario.id_usuario', $idUsuario)
            ->where('horario.id_periodo', $idPeriodo);

        if ($idExcluir !== null) {
            $consulta->where('horario.id_horario !=', $idExcluir);
        }

        return $consulta->first() !== null;
    }
}
